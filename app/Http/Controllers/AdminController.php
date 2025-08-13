<?php

namespace App\Http\Controllers;

use App\Mail\PurchaseOrderApprovalMail;
use App\Models\Budget;
use App\Models\Complaint;
use App\Models\HistoryMaintenance;
use App\Models\Kelola_Asset;
use App\Models\Maintenance;
use App\Models\MasterBarang;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetails;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestDetail;
use App\Models\RFQ;
use App\Models\Kategori;
use App\Models\RFQDetails;
use App\Models\RFQNegotiation;
use App\Models\RFQVendor;
use App\Models\RFQVendorDetails;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\PRSubmittedNotification;
use App\Models\User;
use App\Mail\RFQSubmittedNotification;
use Illuminate\Support\Facades\Validator;
use PDF;
use App\Mail\ReceivedGoodsNotification;
use App\Mail\RFQNotification;
use App\Mail\AdminSendRFQNotification;
use App\Mail\RfqAcceptedNotification;


use App\Services\WhatsAppService;


class AdminController extends Controller
{
    // Mengarahkan dan Menampilkan Halaman Dashboard Admin berserta isi kontennya
    public function DashboardAdminPage()
    {
        Log::info('User accessed Admin dashboard: ' . Auth::user()->Email_Karyawan);

        // Panggil fungsi untuk memindahkan data ke tabel Maintenance jika jadwal sudah terpenuhi
        Kelola_Asset::moveAssetsToMaintenance();

        // Data lainnya
        $totalPO = PurchaseOrder::whereIn('Status_PO', ['Menunggu Approval', 'DiSetujui', 'DiProses', 'Dalam Pengiriman', 'Selesai'])->count();
        $totalRFQCompleted = RFQ::where('Status_RFQ', 'Selesai')->count();
        $totalRFQRunning = RFQ::whereNotIn('Status_RFQ', ['Selesai'])->count();

        // Hitung jumlah aset dan vendor
        $totalAssets = Kelola_Asset::count(); // Ganti 'Asset' dengan model yang sesuai
        $totalVendors = Vendor::count(); // Ganti 'Vendor' dengan model yang sesuai

        // Kirim data ke view
        return view('Admin.DashboardAdmin', [
            'totalPO' => $totalPO,
            'totalRFQCompleted' => $totalRFQCompleted,
            'totalRFQRunning' => $totalRFQRunning,
            'totalAssets' => $totalAssets,
            'totalVendors' => $totalVendors,
        ]);
    }
    
    // // Mengarahakan dan Menampilkan Halaman Purchase Order
    // public function POPage(){
        
    //     $purchaseOrders = DB::table('purchase_order')
    //     ->orderByRaw("CASE 
    //                     WHEN purchase_order.Status_PO = 'DiSetujui' OR purchase_order.Status_PO = 'Menunggu Approval' THEN 1
    //                     ELSE 2
    //                   END, purchase_order.created_at DESC")
    //     ->paginate(10);

    //     $purchaseRequests = PurchaseRequest::whereIn('Status_PR', ['DiSetujui','Pending'])
    //     ->orderByRaw("FIELD(Status_PR, 'DiSetujui','Pending')")
    //     ->paginate(10);

    //     $rfqsAccepted = DB::table('rfq_vendor')
    //     ->where('rfq_vendor.Status_RFQ_Vendor', 'Accepted') // Filter berdasarkan status Accepted
    //     ->select(
    //         'rfq_vendor.Kode_RFQ_Vendor', 
    //         'rfq_vendor.Kode_RFQ',       
    //         'rfq_vendor.Kode_PR',        
    //         'rfq_vendor.Kode_Vendor',   
    //         'rfq_vendor.Status_RFQ_Vendor', 
    //         'rfq_vendor.created_at'     
    //     )
    //     ->orderBy('rfq_vendor.created_at', 'ASC') 
    //     ->paginate(10); 


    //     return view('Admin.POPage', compact('purchaseRequests','purchaseOrders', 'rfqsAccepted'));
    // }

    public function POPage() {
        // Mengambil data Purchase Orders dengan sorting status
        $purchaseOrders = DB::table('purchase_order')
            ->orderByRaw("CASE 
                            WHEN purchase_order.Status_PO = 'DiSetujui' OR purchase_order.Status_PO = 'Menunggu Approval' THEN 1
                            ELSE 2
                        END, purchase_order.created_at DESC")
            ->paginate(5);

        // Mengambil data Purchase Requests dengan status DiSetujui atau Pending
        $purchaseRequests = PurchaseRequest::whereIn('Status_PR', ['DiSetujui', 'Pending'])
            ->orderByRaw("FIELD(Status_PR, 'DiSetujui', 'Pending')")
            ->paginate(5);

        // Mengambil semua data RFQ yang diterima tanpa filter Kode_PR
        $quotes = RFQ::with(['vendor'])
        ->paginate(5); 
        
        return view('Admin.POPage', compact('purchaseRequests', 'purchaseOrders', 'quotes'));
    }


    
    public function DetailPR($Kode_PR)
    {
        // Ambil data PR berdasarkan Kode_PR
        $pr = PurchaseRequest::where('Kode_PR', $Kode_PR)->first();

        // Ambil item PR berdasarkan Kode_PR
        $items = PurchaseRequestDetail::where('Kode_PR', $Kode_PR)
            ->with(['masterBarang', 'masterBarang.kategori']) 
            ->get();

        // Ambil kategori yang relevan
        $categoryIds = $items->pluck('masterBarang.Kode_Kategori')->unique();

        // Ambil kategori berdasarkan Kode_Kategori
        $categories = Kategori::whereIn('Kode_Kategori', $categoryIds)->get();

        // Ambil quotes berdasarkan Kode_PR dan eager load item
        $quotes = RFQ::where('Kode_PR', $Kode_PR)
        ->with(['vendor']) 
        ->get();
        

        // Ambil data dari tabel rfq_vendor berdasarkan Kode_PR
        $rfqVendors = RFQVendor::where('Kode_PR', $Kode_PR)
            ->with(['vendor', 'rfqVendorDetails']) 
            ->get();

        // Ambil detail RFQ Vendor untuk setiap RFQ Vendor
        $rfqVendorDetails = RFQVendorDetails::whereIn('Kode_RFQ_Vendor', $rfqVendors->pluck('Kode_RFQ_Vendor'))
            ->with(['masterBarang.kategori'])
            ->get();

        // Group items berdasarkan kategori
        $itemsByCategory = $items->groupBy('masterBarang.Kode_Kategori');

        // Kirim data ke view
        return view('Admin.AdminDetailPR', compact('pr', 'items', 'categories', 'itemsByCategory', 'rfqVendors', 'rfqVendorDetails','quotes'));
    }


    

    // public function rfqForm($vendor, $barang)
    // {
    //     // Log request parameters
    //     Log::info('RFQ Form Request', ['vendor' => $vendor, 'barang' => $barang]);

    //     // Mendapatkan data vendor dan barang berdasarkan parameter
    //     $vendor = Vendor::where('Kode_Vendor', $vendor)->first();

    //     // Log jika vendor tidak ditemukan
    //     if (!$vendor) {
    //         Log::error('Vendor not found', ['vendor' => $vendor]);
    //         return redirect()->route('Admin.POPage')->withErrors('Vendor tidak ditemukan.');
    //     }

    //     // Mendapatkan data barang berdasarkan Kode_Barang
    //     $barang = MasterBarang::where('Kode_Barang', $barang)->first();

    //     // Log jika barang tidak ditemukan
    //     if (!$barang) {
    //         Log::error('Barang not found', ['barang' => $barang]);
    //         return redirect()->route('Admin.POPage')->withErrors('Barang tidak ditemukan.');
    //     }

    //     // Cari Purchase Request Detail berdasarkan Kode_Barang
    //     $prDetail = PurchaseRequestDetail::where('Kode_Barang', $barang->Kode_Barang)->first();

    //     // Log detail PR jika ditemukan
    //     if ($prDetail) {
    //         Log::info('PR Detail found', ['prDetail' => $prDetail]);
    //     } else {
    //         Log::warning('PR Detail not found', ['barang' => $barang->Kode_Barang]);
    //     }

    //     // Jika PR Detail ditemukan, ambil Tanggal_Diperlukan dari Purchase Request
    //     $tanggalDiperlukan = $prDetail && $prDetail->purchaseRequest
    //         ? $prDetail->purchaseRequest->Tanggal_Diperlukan
    //         : null;

    //     // Format tanggal yang diperlukan
    //     $tanggalDiperlukan = Carbon::now()->translatedFormat('l, d F Y');

    //     // Log tanggal yang diperlukan
    //     Log::info('Tanggal Diperlukan', ['tanggalDiperlukan' => $tanggalDiperlukan]);

    //     // Menampilkan halaman RFQForm dengan data yang ditemukan
    //     return view('admin.rfqForm', compact('vendor', 'barang','tanggalDiperlukan'));
    // }

    // UDAH BISA TAPI DOUBLE KLO ADA KODE BARANG YG SAMA
    // public function rfqForm($vendor, $barang)
    // {
    //     // Log request parameters
    //     Log::info('RFQ Form Request', ['vendor' => $vendor, 'barang' => $barang]);

    //     // Mendapatkan data vendor berdasarkan Kode_Vendor
    //     $vendor = Vendor::where('Kode_Vendor', $vendor)->first();

    //     // Log jika vendor tidak ditemukan
    //     if (!$vendor) {
    //         Log::error('Vendor not found', ['vendor' => $vendor]);
    //         return redirect()->route('Admin.POPage')->withErrors('Vendor tidak ditemukan.');
    //     }

    //     // Pisahkan barang yang diterima dalam bentuk string yang dipisahkan koma
    //     $kodeBarangArray = explode(',', $barang);

    //     // Mendapatkan data barang berdasarkan Kode_Barang yang dipisahkan koma
    //     $barang = MasterBarang::whereIn('Kode_Barang', $kodeBarangArray)->get();

    //     // Log jika barang tidak ditemukan
    //     if ($barang->isEmpty()) {
    //         Log::error('Barang not found', ['barang' => $barang]);
    //         return redirect()->route('Admin.POPage')->withErrors('Barang tidak ditemukan.');
    //     }

    //     // Loop untuk mengambil PR Detail untuk setiap barang
    //     $prDetails = [];
    //     foreach ($barang as $item) {
    //         $prDetail = PurchaseRequestDetail::where('Kode_Barang', $item->Kode_Barang)->first();
    //         if ($prDetail) {
    //             $prDetails[] = $prDetail;
    //             Log::info('PR Detail found', ['prDetail' => $prDetail]);
    //         } else {
    //             Log::warning('PR Detail not found', ['barang' => $item->Kode_Barang]);
    //         }
    //     }

    //     $pr = $prDetails ? $prDetails[0]->purchaseRequest : null;

    //     // Ambil tanggal yang diperlukan dari PR Detail pertama, jika ada
    //     $tanggalDiperlukan = $prDetails ? $prDetails[0]->purchaseRequest->Tanggal_Diperlukan : null;

    //     // Format tanggal yang diperlukan
    //     $tanggalDiperlukan = Carbon::now()->translatedFormat('l, d F Y');

    //     // Log tanggal yang diperlukan
    //     Log::info('Tanggal Diperlukan', ['tanggalDiperlukan' => $tanggalDiperlukan]);

    //     // Menampilkan halaman RFQForm dengan data yang ditemukan
    //     return view('Admin.RFQForm', compact('vendor', 'barang', 'tanggalDiperlukan','pr'));
    // }

    // public function rfqForm($kodePR)
    // {
    //     // Log request parameters
    //     Log::info('RFQ Form Request', ['Kode_PR' => $kodePR]);
    
    //     // Mendapatkan data PR berdasarkan Kode_PR
    //     $pr = PurchaseRequest::where('Kode_PR', $kodePR)->first();
    
    //     // Log jika PR tidak ditemukan
    //     if (!$pr) {
    //         Log::error('Purchase Request not found', ['Kode_PR' => $kodePR]);
    //         return redirect()->route('Admin.POPage')->withErrors('Purchase Request tidak ditemukan.');
    //     }
    
    //     // Mendapatkan Barang terkait dengan PR melalui relasi PRDetails
    //     $prDetails = $pr->PRDetails;  // Mengambil semua PR Details terkait PR ini
    
    //     // Log jika tidak ada PR Details ditemukan
    //     if ($prDetails->isEmpty()) {
    //         Log::error('PR Details not found', ['Kode_PR' => $kodePR]);
    //         return redirect()->route('Admin.POPage')->withErrors('Detail PR tidak ditemukan.');
    //     }
    
    //     // Mendapatkan Kode_Vendor dari PR melalui MasterBarang
    //     $kodeVendor = $prDetails->first()->masterBarang->Kode_Vendor;
    //     $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first(); // Mendapatkan vendor berdasarkan Kode_Vendor
    
    //     // Log jika vendor tidak ditemukan
    //     if (!$vendor) {
    //         Log::error('Vendor not found', ['Kode_Vendor' => $kodeVendor]);
    //         return redirect()->route('Admin.POPage')->withErrors('Vendor tidak ditemukan.');
    //     }
    
    //     // Menyiapkan data barang untuk ditampilkan
    //     $barang = $prDetails->map(function ($detail) {
    //         return $detail->masterBarang;
    //     });
    
    //     // Format tanggal yang diperlukan dari PurchaseRequest
    //     $tanggalDiperlukan = Carbon::parse($pr->Tanggal_Diperlukan)->translatedFormat('l, d F Y');
    
    //     // Log informasi tanggal
    //     Log::info('Tanggal Diperlukan', ['tanggalDiperlukan' => $tanggalDiperlukan]);
    
    //     // Menampilkan halaman RFQForm dengan data yang ditemukan
    //     return view('Admin.RFQForm', compact('vendor', 'barang', 'tanggalDiperlukan', 'pr'));
    // }

    // YANG UDAH BISA
    // public function rfqForm($kodePR, $kodeVendor)
    // {
    //     // Log request
    //     Log::info('RFQ Form Request', ['Kode_PR' => $kodePR, 'Kode_Vendor' => $kodeVendor]);
    
    //     // Ambil PR berdasarkan Kode_PR
    //     $pr = PurchaseRequest::where('Kode_PR', $kodePR)->first();
    
    //     // Ambil semua item untuk vendor yang sama
    //     $prDetails = $pr->PRDetails()
    //                     ->join('master_barang as mb', 'purchase_request_detail.Kode_Barang', '=', 'mb.Kode_Barang')
    //                     ->where('mb.Kode_Vendor', $kodeVendor)
    //                     ->select('mb.Nama_Barang', 'mb.Satuan', 'mb.Kode_Vendor', 'purchase_request_detail.Deskripsi_Barang', 'purchase_request_detail.Jumlah_Barang')
    //                     ->get();
    
    //                     dd($prDetails);
    //     // Ambil data vendor
    //     $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();
    
    //     // Format tanggal
    //     $tanggalDiperlukan = Carbon::parse($pr->Tanggal_Diperlukan)->translatedFormat('l, d F Y');
    
    //     return view('Admin.RFQForm', compact('vendor', 'prDetails', 'tanggalDiperlukan', 'pr'));
    // }

    public function createRFQForm($kodePR)
    {
        // Ambil data Purchase Request berdasarkan kode PR
        $pr = PurchaseRequest::with(['PRDetails.masterBarang.vendor'])->where('Kode_PR', $kodePR)->first();

        if (!$pr) {
            return redirect()->back()->withErrors(['error' => 'Purchase Request not found!']);
        }

        // Ambil daftar vendor terkait barang-barang di PR
        $vendors = Vendor::all(); 

        return view('Admin.FormRFQ', [
            'kodePR' => $kodePR,
            'kodeRFQ' => RFQ::generateKode_RFQ(), 
            'items' => $pr->PRDetails,
            'vendors' => $vendors,
        ]);
    }


    // RFQ FORM PERUSAHAAN KE VENDOR
    // public function rfqForm($kodePR, $kodeVendor)
    // {
    //     // Log request
    //     Log::info('RFQ Form Request', ['Kode_PR' => $kodePR, 'Kode_Vendor' => $kodeVendor]);

    //     // Ambil PR berdasarkan Kode_PR
    //     $pr = PurchaseRequest::where('Kode_PR', $kodePR)->first();

    //     // Ambil semua item untuk vendor yang sama
    //     $prDetails = $pr->PRDetails()
    //                     ->join('master_barang as mb', 'purchase_request_detail.Kode_Barang', '=', 'mb.Kode_Barang')
    //                     ->where('mb.Kode_Vendor', $kodeVendor)
    //                     ->select('mb.Kode_Barang', 'mb.Nama_Barang', 'mb.Satuan', 'purchase_request_detail.Deskripsi_Barang', 'purchase_request_detail.Jumlah_Barang')
    //                     ->get();

    //     // Ambil data vendor
    //     $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();

    //     // Format tanggal
    //     $tanggalDiperlukan = Carbon::parse($pr->Tanggal_Diperlukan)->translatedFormat('l, d F Y');

    //     return view('Admin.RFQForm', compact('vendor', 'prDetails', 'tanggalDiperlukan', 'pr'));
    // }
    


    // RFQ PERUSAHAAN KE VENDOR
    public function rfqForm($kodePR, $kodeKategori)
    {
        // Log request
        Log::info('RFQ Form Request', ['Kode_PR' => $kodePR, 'Kode_Kategori' => $kodeKategori]);
    
        // Ambil PR berdasarkan Kode_PR
        $pr = PurchaseRequest::where('Kode_PR', $kodePR)->first();
    
        // Ambil semua item untuk PR tertentu dan kategori yang dipilih, lalu eager load kategori
        $prDetails = $pr->PRDetails()
                        ->join('master_barang as mb', 'purchase_request_detail.Kode_Barang', '=', 'mb.Kode_Barang')
                        ->join('kategori as k', 'mb.Kode_Kategori', '=', 'k.Kode_Kategori') 
                        ->where('mb.Kode_Kategori', $kodeKategori) 
                        ->select('mb.Kode_Barang', 'mb.Nama_Barang', 'mb.Satuan', 'purchase_request_detail.Deskripsi_Barang', 'purchase_request_detail.Jumlah_Barang', 'k.Nama_Kategori') // Select kategori name
                        ->get();
    
        // Ambil data vendor
        $vendor = Vendor::where('Kode_Vendor', $pr->Kode_Vendor)->first();  
    
        // Format tanggal
        $tanggalDiperlukan = Carbon::parse($pr->Tanggal_Diperlukan)->format('Y-m-d');
    
        return view('Admin.RFQForm', compact('vendor', 'prDetails', 'tanggalDiperlukan', 'pr'));
    }

    // Menyimpan data RFQ
    // public function saveRFQ(Request $request)
    // {
    //     $validated = $request->validate([
    //         'Kode_PR' => 'required|string',
    //         'Kode_Vendor' => 'required|string',
    //         'Term_Of_Payment' => 'required|string',
    //         'Shipping_Date' => 'required|date',
    //         'Shipping_Cost' => 'nullable|numeric',
    //         'Subtotal' => 'nullable|numeric',
    //         'VAT' => 'nullable|numeric',
    //         'Grand_Total' => 'nullable|numeric',
    //         'Nama_Barang' => 'required|array|min:1',  // Ensure the array has at least one element
    //         'Deskripsi_Barang' => 'required|array|min:1',
    //         'Jumlah_Barang' => 'required|array|min:1',
    //         'Satuan' => 'nullable|array|min:1',  // Ensure the array has at least one element
    //         'Harga_Barang' => 'required|array|min:1',
    //         'Total_Harga' => 'required|array|min:1',
    //     ]);
        

    //     DB::beginTransaction(); // Start transaction to ensure atomicity
    //     Log::info('RFQ save started', ['request_data' => $request->all()]); // Log start of RFQ save process

    //     try {
    //         // 1. Create the RFQ record
    //         $rfq = new RFQ();
    //         $rfq->Kode_RFQ = RFQ::generateKode_RFQ(); // Generate unique RFQ code
    //         Log::info('Generated Kode_RFQ: ' . $rfq->Kode_RFQ); // Log the generated RFQ code
            
    //         $rfq->Kode_PR = $request->Kode_PR;
    //         $rfq->Kode_Vendor = $request->Kode_Vendor;
    //         $rfq->Term_Of_Payment = $request->Term_Of_Payment;
    //         $rfq->Shipping_Date = $request->Shipping_Date;
    //         $rfq->Shipping_Cost = $request->Shipping_Cost ?? 0;
    //         $rfq->Subtotal = $request->Subtotal;
    //         $rfq->VAT = $request->VAT;
    //         $rfq->Grand_Total = $request->Grand_Total;
    //         $rfq->Status_RFQ = 'Pending'; // Default status
    //         $rfq->save();
            
    //         Log::info('RFQ record created', ['Kode_RFQ' => $rfq->Kode_RFQ]); // Log RFQ creation

    //         // 2. Create the RFQ details records
    //         $rfqDetails = [];
    //         foreach ($request->Nama_Barang as $index => $namaBarang) {
    //             // Check if all the necessary values are present
    //             if (!isset($request->Nama_Barang[$index]) || 
    //                 !isset($request->Satuan[$index]) || 
    //                 !isset($request->Jumlah_Barang[$index]) || 
    //                 !isset($request->Harga_Barang[$index]) || 
    //                 !isset($request->Total_Harga[$index])) {
                    
    //                 Log::error('Missing data at index: ' . $index, [
    //                     'Nama_Barang' => $request->Nama_Barang[$index],
    //                     'Satuan' => $request->Satuan[$index],
    //                     'Jumlah_Barang' => $request->Jumlah_Barang[$index],
    //                     'Harga_Barang' => $request->Harga_Barang[$index],
    //                     'Total_Harga' => $request->Total_Harga[$index],
    //                 ]);
    //                 continue;  // Skip this iteration if data is missing
    //             }

    //             $rfqDetails[] = [
    //                 'Kode_RFQ_Details' => RFQDetails::generateKode_RFQ_Details(),
    //                 'Kode_RFQ' => $rfq->Kode_RFQ,
    //                 'Kode_Barang' => $request->Kode_Barang[$index] ?? null,  // Fallback to null if not set
    //                 'Nama_Barang' => $namaBarang ?? 'Unknown',  // Fallback to 'Unknown' if missing
    //                 'Deskripsi_Barang' => $request->Deskripsi_Barang[$index] ?? 'No description',
    //                 'Jumlah_Barang' => $request->Jumlah_Barang[$index] ?? 0,
    //                 'Satuan' => $request->Satuan[$index] ?? 'N/A',
    //                 'Harga_Vendor' => $request->Harga_Barang[$index] ?? 0,
    //                 'Subtotal' => $request->Total_Harga[$index] ?? 0,
    //             ];
    //         }


    //         // Insert RFQ details
    //         RFQDetails::insert($rfqDetails);
    //         Log::info('Request Data: ', $request->all());

    //         Log::info('RFQ details inserted', ['rfq_code' => $rfq->Kode_RFQ, 'details_count' => count($rfqDetails)]); // Log RFQ details insertion

    //         DB::commit(); // Commit the transaction

    //         // Redirect or return response
    //         return redirect()->route('Admin.AdminDetailPR')->with('success', 'RFQ created successfully!');
    //     } catch (\Exception $e) {
    //         DB::rollBack(); // Rollback in case of error
    //         Log::error('Error saving RFQ', ['error_message' => $e->getMessage(), 'error_code' => $e->getCode()]); // Log error details
    //         // Handle exception (e.g., log error, return error message)
    //         return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
    //     }
    // }


    // public function saveRFQ(Request $request)
    // {
    //     // Logging request data
    //     Log::info('SaveRFQController - Incoming Request:', $request->all());
        
    //     // $hargaBarang = $request->Harga_Barang;
    //     // $totalHarga = $request->Total_Harga;

    //     // // Bersihkan format angka untuk setiap array
    //     // foreach ($hargaBarang as $index => $harga) {
    //     //     $hargaBarang[$index] = (float) str_replace(['.', ','], ['', ''], $harga); // Bersihkan dan ubah menjadi float
    //     //     $totalHarga[$index] = (float) str_replace(['.', ','], ['', ''], $totalHarga[$index]); // Bersihkan dan ubah menjadi float
    //     // }

    //     // // Menggunakan merge untuk memperbarui request dengan data yang sudah dibersihkan
    //     // $request->merge([
    //     //     'Harga_Barang' => $hargaBarang,
    //     //     'Total_Harga' => $totalHarga,
    //     // ]);
        
    //     // Log::info('Incoming Request:', $request->all());

    
    //     // $request->merge([
    //     //     'Discount_Amount' => (float) str_replace(['.', ','], ['', ''], $request->Discount_Amount),
    //     //     'VAT' => (float) str_replace(['.', ','], ['', ''], $request->VAT),
    //     //     'Grand_Total' => (float) str_replace(['.', ','], ['', ''], $request->Grand_Total),
    //     // ]);

    //     // Validasi data yang diterima
    //     $validated = $request->validate([
    //         'Kode_PR' => 'required|string',
    //         'Kode_Vendor' => 'required|string',
    //         'Kode_Barang' => 'required|array', 
    //         'Nama_Barang' => 'required|array',
    //         'Deskripsi_Barang' => 'required|array',
    //         // 'Harga_Barang' => 'nullable|array',
    //         // 'Total_Harga' => 'nullable|array',
    //         // 'Discount_Percent' => 'nullable|numeric',
    //         // 'Discount_Amount' => 'nullable|numeric',
    //         // 'VAT' => 'nullable|numeric',
    //         // 'Shipping_Cost' => 'nullable|numeric',
    //     ]);

    //     // Generate Kode_RFQ berdasarkan pola yang sesuai
    //     $kodeRFQ =  RFQ::generateKode_RFQ();

    //     // Begin transaction to ensure data integrity
    //     DB::beginTransaction();

    //     try {
    //         // Simpan RFQ ke tabel 'rfqs'
    //         $rfq = Rfq::create([
    //             'Kode_RFQ' => $kodeRFQ,
    //             'Kode_PR' => $request->Kode_PR,
    //             'Kode_Vendor' => $request->Kode_Vendor,
    //             'Term_Of_Payment' => $request->Term_Of_Payment, // Pastikan ada input Term_Of_Payment di form
    //             'Shipping_Date' => $request->Shipping_Date, // Pastikan ada input Shipping_Date di form
    //             // 'Shipping_Cost' => $request->Shipping_Cost ?? 0,
    //             // 'Discount' => $request->Discount_Amount ?? 0,
    //             'Status_RFQ' => 'Pending', // Status default RFQ
    //         ]);

    //         // Logging the successful creation of RFQ
    //         Log::info('RFQ Saved:', ['Kode_RFQ' => $kodeRFQ, 'Kode_PR' => $request->Kode_PR]);

    //         // Iterasi untuk menyimpan detail barang
    //         foreach ($request->Nama_Barang as $index => $namaBarang) {
    //             $detailData = [
    //                 'Kode_RFQ' => $kodeRFQ,
    //                 'Kode_Barang' => $request->Kode_Barang[$index] ?? null, // Pastikan ada Kode_Barang di request
    //                 'Nama_Barang' => $namaBarang,
    //                 'Deskripsi_Barang' => $request->Deskripsi_Barang[$index] ?? '',
    //                 // 'Harga_Barang' => $request->Harga_Barang[$index],
    //                 'Jumlah_Barang' => $request->Jumlah_Barang[$index] ?? 0,
    //                 'Satuan' => $request->Satuan[$index] ?? 'Unit',
    //                 // 'Total_Harga' => $request->Total_Harga[$index] ?? 0,
    //                 'Created_At' => Carbon::now(),
    //             ];

    //             // Simpan data detail RFQ ke tabel 'rfq_details'
    //             RFQDetails::create($detailData);
    //             // Log::info('Harga Barang to Save:', ['Harga_Barang' => $request->Harga_Barang[$index]]);

    //             // Logging setiap detail yang disimpan
    //             Log::info('RFQ Detail Saved:', $detailData);
    //         }

    //         PurchaseRequest::where('Kode_PR', $request->Kode_PR)->update([
    //             'Status_PR' => 'Pending',
    //         ]);

    //         Log::info('Status_PR Updated:', ['Kode_PR' => $request->Kode_PR, 'Status_PR' => 'Pending']);


    //           // Kirimkan email ke vendor
    //         $vendorEmail = 'rafaelbani03@gmail.com'; // Ganti dengan email vendor yang sesuai
    //         try {
    //             Mail::to($vendorEmail)->send(new RFQSubmittedNotification($rfq, $request->all()));

    //             // Logging email sukses
    //             Log::info("Email berhasil dikirim ke vendor: $vendorEmail");
    //         } catch (\Exception $e) {
    //             // Logging error jika email gagal dikirim
    //             Log::error("Gagal mengirim email ke vendor: $vendorEmail", [
    //                 'error' => $e->getMessage(),
    //                 'stack' => $e->getTraceAsString(),
    //             ]);
    //         }

    //         // Commit transaction
    //         DB::commit();


            
    //         // Return success response
    //         return redirect()->route('Admin.DetailPR', ['id' => $request->Kode_PR])
    //         ->with('success', 'RFQ saved successfully!');
            
    //     } catch (\Exception $e) {
    //         // Rollback transaction on error
    //         DB::rollBack();

    //         // Logging error
    //         Log::error('SaveRFQController - Error:', ['error' => $e->getMessage(), 'stack' => $e->getTraceAsString()]);

    //         // Return error response
    //         return back()->withErrors(['error' => 'An error occurred while saving the RFQ.']);
    //     }
        
    // }

    // public function saveRFQ(Request $request)
    // {
    //     // Logging request data
    //     Log::info('SaveRFQController - Incoming Request:', $request->all());

    //     // Validasi data yang diterima
    //     try {
    //         $validated = $request->validate([
    //             'Kode_PR' => 'required|string',
    //             'Kode_Barang' => 'required|array|min:1', 
    //             'Nama_Barang' => 'required|array|min:1',
    //             'Deskripsi_Barang' => 'required|array|min:1',
    //             'Kategori_Barang' => 'required|array|min:1',
    //             'Jumlah_Barang' => 'required|array|min:1',
    //             'Satuan' => 'required|array|min:1',
    //         ]);
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         // Log all validation errors
    //         Log::error('Validation Errors:', $e->errors());
    //         return back()->withErrors($e->errors())->withInput(); 
    //     }

    //     // Generate Kode_RFQ berdasarkan pola yang sesuai
    //     $kodeRFQ = RFQ::generateKode_RFQ();

    //     // Begin transaction to ensure data integrity
    //     DB::beginTransaction();

    //     try {
    //         // Simpan RFQ ke tabel 'rfqs'
    //         $rfq = Rfq::create([
    //             'Kode_RFQ' => $kodeRFQ,
    //             'Kode_PR' => $request->Kode_PR,
    //             'Term_Of_Payment' => $request->Term_Of_Payment,
    //             'Shipping_Date' => $request->Shipping_Date,
    //             'Status_RFQ' => 'Pending',
    //         ]);

    //         // Logging the successful creation of RFQ
    //         Log::info('RFQ Saved:', ['Kode_RFQ' => $kodeRFQ, 'Kode_PR' => $request->Kode_PR]);

    //         // Loop untuk menyimpan detail RFQ
    //         foreach ($request->Nama_Barang as $index => $namaBarang) {
    //             // Pastikan kategori barang tersedia
    //             if (!isset($request->Kategori_Barang[$index])) {
    //                 throw new \Exception('Kategori_Barang tidak ditemukan untuk item ke-' . $index);
    //             }

    //             // Simpan detail RFQ
    //             $detailData = [
    //                 'Kode_RFQ' => $kodeRFQ,
    //                 'Kode_Barang' => $request->Kode_Barang[$index],
    //                 'Nama_Barang' => $namaBarang,
    //                 'Deskripsi_Barang' => $request->Deskripsi_Barang[$index],
    //                 'Jumlah_Barang' => $request->Jumlah_Barang[$index],
    //                 'Satuan' => $request->Satuan[$index],
    //                 'Created_At' => Carbon::now(),
    //             ];

    //             RFQDetails::create($detailData);

    //             // Logging setiap detail yang disimpan
    //             Log::info('RFQ Detail Saved:', $detailData);
    //         }

    //         // Update status PR menjadi "Pending"
    //         PurchaseRequest::where('Kode_PR', $request->Kode_PR)->update(['Status_PR' => 'Pending']);
    //         Log::info('Status_PR Updated:', ['Kode_PR' => $request->Kode_PR, 'Status_PR' => 'Pending']);

    //         // Commit transaction
    //         DB::commit();

    //         // Return success response
    //         return redirect()->route('Admin.POPage', ['id' => $request->Kode_PR])
    //             ->with('success', 'RFQ berhasil disimpan!');

    //     } catch (\Exception $e) {
    //         // Rollback transaction on error
    //         DB::rollBack();
    //         Log::error('SaveRFQController - Error:', ['error' => $e->getMessage(), 'stack' => $e->getTraceAsString()]);
    //         return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan RFQ.'])->withInput();
    //     }
    // }


    public function saveRFQ(Request $request)
    {
        Log::info('SaveRFQController - Incoming Request:', $request->all());

        try {
            $validated = $request->validate([
                'Kode_PR' => 'required|string',
                'Kode_Barang' => 'required|array|min:1', 
                'Nama_Barang' => 'required|array|min:1',
                'Deskripsi_Barang' => 'required|array|min:1',
                'Kategori_Barang' => 'required|array|min:1',
                'Jumlah_Barang' => 'required|array|min:1',
                'Satuan' => 'required|array|min:1',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Errors:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        }

        $kodeRFQ = RFQ::generateKode_RFQ();
        DB::beginTransaction();

        try {
            $rfq = Rfq::create([
                'Kode_RFQ' => $kodeRFQ,
                'Kode_PR' => $request->Kode_PR,
                'Term_Of_Payment' => $request->Term_Of_Payment,
                'Shipping_Date' => $request->Shipping_Date,
                'Status_RFQ' => 'Pending',
            ]);

            Log::info('RFQ Saved:', ['Kode_RFQ' => $kodeRFQ, 'Kode_PR' => $request->Kode_PR]);

            foreach ($request->Nama_Barang as $index => $namaBarang) {
                if (!isset($request->Kategori_Barang[$index])) {
                    throw new \Exception('Kategori_Barang tidak ditemukan untuk item ke-' . $index);
                }

                $detailData = [
                    'Kode_RFQ' => $kodeRFQ,
                    'Kode_Barang' => $request->Kode_Barang[$index],
                    'Nama_Barang' => $namaBarang,
                    'Deskripsi_Barang' => $request->Deskripsi_Barang[$index],
                    'Jumlah_Barang' => $request->Jumlah_Barang[$index],
                    'Satuan' => $request->Satuan[$index],
                    'Created_At' => Carbon::now(),
                ];

                RFQDetails::create($detailData);
                Log::info('RFQ Detail Saved:', $detailData);
            }

            PurchaseRequest::where('Kode_PR', $request->Kode_PR)->update(['Status_PR' => 'Pending']);
            Log::info('Status_PR Updated:', ['Kode_PR' => $request->Kode_PR, 'Status_PR' => 'Pending']);

            DB::commit();

            // Kirim email notifikasi
            Mail::to('rafaelbani03@gmail.com')->send(new RFQNotification($request->Kode_PR, $kodeRFQ));

            // Kirim WhatsApp notifikasi
            // Buat format pesan WhatsApp
            $message = "📢 *Notifikasi RFQ Baru* 📢\n\n"
                    . "🆔 *Kode RFQ:* $kodeRFQ\n"
                    . "📌 *Kode PR:* $request->Kode_PR\n"
                    . "⏳ *Status:* Pending\n\n"
                    . "🔗 *Detail RFQ:* " . url("/Admin/RFQ/$kodeRFQ") . "\n\n"
                    . "Terima kasih.";            
            
                    $whatsappService = new WhatsAppService();
                    $whatsappService->sendMessage(env('ADMIN_WHATSAPP_NUMBER'), $message);
                    
            return redirect()->route('Admin.POPage', ['id' => $request->Kode_PR])
                ->with('success', 'RFQ berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SaveRFQController - Error:', ['error' => $e->getMessage(), 'stack' => $e->getTraceAsString()]);
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan RFQ.'])->withInput();
        }
    }

    // Menuju Form PO untuk buat PO
    // public function createPO(Request $request)
    // {
    //     // Get data from the request
    //     $kodeVendor = $request->input('Kode_Vendor');
    //     $kodeBarang = $request->input('Kode_Barang');

    //     // Fetch the vendor details using the Kode_Vendor
    //     $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();
        
    //     // Check if vendor exists and get the Nama_Vendor
    //     $namaVendor = $vendor ? $vendor->Nama_Vendor : null;
        
    //     // Fetch the MasterBarang with the related PR details and PurchaseRequest
    //     $masterBarang = MasterBarang::with(['prDetails.purchaseRequest', 'prDetails.rfqs.rfqDetails'])
    //     ->where('Kode_Barang', $kodeBarang)
    //     ->first();

    //     $purchaseRequest = $masterBarang->prDetails->first()->purchaseRequest ?? null;

    //     // Pass the data to the view
    //     return view('Admin.FormPO', compact('kodeVendor',  'kodeBarang' ,'namaVendor','masterBarang','purchaseRequest'));
    // }
    
    // Sudah bisa tapi cuman ambil 1 item doang maupun ada 2 paket
    // public function createPO(Request $request)
    // {
    //     // Get data from the request
    //     $kodeVendor = $request->input('Kode_Vendor');
    //     $kodeBarang = $request->input('Kode_Barang');

    //     // Fetch the RFQDetails related to the vendor and the given Kode_Barang
    //     $rfqDetails = RFQDetails::with(['rfq', 'masterBarang'])  // Load RFQ and MasterBarang via RFQDetails
    //         ->whereHas('rfq', function ($query) use ($kodeVendor) {
    //             $query->where('Kode_Vendor', $kodeVendor);  // Ensure RFQ is related to the vendor
    //         })
    //         ->whereHas('masterBarang', function ($query) use ($kodeBarang) {
    //             $query->where('Kode_Barang', $kodeBarang);  // Ensure MasterBarang is related to the given Kode_Barang
    //         })
    //         ->get();

    //     // Get vendor and MasterBarang data from the fetched RFQDetails
    //     $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();
    //     $namaVendor = $vendor ? $vendor->Nama_Vendor : null;

    //     // If you need the first related RFQ and MasterBarang details
    //     $firstRFQ = $rfqDetails->first()->rfq ?? null;
    //     $firstMasterBarang = $firstRFQ ? $rfqDetails->first()->masterBarang : null;

    //     // Pass the data to the view
    //     return view('Admin.FormPO', compact('kodeVendor', 'kodeBarang', 'namaVendor', 'rfqDetails', 'firstMasterBarang', 'firstRFQ'));
    // }

    // public function createPO(Request $request)
    // {
    //     // Get data from the request
    //     $kodeVendor = $request->input('Kode_Vendor');
    
    //     // Fetch unique RFQDetails related to the vendor
    //     $rfqDetails = RFQDetails::with(['rfq', 'masterBarang']) // Load RFQ and MasterBarang via RFQDetails
    //         ->whereHas('rfq', function ($query) use ($kodeVendor) {
    //             $query->where('Kode_Vendor', $kodeVendor); // Ensure RFQ is related to the vendor
    //         })
    //         ->distinct() // Ensures unique records
    //         ->get();
    
    //     // Check if data exists
    //     if ($rfqDetails->isEmpty()) {
    //         return redirect()->back()->with('error', 'No RFQ details found for this vendor.');
    //     }
    
    //     // Get vendor and MasterBarang data from the fetched RFQDetails
    //     $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();
    //     $namaVendor = $vendor ? $vendor->Nama_Vendor : null;
    
    //     // Pass the data to the view
    //     return view('Admin.FormPO', compact('kodeVendor', 'namaVendor', 'rfqDetails'));
    // }

    // public function createPO(Request $request)
    // {
    //     $kodePR = $request->input('Kode_PR');
    //     $kodeRFQ = $request->input('Kode_RFQ');
    //     $kodeVendor = $request->input('Kode_Vendor');

    //     // Lakukan logika yang diperlukan
    //     // $rfqDetails = RFQDetails::with(['rfq', 'masterBarang'])
    //     //     ->whereHas('rfq', function ($query) use ($kodeRFQ, $kodeVendor) {
    //     //         $query->where('Kode_RFQ', $kodeRFQ)
    //     //             ->where('Kode_Vendor', $kodeVendor);
    //     //     })
    //     //     ->get();
        
    //     $rfqDetails = RFQDetails::with([
    //         'rfq',              
    //         'rfqVendor',        
    //         'rfqVendor.rfqVendorDetails',
    //         'rfqVendor.rfqNegotiations', 
    //         'masterBarang',    
    //     ])
    //     ->whereHas('rfqVendor', function ($query) use ($kodeVendor) {
    //         $query->where('Kode_Vendor', $kodeVendor); 
    //     })
    //     ->whereHas('rfq', function ($query) use ($kodeRFQ) {
    //         $query->where('Kode_RFQ', $kodeRFQ); 
    //     })
    //     ->get();
        

    //     $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();

    //     return view('Admin.FormPO', [
    //         'kodePR' => $kodePR,
    //         'kodeRFQ' => $kodeRFQ,
    //         'kodeVendor' => $kodeVendor,
    //         'namaVendor' => $vendor->Nama_Vendor ?? '',
    //         'rfqDetails' => $rfqDetails,
    //     ]);
    // }

    public function createPO(Request $request)
    {
        $kodePR = $request->input('Kode_PR');
        $kodeRFQ = $request->input('Kode_RFQ');
        $kodeVendor = $request->input('Kode_Vendor');  
    
        // Ambil data vendor
        $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();
    
        // Ambil data RFQ Vendor
        $rfqVendor = RfqVendor::where('Kode_RFQ', $kodeRFQ)
            ->where('Kode_Vendor', $kodeVendor)
            ->first();
    
        // Jika Kode PR kosong, ambil dari RFQ Vendor
        $kodePR = $kodePR ?: $rfqVendor->Kode_PR;
    
        // Ambil detail RFQ dari rfq_vendor_details
        $rfqDetails = RFQVendorDetails::where('Kode_RFQ_Vendor', $rfqVendor->Kode_RFQ_Vendor)->get();
    
        // Ambil data Purchase Request berdasarkan Kode PR
        $purchaseRequest = PurchaseRequest::where('Kode_PR', $kodePR)->first();
    
        // Ambil data Karyawan berdasarkan Kode Karyawan dari PR
        $karyawan = User::where('Kode_Karyawan', $purchaseRequest->Kode_Karyawan)->first();
    
        // Ambil Term of Payment dari RFQs berdasarkan Kode RFQ
        $rfq = RFQ::where('Kode_RFQ', $kodeRFQ)->first();
    
        // Ambil Budget berdasarkan Budget_ID di tabel users (datakaryawan)
        $budgetAmount = 0; 
        if ($karyawan && $karyawan->Budget_ID) {
            $budget = Budget::where('Kode_Budget_Departement', $karyawan->Budget_ID)->first();
            $budgetAmount = $budget ? $budget->Budget_Amount : 0;
        }
    
        return view('Admin.FormPO', [
            'kodePR' => $kodePR,
            'kodeRFQ' => $kodeRFQ,
            'kodeVendor' => $kodeVendor,
            'namaVendor' => $vendor->Nama_Vendor ?? '',
            'rfqVendor' => $rfqVendor,
            'rfqDetails' => $rfqDetails,
            'purchaseRequest' => $purchaseRequest,
            'vendor' => $vendor,
            'karyawan' => $karyawan,
            'rfq' => $rfq,
            'budgetAmount' => $budgetAmount, // Kirim Budget Amount ke view
        ]);
    }
    
    


        // public function POSave(Request $request)
        // {
        //     DB::beginTransaction(); // Mulai transaksi untuk memastikan atomicity
        //     try {
        //         // Validasi data PO
        //         $validatedData = $request->validate([
        //             'Kode_PR' => 'required',
        //             'Tanggal_Diperlukan' => 'required|date',
        //             'Tujuan_PO' => 'required|string',
        //             'Project_Name' => 'required|string',
        //             'Alamat_Perusahan' => 'required|string',
        //             'Departement' => 'required|string',
        //             'Request_By' => 'required|string',
        //             'Discount' => 'nullable|numeric',
        //             'VAT' => 'nullable|numeric',
        //             'Grand_Total' => 'required|numeric',
        //             'items' => 'required|array', // Pastikan items diisi
        //             'items.*.Nama_Barang' => 'nullable|string',
        //             'items.*.Deskripsi_Barang' => 'nullable|string',
        //             'items.*.Kode_Barang' => 'required|string', // Validasi setiap barang
        //             'items.*.Jumlah_Barang' => 'required|integer|min:1',
        //             'items.*.Harga_Barang' => 'required|numeric|min:0',
        //         ]);

        //         // Generate Kode_PO
        //         $kodePO = PurchaseOrder::generateKodePO($request->Project_Name);

        //         // Simpan data PO
        //         $purchaseOrder = PurchaseOrder::create([
        //             'Kode_PO' => $kodePO,
        //             'Kode_PR' => $request->Kode_PR,
        //             'Tanggal_PO_Dibuat' => now(),
        //             'Tanggal_Diperlukan' => $request->Tanggal_Diperlukan,
        //             'Tujuan_PO' => $request->Tujuan_PO,
        //             'Project_Name' => $request->Project_Name,
        //             'Alamat_Perusahan' => $request->Alamat_Perusahan,
        //             'Departement' => $request->Departement,
        //             'Request_By' => $request->Request_By,
        //             'Currency' => 'RP',
        //             'Discount' => $request->Discount,
        //             'VAT' => $request->VAT,
        //             'Grand_Total' => $request->Grand_Total,
        //             'Status_PO' => 'Menunggu Approval',
        //             'Diproses_Oleh' => Auth::user()->name,  // Contoh mengambil nama user yang login
        //             'Catatan' => $request->Catatan,
        //         ]);

        //         // Simpan data item PO
        //         foreach ($validatedData['items'] as $item) {
        //             $kodeItemPO = "ITEM-" . str_pad(PurchaseOrderDetails::whereYear('created_at', now()->year)->count() + 1, 4, '0', STR_PAD_LEFT) . '/' . now()->format('n') . '/' . now()->year;

        //             PurchaseOrderDetails::create([
        //                 'Kode_Item_PO' => $kodeItemPO,
        //                 'Kode_PO' => $purchaseOrder->Kode_PO,
        //                 'Kode_Barang' => $item['Kode_Barang'],
        //                 'Nama_Barang' => $item['Nama_Barang'] ?? null,
        //                 'Deskripsi_Barang' => $item['Deskripsi_Barang'] ?? null,
        //                 'Jumlah_Barang' => $item['Jumlah_Barang'],
        //                 'Currency' => $request->Currency,
        //                 'Harga_Barang' => $item['Harga_Barang'],
        //                 'Total_Harga' => $item['Jumlah_Barang'] * $item['Harga_Barang'],
        //                 'Kode_Vendor' => $item['Kode_Vendor'] ?? null,
        //             ]);
        //         }

        //         DB::commit(); // Commit jika semua berhasil
        //         return response()->json(['message' => 'Purchase Order berhasil disimpan.', 'Kode_PO' => $purchaseOrder->Kode_PO], 201);
        //     } catch (\Exception $e) {
        //         DB::rollBack(); // Rollback jika terjadi kesalahan
        //         return response()->json(['error' => 'Terjadi kesalahan saat menyimpan Purchase Order: ' . $e->getMessage()], 500);
        //     }
        // }
    

    // public function POSave(Request $request)
    // {
    //     Log::info($request->all());

    //     DB::beginTransaction(); // Mulai transaksi untuk memastikan atomicity
    //     try {
    //         // Validasi data PO
    //         $validatedData = $request->validate([
    //             'Kode_PR' => 'required',
    //             'Kode_Vendor' => 'required|string',
    //             'Tanggal_Diperlukan' => 'required|date',
    //             'Tujuan_PO' => 'required|string',
    //             'Project_Name' => 'required|string',
    //             'Alamat_Perusahaan' => 'required|string',
    //             'Departement' => 'required|string',
    //             'Request_By' => 'required|string',
    //             'Discount' => 'nullable|numeric',
    //             'VAT' => 'nullable|numeric',
    //             'Grand_Total' => 'required|numeric',
    //             'items' => 'required|array|min:1',
    //             'items.*.Kode_Barang' => 'required|string',
    //             'items.*.Jumlah_Barang' => 'required|integer|min:1',
    //             'items.*.Harga_Barang' => 'required|numeric|min:0',
    //             'items.*.Nama_Barang' => 'nullable|string',
    //             'items.*.Deskripsi_Barang' => 'nullable|string',
    //             'items.*.Kode_Vendor' => 'nullable|string',
    //         ]);

    //         // Generate Kode_PO
    //         $kodePO = PurchaseOrder::generateKodePO($request->Project_Name);

    //         // Simpan data PO
    //         $purchaseOrder = PurchaseOrder::create([
    //             'Kode_PO' => $kodePO,
    //             'Kode_PR' => $request->Kode_PR,
    //             'Kode_Vendor' => $request->Kode_Vendor,
    //             'Tanggal_PO_Dibuat' => now(),
    //             'Tanggal_Diperlukan' => $request->Tanggal_Diperlukan,
    //             'Tujuan_PO' => $request->Tujuan_PO,
    //             'Project_Name' => $request->Project_Name,
    //             'Alamat_Perusahaan' => $request->Alamat_Perusahaan,
    //             'Departement' => $request->Departement,
    //             'Kode_Karyawan' =>$request->Kode_Karyawan,
    //             'Request_By' => $request->Request_By,
    //             'Currency' => $request->Currency ?? 'IDR', 
    //             'Discount' => $request->Discount_Amount,
    //             'VAT' => $request->VAT,
    //             'Grand_Total' => $request->Grand_Total,
    //             'Status_PO' => 'Menunggu Approval',
    //             'Diproses_Oleh' => Auth::user()->name,
    //             'Catatan' => $request->Catatan,
    //         ]);

    //         // Simpan data item PO
    //         foreach ($validatedData['items'] as $item) {
    //             $kodeItemPO = "ITEM-" . str_pad(PurchaseOrderDetails::whereYear('created_at', now()->year)->count() + 1, 4, '0', STR_PAD_LEFT) . '/' . now()->format('n') . '/' . now()->year;

    //             PurchaseOrderDetails::create([
    //                 'Kode_Item_PO' => $kodeItemPO,
    //                 'Kode_Vendor' =>  $purchaseOrder->Kode_Vendor,
    //                 'Kode_PO' => $purchaseOrder->Kode_PO,
    //                 'Kode_Barang' => $item['Kode_Barang'],
    //                 'Nama_Barang' => $item['Nama_Barang'] ?? null,
    //                 'Deskripsi_Barang' => $item['Deskripsi_Barang'] ?? null,
    //                 'Jumlah_Barang' => $item['Jumlah_Barang'],
    //                 'Currency' => $request->Currency ?? 'IDR', 
    //                 'Harga_Barang' => $item['Harga_Barang'],
    //                 'Total_Harga' => $item['Jumlah_Barang'] * $item['Harga_Barang'],
                    
    //             ]);
    //         }

    //         Log::info($request->all());

    //         DB::commit(); // Commit jika semua berhasil
    //         return response()->json(['message' => 'Purchase Order berhasil disimpan.', 'Kode_PO' => $purchaseOrder->Kode_PO], 201);
    //     } catch (\Exception $e) {
    //         DB::rollBack(); // Rollback jika terjadi kesalahan
    //         return response()->json(['error' => 'Terjadi kesalahan saat menyimpan Purchase Order: ' . $e->getMessage()], 500);
    //     }
    // }

    // public function POSave(Request $request)
    // {
    //     Log::info('Data yang diterima:', $request->all());
    
    //     DB::beginTransaction();
    //     try {
    //         // Konversi nilai numerik dari format lokal ke format numerik standar
    //         $request->merge([
    //             'Grand_Total' => (float) str_replace(['.', ','], ['', ''], $request->Grand_Total),
    //             'Discount' => (float) str_replace(['.', ','], ['', ''], $request->Discount),
    //             'VAT' => (float) str_replace(['.', ','], ['', ''], $request->VAT),
    //         ]);
    
    //         // Validasi data PO
    //         $validatedData = $request->validate([
    //             'Kode_PR' => 'required',
    //             'Kode_RFQ' => 'required', // Pastikan Kode_RFQ wajib diisi
    //             'Kode_Vendor' => 'required|string',
    //             'Tanggal_Diperlukan' => 'required|date',
    //             'Tujuan_PO' => 'required|string',
    //             'Project_Name' => 'required|string',
    //             'Term_Of_Payment' => 'required|string',
    //             'Shipping_Cost' => 'required|numeric',
    //             'Alamat_Perusahaan' => 'required|string',
    //             'Departement' => 'required|string',
    //             'Request_By' => 'required|string',
    //             'Discount' => 'nullable|numeric',
    //             'VAT' => 'nullable|numeric',
    //             'Grand_Total' => 'required|numeric',
    //             'items' => 'required|array|min:1',
    //             'items.*.Kode_Barang' => 'required|string',
    //             'items.*.Jumlah_Barang' => 'required|integer|min:1',
    //             'items.*.Harga_Barang' => 'required|numeric|min:0',
    //             'items.*.Nama_Barang' => 'nullable|string',
    //             'items.*.Brand' => 'nullable|string',
    //             'items.*.Garansi' => 'nullable|string',
    //             'items.*.Deskripsi_Barang' => 'nullable|string',
    //             'items.*.Kode_Vendor' => 'nullable|string',
    //         ]);

    //         // Log data validasi berhasil
    //         Log::info('Validated Data:', $validatedData);
    

    //         // Retrieve Purchase Request
    //         $purchaseRequest = PurchaseRequest::where('Kode_PR', $validatedData['Kode_PR'])->first();
    //         if (!$purchaseRequest) {
    //                 Log::error('Purchase Request not found:', ['Kode_PR' => $validatedData['Kode_PR']]);
    //                 return back()->with('error', 'Purchase Request not found.');
    //             }

    //         Log::info('Purchase Request ditemukan:', $purchaseRequest->toArray());

    //              // Retrieve the Karyawan's Budget ID from Data_Karyawan
    //         $karyawan = User::where('Kode_Karyawan', $purchaseRequest->Kode_Karyawan)->first();
    //         if (!$karyawan) {
    //             Log::error('Karyawan not found:', ['Kode_Karyawan' => $purchaseRequest->Kode_Karyawan]);
    //             return back()->with('error', 'Karyawan not found.');
    //         }

    //         $budget = Budget::where('Kode_Budget_Departement', $karyawan->Budget_ID)->first();
    //             if (!$budget) {
    //                 Log::error('Budget not found:', ['Budget_ID' => $karyawan->Budget_ID]);
    //                 return back()->with('error', 'Budget not found.');
    //             }
            
    //         Log::info('Budget ditemukan:', $budget->toArray());

    //         $remainingBudget = $budget->Budget_Amount - $validatedData['Grand_Total'];
            
    //         Log::info('Remaining Budget:', ['Remaining' => $remainingBudget]);
    
    //         if ($remainingBudget < 0) {
    //             Log::error('Insufficient budget:', [
    //                 'Remaining' => $remainingBudget,
    //                 'Grand_Total' => $validatedData['Grand_Total']
    //             ]);
    //             return back()->with('error', 'Insufficient budget for this Purchase Order.');
    //         }
    
    //         // Reduce the budget
    //         $budget->Budget_Amount = $remainingBudget;
    //         $budget->save();
    
    
    //         // Lanjutkan proses penyimpanan
    //         $kodePO = PurchaseOrder::generateKodePO($request->Project_Name);
    
    //         $purchaseOrder = PurchaseOrder::create([
    //             'Kode_PO' => $kodePO,
    //             'Kode_RFQ' => $request->Kode_RFQ,
    //             'Kode_PR' => $request->Kode_PR,
    //             'Kode_Vendor' => $request->Kode_Vendor,
    //             'Tanggal_PO_Dibuat' => now(),
    //             'Tanggal_Diperlukan' => $request->Tanggal_Diperlukan,
    //             'Tujuan_PO' => $request->Tujuan_PO,
    //             'Project_Name' => $request->Project_Name,
    //             'Alamat_Perusahaan' => $request->Alamat_Perusahaan,
    //             'Departement' => $request->Departement,
    //             'Kode_Karyawan' => $request->Kode_Karyawan,
    //             'Request_By' => $request->Request_By,
    //             'Currency' => $request->Currency ?? 'IDR',
    //             'Discount' => $request->Discount,
    //             'VAT' => $request->VAT,
    //             'Grand_Total' => $request->Grand_Total,
    //             'Status_PO' => 'Menunggu Approval',
    //             'Diproses_Oleh' => Auth::user()->name,
    //             'Catatan' => $request->Catatan,
    //             'Term_Of_Payment' => $request->Term_Of_Payment,
    //             'Shipping_Cost' => $request->Shipping_Cost,
    //         ]);
    
    //         foreach ($validatedData['items'] as $item) {
    //             $kodeItemPO = "ITEM-" . str_pad(PurchaseOrderDetails::whereYear('created_at', now()->year)->count() + 1, 4, '0', STR_PAD_LEFT) . '-' . now()->format('n') . '-' . now()->year;
    
    //             PurchaseOrderDetails::create([
    //                 'Kode_Item_PO' => $kodeItemPO,
    //                 'Kode_Vendor' => $purchaseOrder->Kode_Vendor,
    //                 'Kode_PO' => $purchaseOrder->Kode_PO,
    //                 'Kode_Barang' => $item['Kode_Barang'],
    //                 'Brand' => $item['Brand'],
    //                 'Nama_Barang' => $item['Nama_Barang'] ?? null,
    //                 'Deskripsi_Barang' => $item['Deskripsi_Barang'] ?? null,
    //                 'Jumlah_Barang' => $item['Jumlah_Barang'],
    //                 'Currency' => $request->Currency ?? 'IDR',
    //                 'Harga_Barang' => $item['Harga_Barang'],
    //                 'Total_Harga' => $item['Jumlah_Barang'] * $item['Harga_Barang'],
    //                 'Garansi' => $item['Garansi'] ?? null,
    //             ]);
    //         }
    
    //         // Update Status_PR menjadi "DiProses"
    //         $purchaseRequest = PurchaseRequest::where('Kode_PR', $request->Kode_PR)->first();
    //         if ($purchaseRequest) {
    //             $purchaseRequest->update(['Status_PR' => 'DiProses']);
    //         }   
    
    //         // Update Status_RFQ menjadi "On Process"
    //         Log::info('Mencari RFQ dengan Kode_RFQ: ' . $request->Kode_RFQ);
    //         $rfq = RFQ::where('Kode_RFQ', $request->Kode_RFQ)->first();
    
    //         if ($rfq) {
    //             Log::info('RFQ ditemukan:', $rfq->toArray());
    //             $rfq->update(['Status_RFQ' => 'On Process']);
    //             Log::info('Status_RFQ berhasil diperbarui ke "On Process".');
    //         } else {
    //             Log::warning('RFQ tidak ditemukan untuk Kode_RFQ: ' . $request->Kode_RFQ);
    //         }

    //         Mail::to('rafaelbani1230@gmail.com')->send(new PRSubmittedNotification($purchaseRequest));

    
    //         DB::commit();
    
    //         // Redirect ke halaman detail PR setelah berhasil
    //         return redirect()->route('Admin.DetailPR', ['id' => $request->Kode_PR])
    //             ->with('success', 'Purchase Order berhasil disimpan.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error saat menyimpan PO: ' . $e->getMessage());
    //         return response()->json(['error' => 'Terjadi kesalahan saat menyimpan Purchase Order: ' . $e->getMessage()], 500);
    //     }
    // }



    public function POSave(Request $request)
    {
        try {
            Log::info('POSave function called', ['request_data' => $request->all()]);

            // Convert input values to float
            $request->merge([
                'Grand_Total' => (float) str_replace(['.', ','], ['', ''], $request->Grand_Total),
                'Discount' => (float) str_replace(['.', ','], ['', ''], $request->Discount),
                'VAT' => (float) str_replace(['.', ','], ['', ''], $request->VAT),
            ]);

            Log::info('Data after merging:', ['merged_data' => $request->all()]);

            // Validate request
            $validator = Validator::make($request->all(), [
                'Kode_PR' => 'required|string|max:30',
                'Kode_Vendor' => 'required|string|max:30',
                'Kode_Karyawan' => 'nullable|string|max:30',
                'Tanggal_PO_Dibuat' => 'required|date',
                'Tanggal_Diperlukan' => 'nullable|date',
                'Tujuan_PO' => 'required|string',
                'Departement' => 'required|string',
                'Tanggal_Barang_Diterima' => 'nullable|date',
                'DiTerima_Oleh' => 'nullable|string',
                'Term_Of_Payment' => 'nullable|string',
                'Shipping_Cost' => 'nullable|numeric',
                'Discount' => 'nullable|numeric',
                'VAT' => 'nullable|numeric',
                'Grand_Total' => 'required|numeric',
                'items' => 'required|array',
                'items.*.Kode_Barang' => 'required|string',
                'items.*.Jumlah_Barang' => 'required|integer',
                'items.*.Harga_Barang' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                Log::error('Validation failed', ['errors' => $validator->errors()]);
                return redirect()->route('Admin.POPage')->withErrors($validator)->withInput();
            }

            DB::beginTransaction();
            Log::info('Transaction started');

            // Generate Kode_PO
            $kodePO = PurchaseOrder::generateKodePO($request->Project_Name);
            Log::info('Generated Kode_PO', ['Kode_PO' => $kodePO]);

            // Save Purchase Order
            $purchaseOrder = new PurchaseOrder();
            $purchaseOrder->fill($request->only([
                'Kode_PR', 'Kode_Vendor', 'Kode_Karyawan', 'Tanggal_PO_Dibuat',
                'Project_Name', 'Alamat_Perusahaan', 'Tanggal_Diperlukan',
                'Tujuan_PO', 'Departement', 'Tanggal_Barang_Diterima',
                'DiTerima_Oleh', 'Term_Of_Payment', 'Shipping_Cost',
                'Discount', 'VAT', 'Grand_Total', 'Catatan'
            ]));
            $purchaseOrder->Kode_PO = $kodePO;
            $purchaseOrder->Status_PO = 'Menunggu Approval';
            $purchaseOrder->save();

            Log::info('PurchaseOrder saved', ['purchase_order' => $purchaseOrder]);

            // Save Purchase Order Details
            foreach ($request->items as $item) {
                $kodeItemPO = "ITEM-" . str_pad(PurchaseOrderDetails::whereYear('created_at', now()->year)->count() + 1, 4, '0', STR_PAD_LEFT) . '-' . now()->format('n') . '-' . now()->year;

                $purchaseOrderDetail = new PurchaseOrderDetails();
                $purchaseOrderDetail->fill($item);
                $purchaseOrderDetail->Kode_Item_PO = $kodeItemPO;
                $purchaseOrderDetail->Kode_PO = $kodePO;
                $purchaseOrderDetail->Kode_Vendor = $request->Kode_Vendor;
                $purchaseOrderDetail->Total_Harga = $item['Jumlah_Barang'] * $item['Harga_Barang'];
                $purchaseOrderDetail->Currency = $item['Currency'] ?? 'IDR';
                $purchaseOrderDetail->Garansi = $item['Garansi'];
                $purchaseOrderDetail->save();
            }

            // Update RFQ Status
            $rfq = RFQ::where('Kode_RFQ', $request->Kode_RFQ)->first();
            if ($rfq) {
                $rfq->Status_RFQ = 'On Process';
                $rfq->save();
                Log::info('RFQ status updated', ['Kode_RFQ' => $request->Kode_RFQ]);
            }

            // Send email notification to the manager for approval
            $managerEmail = 'rafaelbani03@gmail.com'; // You can retrieve this dynamically based on your application
            Mail::to($managerEmail)->send(new PurchaseOrderApprovalMail($purchaseOrder));

            // === 2. Kirim Notifikasi WhatsApp ke Manager ===
            $itemsList = "";
            foreach ($request->items as $item) {
                $itemsList .= "📦 *Nama Barang:* {$item['Nama_Barang']}\n"
                            . "🔢 *Jumlah:* {$item['Jumlah_Barang']}\n"
                            . "💰 *Harga:* Rp " . number_format($item['Harga_Barang'], 0, ',', '.') . "\n\n";
            }

            $message = "📢 *Notifikasi Purchase Order Baru* 📢\n\n"
                . "🆔 *Kode PO:* $kodePO\n"
                . "🏢 *Vendor:* $request->Kode_Vendor\n"
                . "📂 *Departement:* $request->Departement\n"
                . "📌 *Tujuan PO:* $request->Tujuan_PO\n"
                . "⏳ *Status:* Menunggu Approval\n\n"
                . "📦 *Barang yang Dipesan:*\n"
                . "$itemsList"
                . "💵 *Grand Total:* Rp " . number_format($request->Grand_Total, 0, ',', '.') . "\n\n"
                . "🔗 *Detail PO:* " . url("/Admin/FormPO/{$request->Project_Name}/{$kodePO}/" . now()->format('n') . "/" . now()->year) . "\n\n"
                . "Terima kasih.";

            $whatsappService = new WhatsAppService();
            $whatsappService->sendMessage(env('ADMIN_WHATSAPP_NUMBER'), $message);

            DB::commit();
            Log::info('Transaction committed successfully');

            return redirect()->route('Admin.POPage')->with('success', 'Purchase Order and details saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving Purchase Order', ['error_message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('Admin.POPage')->with('error', 'Error saving Purchase Order and details: ' . $e->getMessage());
        }
    }



    // public function POSave(Request $request)
    // {
       
    //     $request->merge([
    //         'Grand_Total' => (float) str_replace(['.', ','], ['', ''], $request->Grand_Total),
    //         'Discount' => (float) str_replace(['.', ','], ['', ''], $request->Discount),
    //         'VAT' => (float) str_replace(['.', ','], ['', ''], $request->VAT),
    //     ]);
    
    //     // Validasi data dari form PO
    //     $validator = Validator::make($request->all(), [
    //         'Kode_PR' => 'required|string|max:30',
    //         'Kode_Vendor' => 'required|string|max:30',
    //         'Kode_Karyawan' => 'nullable|string|max:30',
    //         'Tanggal_PO_Dibuat' => 'required|date',
    //         'Tanggal_Diperlukan' => 'nullable|date',
    //         'Tujuan_PO' => 'required|string',
    //         'Departement' => 'required|string',
    //         'Tanggal_Barang_Diterima' => 'nullable|date',
    //         'DiTerima_Oleh' => 'nullable|string',
    //         'Term_Of_Payment' => 'nullable|string',
    //         'Shipping_Cost' => 'nullable|numeric',
    //         'Discount' => 'nullable|numeric',
    //         'VAT' => 'nullable|numeric', 
    //         'Grand_Total' => 'required|numeric',
    //         'items' => 'required|array',
    //         'items.*.Kode_Barang' => 'required|string',
    //         'items.*.Jumlah_Barang' => 'required|integer',
    //         'items.*.Harga_Barang' => 'required|numeric',
    //     ]);
    
    //     if ($validator->fails()) {
    //         return redirect()->route('Admin.POPage')->withErrors($validator)->withInput();
    //     }
    
    //     DB::beginTransaction();
    
    //     try {
    //         $kodePO = PurchaseOrder::generateKodePO($request->Project_Name);
    
    //         // Simpan data Purchase Order (PO)
    //         $purchaseOrder = new PurchaseOrder();
    //         $purchaseOrder->Kode_PO = $kodePO;
    //         $purchaseOrder->Kode_PR = $request->Kode_PR;
    //         $purchaseOrder->Kode_Vendor = $request->Kode_Vendor;
    //         $purchaseOrder->Kode_Karyawan = $request->Kode_Karyawan;
    //         $purchaseOrder->Tanggal_PO_Dibuat = $request->Tanggal_PO_Dibuat;
    //         $purchaseOrder->Project_Name = $request->Project_Name;
    //         $purchaseOrder->Alamat_Perusahaan = $request->Alamat_Perusahaan;
    //         $purchaseOrder->Tanggal_Diperlukan = $request->Tanggal_Diperlukan;
    //         $purchaseOrder->Tujuan_PO = $request->Tujuan_PO;
    //         $purchaseOrder->Departement = $request->Departement;
    //         $purchaseOrder->Tanggal_Barang_Diterima = $request->Tanggal_Barang_Diterima;
    //         $purchaseOrder->DiTerima_Oleh = $request->DiTerima_Oleh;
    //         $purchaseOrder->Term_Of_Payment = $request->Term_Of_Payment;
    //         $purchaseOrder->Shipping_Cost = $request->Shipping_Cost;
    //         $purchaseOrder->Discount = $request->Discount_Percent;
    //         $purchaseOrder->VAT = $request->VAT;
    //         $purchaseOrder->Grand_Total = $request->Grand_Total;
    //         $purchaseOrder->Status_PO = 'Menunggu Approval';
    //         $purchaseOrder->Catatan = $request->Catatan;
    
    //         // Simpan ke database
    //         $purchaseOrder->save();
    
    //         // Simpan data detail Purchase Order (PO Details)
    //         foreach ($request->items as $item) {
    //             foreach ($item['details'] as $detail) {
    //                 $kodeItemPO = "ITEM-" . str_pad(PurchaseOrderDetails::whereYear('created_at', now()->year)->count() + 1, 4, '0', STR_PAD_LEFT) . '-' . now()->format('n') . '-' . now()->year;
    
    //                 $purchaseOrderDetail = new PurchaseOrderDetails();
    //                 $purchaseOrderDetail->Kode_Item_PO = $kodeItemPO;
    //                 $purchaseOrderDetail->Kode_PO = $kodePO;
    //                 $purchaseOrderDetail->Kode_Barang = $detail['Kode_Barang'];
    //                 $purchaseOrderDetail->Kode_Vendor = $request->Kode_Vendor;
    //                 $purchaseOrderDetail->Nama_Barang = $detail['Nama_Barang'];
    //                 $purchaseOrderDetail->Deskripsi_Barang = $detail['Deskripsi_Barang'];
    //                 $purchaseOrderDetail->Jumlah_Barang = $detail['Jumlah_Barang'];
    //                 $purchaseOrderDetail->Harga_Barang = $detail['Harga_Barang'];
    //                 $purchaseOrderDetail->Total_Harga = $detail['Jumlah_Barang'] * $detail['Harga_Barang'];
    //                 $purchaseOrderDetail->Currency = $detail['Currency'] ?? 'IDR'; // Default to IDR if not provided
    //                 $purchaseOrderDetail->Garansi = $detail['Garansi'] ?? null;
    
    //                 $purchaseOrderDetail->save();
    //             }
    //         }
    //         // Update Status_RFQ menjadi "Menunggu Approval"
    //             $rfq = rfq::where('Kode_RFQ', $request->Kode_RFQ)->first();
    //             if ($rfq) {
    //                 $rfq->Status_RFQ = 'Menunggu Approval';
    //                 $rfq->save();
    //             }

    //         // Commit transaksi jika semua data berhasil disimpan
    //         DB::commit();
    
    //         // Redirect kembali ke halaman Admin.POPage dengan pesan sukses
    //         return redirect()->route('Admin.POPage')->with('success', 'Purchase Order and details saved successfully.');
                
    //     } catch (\Exception $e) {
    //         // Rollback transaksi jika terjadi kesalahan
    //         DB::rollBack();
    
    //         // Redirect kembali ke halaman Admin.POPage dengan pesan error
    //         return redirect()->route('Admin.POPage')->with('error', 'Error saving Purchase Order and details: ' . $e->getMessage());
    //     }
    // }
    
    
    


    


    // public function POSave(Request $request)
    // {
    //     Log::info('Data yang diterima:', $request->all());
    //     Log::info('Items yang diterima:', ['items' => $request->items]);

    //     DB::beginTransaction();
    //     try {
    //         // Konversi nilai numerik dari format lokal ke format numerik standar
    //         $request->merge([
    //             'Grand_Total' => (float) str_replace(['.', ','], ['', ''], $request->Grand_Total),
    //             'Discount' => (float) str_replace(['.', ','], ['', ''], $request->Discount),
    //             'VAT' => (float) str_replace(['.', ','], ['', ''], $request->VAT),
    //         ]);

    //         // Proses setiap item untuk membersihkan format angka
    //         $items = $request->input('items');

    //         foreach ($items as &$item) {
    //             foreach ($item['details'] as &$detail) {
    //                 $detail['Harga_Barang'] = (float) str_replace(['.', ','], ['', ''], $detail['Harga_Barang']);
    //                 $detail['Total_Harga'] = (float) str_replace(['.', ','], ['', ''], $detail['Total_Harga']);
    //             }
    //         }

    //         // Validasi data PO
    //         $validator = Validator::make($request->all(), [
    //             'Kode_PR' => 'required',
    //             'Kode_RFQ' => 'required',
    //             'Kode_Vendor' => 'required|string',
    //             'Tanggal_Diperlukan' => 'required|date',
    //             'Tujuan_PO' => 'required|string',
    //             'Project_Name' => 'required|string',
    //             'Term_Of_Payment' => 'required|string',
    //             'Shipping_Cost' => 'required|numeric',
    //             'Alamat_Perusahaan' => 'required|string',
    //             'Departement' => 'required|string',
    //             'Request_By' => 'required|string',
    //             'Discount' => 'nullable|numeric',
    //             'VAT' => 'nullable|numeric',
    //             'Grand_Total' => 'required|numeric',
    //             'items' => 'required|array|min:1',
    //             'items.*.details' => 'required|array',
    //             'items.*.details.*.Kode_Barang' => 'required|string',
    //             'items.*.details.*.Jumlah_Barang' => 'required|integer|min:1',
    //             'items.*.details.*.Harga_Barang' => 'required|string',
    //             'items.*.Nama_Barang' => 'nullable|string',
    //             'items.*.Brand' => 'nullable|string',
    //             'items.*.Garansi' => 'nullable|string',
    //             'items.*.Deskripsi_Barang' => 'nullable|string',
    //             'items.*.Kode_Vendor' => 'nullable|string',
    //         ]);

    //         Log::info('Data Item:', ['items' => $request->items]);

    //         if ($validator->fails()) {
    //             // Log validasi gagal
    //             Log::error('Validasi gagal dengan kesalahan:', ['errors' => $validator->errors()]);
    //             return response()->json(['error' => $validator->errors()], 422);
    //         }

    //         // Retrieve Purchase Request
    //         $purchaseRequest = PurchaseRequest::where('Kode_PR', $request->Kode_PR)->first();
    //         if (!$purchaseRequest) {
    //             Log::error('Purchase Request tidak ditemukan:', ['Kode_PR' => $request->Kode_PR]);
    //             return back()->with('error', 'Purchase Request tidak ditemukan.');
    //         }

    //         Log::info('Purchase Request ditemukan:', $purchaseRequest->toArray());

    //         // Retrieve the Karyawan's Budget ID from Data_Karyawan
    //         $karyawan = User::where('Kode_Karyawan', $purchaseRequest->Kode_Karyawan)->first();
    //         if (!$karyawan) {
    //             Log::error('Karyawan tidak ditemukan:', ['Kode_Karyawan' => $purchaseRequest->Kode_Karyawan]);
    //             return back()->with('error', 'Karyawan tidak ditemukan.');
    //         }

    //         $budget = Budget::where('Kode_Budget_Departement', $karyawan->Budget_ID)->first();
    //         if (!$budget) {
    //             Log::error('Budget tidak ditemukan:', ['Budget_ID' => $karyawan->Budget_ID]);
    //             return back()->with('error', 'Budget tidak ditemukan.');
    //         }

    //         Log::info('Budget ditemukan:', $budget->toArray());

    //         $remainingBudget = $budget->Budget_Amount - $request->Grand_Total;

    //         Log::info('Remaining Budget:', ['Remaining' => $remainingBudget]);

    //         if ($remainingBudget < 0) {
    //             Log::error('Insufficient budget:', [
    //                 'Remaining' => $remainingBudget,
    //                 'Grand_Total' => $request->Grand_Total
    //             ]);
    //             return back()->with('error', 'Insufficient budget for this Purchase Order.');
    //         }

    //         // Reduce the budget
    //         $budget->Budget_Amount = $remainingBudget;
    //         $budget->save();

    //         // Lanjutkan proses penyimpanan
    //         $kodePO = PurchaseOrder::generateKodePO($request->Project_Name);

    //         $purchaseOrder = PurchaseOrder::create([
    //             'Kode_PO' => $kodePO,
    //             'Kode_RFQ' => $request->Kode_RFQ,
    //             'Kode_PR' => $request->Kode_PR,
    //             'Kode_Vendor' => $request->Kode_Vendor,
    //             'Tanggal_PO_Dibuat' => now(),
    //             'Tanggal_Diperlukan' => $request->Tanggal_Diperlukan,
    //             'Tujuan_PO' => $request->Tujuan_PO,
    //             'Project_Name' => $request->Project_Name,
    //             'Alamat_Perusahaan' => $request->Alamat_Perusahaan,
    //             'Departement' => $request->Departement,
    //             'Kode_Karyawan' => $request->Kode_Karyawan,
    //             'Request_By' => $request->Request_By,
    //             'Currency' => $request->Currency ?? 'IDR',
    //             'Discount' => $request->Discount,
    //             'VAT' => $request->VAT,
    //             'Grand_Total' => $request->Grand_Total,
    //             'Status_PO' => 'Menunggu Approval',
    //             'Diproses_Oleh' => Auth::user()->name,
    //             'Catatan' => $request->Catatan,
    //             'Term_Of_Payment' => $request->Term_Of_Payment,
    //             'Shipping_Cost' => $request->Shipping_Cost,
    //         ]);
            
    //         foreach ($request->items as $item) {
    //             if (isset($item['details']) && is_array($item['details'])) {
    //                 foreach ($item['details'] as $detail) {
    //                     if (!isset($detail['Kode_Barang'])) {
    //                         Log::error('Kode_Barang missing for detail:', $detail);
    //                         continue;
    //                     }
            
    //                     // Menyesuaikan dengan form input
    //                     $kodeItemPO = "ITEM-" . str_pad(PurchaseOrderDetails::whereYear('created_at', now()->year)->count() + 1, 4, '0', STR_PAD_LEFT) . '-' . now()->format('n') . '-' . now()->year;
            
    //                     // Menyimpan data detail barang sesuai dengan form input
    //                     PurchaseOrderDetails::create([
    //                         'Kode_Item_PO' => $kodeItemPO,
    //                         'Kode_Vendor' => $purchaseOrder->Kode_Vendor,
    //                         'Kode_PO' => $purchaseOrder->Kode_PO,
    //                         'Kode_Barang' => $detail['Kode_Barang'],
    //                         'Brand' => $detail['Brand'],
    //                         'Nama_Barang' => $detail['Nama_Barang'] ?? null,
    //                         'Deskripsi_Barang' => $detail['Deskripsi_Barang'] ?? null,
    //                         'Jumlah_Barang' => isset($detail['Jumlah_Barang']) ? (int) $detail['Jumlah_Barang'] : 0,  // Pastikan jumlah barang valid
    //                         'Currency' => $request->Currency ?? 'IDR',
    //                         'Harga_Barang' => isset($detail['Harga_Barang']) ? (float) $detail['Harga_Barang'] : 0,  // Pastikan harga barang valid
    //                         'Total_Harga' => isset($detail['Jumlah_Barang']) && isset($detail['Harga_Barang']) ? $detail['Jumlah_Barang'] * $detail['Harga_Barang'] : 0,
    //                         'Garansi' => $detail['Garansi'] ?? null,
    //                     ]);
    //                 }
    //             }
    //         }
            




    //         // Update Status_PR menjadi "DiProses"
    //         $purchaseRequest->update(['Status_PR' => 'DiProses']);

    //         // Update Status_RFQ menjadi "On Process"
    //         $rfq = RFQ::where('Kode_RFQ', $request->Kode_RFQ)->first();

    //         if ($rfq) {
    //             $rfq->update(['Status_RFQ' => 'On Process']);
    //             Log::info('Status_RFQ berhasil diperbarui ke "On Process".');
    //         } else {
    //             Log::warning('RFQ tidak ditemukan untuk Kode_RFQ: ' . $request->Kode_RFQ);
    //         }

    //         // Send email notification
    //         Mail::to('rafaelbani1230@gmail.com')->send(new PRSubmittedNotification($purchaseRequest));

    //         DB::commit();

    //         // Redirect ke halaman detail PR setelah berhasil
    //         return redirect()->route('Admin.DetailPR', ['id' => $request->Kode_PR])
    //             ->with('success', 'Purchase Order berhasil disimpan.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error saat menyimpan PO: ' . $e->getMessage(), [
    //             'stack' => $e->getTraceAsString(),
    //             'request' => $request->all()
    //         ]);
    //         return response()->json(['error' => 'Terjadi kesalahan saat menyimpan Purchase Order: ' . $e->getMessage()], 500);
    //     }
    // }


    // Mengarahkan ke Halaman Detail RFQ
    public function DetailRFQ($id)
    {
        try {
            $rfq = RFQ::where('Kode_RFQ', $id)->firstOrFail();

            $rfqDetails = $rfq->details;

            return view('Admin.DetailRFQ', compact('rfq', 'rfqDetails'));
        } catch (\Exception $e) {
            Log::error('Error fetching RFQ details:', ['message' => $e->getMessage()]);
            return redirect()->route('Admin.POPage')->with('error', 'Failed to load RFQ details.');
        }
    }

    public function acceptRFQ($id)
    {
        $rfq = RFQ::findOrFail($id);
    
        $rfq->Status_RFQ = 'Accepted';
    
        $rfq->purchaseRequest->Status_PR = 'DiProses';
    
        $rfq->save();
    
        return response()->json([
            'message' => 'RFQ successfully accepted and status_pr updated to DiProses.',
        ]);
    }
    
    public function rejectRFQ($id)
    {
        $rfq = RFQ::findOrFail($id);
    
        $rfq->Status_RFQ = 'Rejected';
    
        $rfq->purchaseRequest->Status_PR = 'DiTolak';
    
        $rfq->save();
    
        return response()->json([
            'message' => 'RFQ successfully rejected and status_pr updated to DiTolak.',
        ]);
    }

    public function DetailPO($id)
    {
        try {
            $po = PurchaseOrder::with(['items', 'purchaseRequest.rfqs', 'vendor'])
            ->where('Kode_PO', $id)
            ->first();

            $Kode_PR = $po->Kode_PR;

            // Ambil data RFQ Negotiation berdasarkan Kode_PR yang ada di PO
            $rfqNegotiations = RFQNegotiation::where('Kode_PR', $Kode_PR)
            ->where('Kode_Vendor', $po->vendor->Kode_Vendor)  
            ->with('vendor')  
            ->get();

            // $rfqNegotiations = RFQNegotiation::where('Kode_PR', $Kode_PR)
            // ->with('vendor') 
            // ->get();

            return view('Admin.DetailPO', compact('po','rfqNegotiations' ));
        } catch (\Exception $e) {
            Log::error('Error fetching RFQ details:', ['message' => $e->getMessage()]);
            return redirect()->route('Admin.POPage')->with('error', 'Failed to load RFQ details.');
        }
    }

    public function exportPDF($kode_po)
    {
        // Ambil data Purchase Order berdasarkan kode PO
        $purchaseOrder = PurchaseOrder::with('items')->where('Kode_PO', $kode_po)->first();
    
        if (!$purchaseOrder) {
            return redirect()->back()->with('error', 'Purchase Order not found.');
        }
    
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('PDF.POPdf', [
            'purchaseOrder' => $purchaseOrder,
            'items' => $purchaseOrder->items,
        ]);
    
        // Unduh PDF
        return $pdf->download("Purchase_Order-{$kode_po}.pdf");
    }
    
    public function TerimaPOPage(){
        $terimaPO = DB::table('purchase_order')
        ->whereIn('Status_PO', ['Dalam Pengiriman'])
        ->paginate(10); ;

        $complaintLogs = DB::table('complaint_log')
        ->orderBy('Tanggal_Keluhan', 'desc')
        ->paginate(5);

        return view('Admin.DataTerimaBarang', compact('terimaPO','complaintLogs'));
    }

    public function FormTerimaBarang($kode_po)
    {
        $purchaseOrders = PurchaseOrder::with(['vendor', 'karyawan', 'details.masterBarang'])
            ->where('Kode_PO', $kode_po)
            ->firstOrFail();
    
        $purchaseOrderDetails = $purchaseOrders->details ?? collect();
    
        Log::info('Purchase Order Details:', ['details' => $purchaseOrderDetails]);
    
        return view('Admin.FormTerimaBarang', compact('purchaseOrders', 'purchaseOrderDetails'));
    }
   
    // Terima Barang Semua barang yg diterima = Asset
    public function saveReceivedGoods(Request $request)
    {
        // Bersihkan format Rupiah dari Grand_Total
        $request->merge([
            'Grand_Total' => str_replace(['Rp', '.', ' '], '', $request->Grand_Total)
        ]);
    
        // Validasi data input
        $validatedData = $request->validate([
            'Kode_PO' => 'required',
            'Kode_Vendor' => 'required',
            'No_Invoice' => 'required|unique:asset,No_Invoice', 
            'Kode_Karyawan' => 'required',
            'Project_Name' => 'required',
            'Tanggal_PO_Dibuat' => 'required|date',
            'Tanggal_Barang_Diterima' => 'required|date_format:Y-m-d\TH:i',
            'Departement' => 'required',
            'Grand_Total' => 'required|numeric',
            'items' => 'required|array', 
            'items.*.Nama_Barang' => 'required|string',
            'items.*.Deskripsi_Barang' => 'nullable|string',
            'items.*.Jumlah_Barang' => 'required|integer',
            'items.*.maintenance_months' => 'nullable|numeric|min:0', 
            'Bukti_Invoice' => 'nullable|array',
            'Bukti_Invoice.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,docx,mp4,mov,avi,mkv|max:10240',
        ]);
    
        DB::beginTransaction();
    
        try {
            // Pengecekan apakah No_Invoice sudah ada di database
            $existingInvoice = Kelola_Asset::where('No_Invoice', $request->No_Invoice)->first();
            if ($existingInvoice) {
                return redirect()->back()->withErrors(['No_Invoice' => 'No. Invoice sudah terdaftar.']);
            }
    
            // Ambil data Purchase Order berdasarkan Kode_PO
            $purchaseOrder = PurchaseOrder::where('Kode_PO', $request->Kode_PO)->first();
            if (!$purchaseOrder) {
                return redirect()->back()->withErrors(['Kode_PO' => 'Purchase Order tidak ditemukan.']);
            }
    
            // Update data di tabel PurchaseOrder
            $purchaseOrder->Tanggal_Barang_Diterima = $request->Tanggal_Barang_Diterima;
            $purchaseOrder->Status_PO = 'Selesai';
            $purchaseOrder->save();

            // public function detailAsset($kodeAsset)
            // {
            //     // Cari data aset berdasarkan kode dan relasi lainnya
            //     $asset = Kelola_Asset::with(['purchaseOrder', 'vendor', 'barang', 'karyawan', 'maintenanceHistory'])
            //         ->where('Kode_Asset', $kodeAsset)
            //         ->first();
        
            //     if ($asset) {
            //         if (!empty($asset->Bukti_Invoice)) {
            //             $asset->Bukti_Invoice = json_decode($asset->Bukti_Invoice, true);
            //         }
        
            //         return view('Admin.DetailAsset', compact('asset'));
            //     } else {
            //         return redirect()->route('Admin.DetailAsset')->with('error', 'Asset not found');
            //     }
            // }
    
            // Simpan Bukti Invoice
            $bukti_invoice = null;
            if ($request->hasFile('Bukti_Invoice')) {
                $kodeMaintenance = $request->Kode_Maintenance ?? 'default';
                $directory = "BuktiInvoice/$kodeMaintenance";
    
                if (!Storage::exists($directory)) { 
                    Storage::makeDirectory($directory);
                }
    
                $uploadedPaths = [];
                foreach ($request->file('Bukti_Invoice') as $file) {
                    $newFileName = "invoice_" . time() . "_" . uniqid() . "." . $file->getClientOriginalExtension();
                    $path = $file->storeAs($directory, $newFileName, 'public');
                    $uploadedPaths[] = $path;
                }
    
                $bukti_invoice = json_encode($uploadedPaths);
            }
    
            foreach ($request->items as $item) {
                $poDetail = PurchaseOrderDetails::where('Kode_PO', $request->Kode_PO)
                    ->where('Kode_Barang', $item['kode_barang'])
                    ->first();
    
                if (!$poDetail) {
                    return redirect()->back()->withErrors([
                        'error' => "Detail untuk barang dengan kode {$item['kode_barang']} tidak ditemukan di PO Detail.",
                    ]);
                }
    
                // Mengonversi bulan ke menit
                $maintenance_months = $item['maintenance_months'] ?? 0;
                $maintenance_minutes = $maintenance_months * 30 * 24 * 60; // Mengonversi bulan ke menit
    
                for ($i = 0; $i < $item['Jumlah_Barang']; $i++) {
                    $kodeAsset = Kelola_Asset::generateKodeAsset($request->Departement);
    
                    $asset = new Kelola_Asset();
                    $asset->Kode_Asset = $kodeAsset;
                    $asset->Kode_PO = $request->Kode_PO;
                    $asset->Kode_Vendor = $request->Kode_Vendor;
                    $asset->Nama_Vendor = $request->Nama_Vendor;
                    $asset->No_Invoice = $request->No_Invoice;
                    $asset->Kode_Karyawan = $request->Kode_Karyawan;
                    $asset->Kode_Barang = $item['kode_barang'];
                    $asset->Nama_Barang = $item['Nama_Barang'];
                    $asset->Deskripsi_Barang = $item['Deskripsi_Barang'];
                    $asset->Harga_Barang = $poDetail->Harga_Barang;
                    $asset->Project_Name = $request->Project_Name;
                    $asset->Tanggal_PO_Dibuat = $request->Tanggal_PO_Dibuat;
                    $asset->Tanggal_Barang_Diterima = $request->Tanggal_Barang_Diterima;
                    $asset->Departement = $request->Departement;
                    $asset->Jumlah_Barang = 1;
                    $asset->Bukti_Invoice = $bukti_invoice;
    
                    // Menambahkan waktu maintenance dalam menit berdasarkan bulan yang diinput
                    $asset->Tanggal_Jadwal_Maintenance = Carbon::parse($asset->created_at)->addMinutes($maintenance_minutes);
                    $asset->Tanggal_Jadwal_Maintenance = Carbon::parse($asset->created_at)->addMinutes(10);

                    // Semua kategori menjadi "Asset" (Tidak perlu pengecekan kategori)
                    $asset->Status_Asset = 'Aktif';
    
                    $asset->save();
                    Log::info("Status Asset yang Disimpan:", ['Kode_Asset' => $asset->Kode_Asset, 'Status_Asset' => $asset->Status_Asset]);
    
                    $masterBarang = MasterBarang::where('Kode_Barang', $item['kode_barang'])->first();
                    $masterBarang->Jumlah_Barang_Masuk += 1;
                    $masterBarang->save();
                }
            }
    
            // Kirim email, WhatsApp notification, dan update PR jika perlu
            // ...
    
            DB::commit();
    
            return redirect()->route('Admin.TerimaBarang')->with('success', 'Goods have been successfully received, and budgets updated.');
        } catch (\Exception $e) {
            Log::error("Terjadi kesalahan: {$e->getMessage()}", [
                'Kode_PO' => $request->Kode_PO,
                'Tanggal_Barang_Diterima' => $request->Tanggal_Barang_Diterima ?? null,
                'Departement' => $request->Departement,
            ]);
    
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }
    


    // Terima Barang Simpan Jadi Asset Dengan Status asset nya ditentukan berdasarkan kategori
   
    // public function saveReceivedGoods(Request $request)
    // {
    //     // Bersihkan format Rupiah dari Grand_Total
    //     $request->merge([
    //         'Grand_Total' => str_replace(['Rp', '.', ' '], '', $request->Grand_Total)
    //     ]);

    //     // Validasi data input
    //     $validatedData = $request->validate([
    //         'Kode_PO' => 'required',
    //         'Kode_Vendor' => 'required',
    //         'No_Invoice' => 'required|unique:asset,No_Invoice', // Pengecekan unique untuk No_Invoice
    //         'Kode_Karyawan' => 'required',
    //         'Project_Name' => 'required',
    //         'Tanggal_PO_Dibuat' => 'required|date',
    //         'Tanggal_Barang_Diterima' => 'required|date_format:Y-m-d\TH:i',
    //         'Departement' => 'required',
    //         'Grand_Total' => 'required|numeric',
    //         'items' => 'required|array', // Pastikan items berupa array
    //         'items.*.Nama_Barang' => 'required|string',
    //         'items.*.Deskripsi_Barang' => 'nullable|string',
    //         'items.*.Jumlah_Barang' => 'required|integer',
    //         'Bukti_Invoice' => 'nullable|array',
    //         'Bukti_Invoice.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,docx,mp4,mov,avi,mkv|max:10240',
    //     ]);

    //     DB::beginTransaction();

    //     try {
    //         // Pengecekan apakah No_Invoice sudah ada di database
    //         $existingInvoice = Kelola_Asset::where('No_Invoice', $request->No_Invoice)->first();
    //         if ($existingInvoice) {
    //             return redirect()->back()->withErrors(['No_Invoice' => 'No. Invoice sudah terdaftar.']);
    //         }

    //         // Ambil data Purchase Order berdasarkan Kode_PO
    //         $purchaseOrder = PurchaseOrder::where('Kode_PO', $request->Kode_PO)->first();
    //         if (!$purchaseOrder) {
    //             return redirect()->back()->withErrors(['Kode_PO' => 'Purchase Order tidak ditemukan.']);
    //         }

    //         // Update data di tabel PurchaseOrder
    //         $purchaseOrder->Tanggal_Barang_Diterima = $request->Tanggal_Barang_Diterima;
    //         // $purchaseOrder->DiTerima_Oleh = $request->DiTerima_Oleh;
    //         $purchaseOrder->Status_PO = 'Selesai';
    //         $purchaseOrder->save();

    //         // Simpan Bukti Invoice
    //             $bukti_invoice = null;
    //             if ($request->hasFile('Bukti_Invoice')) {
    //                 $kodeMaintenance = $request->Kode_Maintenance ?? 'default';
    //                 $directory = "BuktiInvoice/$kodeMaintenance";

    //                 if (!Storage::exists($directory)) {
    //                     Storage::makeDirectory($directory);
    //                 }

    //                 $uploadedPaths = [];
    //                 foreach ($request->file('Bukti_Invoice') as $file) {
    //                     $newFileName = "invoice_" . time() . "_" . uniqid() . "." . $file->getClientOriginalExtension();
    //                     $path = $file->storeAs($directory, $newFileName, 'public');
    //                     $uploadedPaths[] = $path;
    //                 }

    //                 $bukti_invoice = json_encode($uploadedPaths);
    //             }

    //         foreach ($request->items as $item) {
    //             $poDetail = PurchaseOrderDetails::where('Kode_PO', $request->Kode_PO)
    //                 ->where('Kode_Barang', $item['kode_barang'])
    //                 ->first();

    //             if (!$poDetail) {
    //                 return redirect()->back()->withErrors([
    //                     'error' => "Detail untuk barang dengan kode {$item['kode_barang']} tidak ditemukan di PO Detail.",
    //                 ]);
    //             }

    //             for ($i = 0; $i < $item['Jumlah_Barang']; $i++) {
    //                 $kodeAsset = Kelola_Asset::generateKodeAsset($request->Departement);

    //                 $asset = new Kelola_Asset();
    //                 $asset->Kode_Asset = $kodeAsset;
    //                 $asset->Kode_PO = $request->Kode_PO;
    //                 $asset->Kode_Vendor = $request->Kode_Vendor;
    //                 $asset->Nama_Vendor = $request->Nama_Vendor;
    //                 $asset->No_Invoice = $request->No_Invoice;
    //                 $asset->Kode_Karyawan = $request->Kode_Karyawan;
    //                 $asset->Kode_Barang = $item['kode_barang'];
    //                 $asset->Nama_Barang = $item['Nama_Barang'];
    //                 $asset->Deskripsi_Barang = $item['Deskripsi_Barang'];
    //                 $asset->Harga_Barang = $poDetail->Harga_Barang;
    //                 $asset->Project_Name = $request->Project_Name;
    //                 $asset->Tanggal_PO_Dibuat = $request->Tanggal_PO_Dibuat;
    //                 $asset->Tanggal_Barang_Diterima = $request->Tanggal_Barang_Diterima;
    //                 $asset->Departement = $request->Departement;
    //                 $asset->Jumlah_Barang = 1;  
    //                 $asset->Bukti_Invoice = $bukti_invoice; 

    //                 // Menambahkan 5 menit ke waktu created_at untuk Tanggal_Jadwal_Maintenance
    //                 $asset->Tanggal_Jadwal_Maintenance = Carbon::parse($asset->created_at)->addMinutes(5);

    //                 $poDetail = PurchaseOrderDetails::where('Kode_PO', $request->Kode_PO)
    //                     ->where('Kode_Barang', $item['kode_barang'])
    //                     ->first();

    //                 if (!$poDetail) {
    //                     return redirect()->back()->withErrors([
    //                         'error' => "Detail untuk barang dengan kode {$item['kode_barang']} tidak ditemukan di PO Detail."
    //                     ]);
    //                 }

    //                 $kategoriBarang = $poDetail->Kode_Barang;

    //                 $barang = MasterBarang::where('Kode_Barang', $kategoriBarang)->first();

    //                 if (!$barang) {
    //                     return redirect()->back()->withErrors(['error' => 'Barang tidak ditemukan.']);
    //                 }

    //                 $kodeKategori = $barang->Kode_Kategori;

    //                 $kategoriData = Kategori::where('Kode_Kategori', $kodeKategori)->first();

    //                 if (!$kategoriData) {
    //                     return redirect()->back()->withErrors(['error' => 'Kategori tidak ditemukan.']);
    //                 }

    //                 $namaKategori = $kategoriData->Nama_Kategori;
    //                 Log::info("Nama Kategori yang Didapat:", ['namaKategori' => $namaKategori]);

    //                 // Pastikan Harga_Barang dan Jumlah_Barang memiliki nilai yang benar
    //                 $hargaBarang = $poDetail->Harga_Barang;
    //                 $jumlahBarang = $item['Jumlah_Barang'];

    //                 Log::info("Harga Barang: $hargaBarang, Jumlah Barang: $jumlahBarang");

    //                 // Penentuan Status Asset
    //                 switch ($namaKategori) {
    //                     case 'Peralatan Kantor':
    //                         $asset->Status_Asset = $hargaBarang >= 100000 ? 'Aktif' : 'Pengeluaran';
    //                         break;
    //                     case 'Alat Tulis Kantor':
    //                         $asset->Status_Asset = $jumlahBarang >= 2 && $hargaBarang > 100000 ? 'Aktif' : 'Pengeluaran';
    //                         break;
    //                     case 'Perangkat IT dan Elektronik':
    //                     case 'Peralatan Kebersihan':
    //                     case 'Perlengkapan Meeting dan Presentasi':
    //                     case 'Perlengkapan Kesehatan dan P3K':
    //                     case 'Bahan dan Alat Listrik':
    //                         $asset->Status_Asset = 'Aktif';
    //                         break;
    //                     case 'Alat dan Bahan Pantry':
    //                         $asset->Status_Asset = $jumlahBarang > 5 && $hargaBarang > 50000 ? 'Aktif' : 'Pengeluaran';
    //                         break;
    //                     default:
    //                         $asset->Status_Asset = 'Pengeluaran';
    //                         break;
    //                 }

    //                 $asset->save();
    //                 Log::info("Status Asset yang Disimpan:", ['Kode_Asset' => $asset->Kode_Asset, 'Status_Asset' => $asset->Status_Asset]);


    //                 $masterBarang = MasterBarang::where('Kode_Barang', $item['kode_barang'])->first();
    //                 $masterBarang->Jumlah_Barang_Masuk += 1; 
    //                 $masterBarang->save();
    //             }
    //         } 
    //         $complaint = Complaint::where('Kode_PO', $request->Kode_PO)->where('Status_Keluhan', 'Dalam Proses')->first();
    //         if ($complaint) {
    //             $complaint->status_keluhan = 'Selesai';
    //             $complaint->save();
    //             Log::info("Status keluhan untuk Kode_PO {$request->Kode_PO} diperbarui menjadi 'Selesai'.");
    //         } else {
    //             Log::warning("Tidak ditemukan keluhan dengan status 'Dalam Proses' untuk Kode_PO {$request->Kode_PO}.");
    //         }

    //         DB::commit();

    //         $namaKaryawan = User::where('Kode_Karyawan', $request->Kode_Karyawan)->value('Nama_Karyawan');
    //         $kodePO = $request->Kode_PO;
    //         $namaBarang = is_array($request->items) ? collect($request->items)->map(function ($item) {
    //             return [
    //                 'Nama_Barang' => $item['Nama_Barang'] ?? 'Tidak Diketahui',
    //                 'Deskripsi_Barang' => $item['Deskripsi_Barang'] ?? '-',
    //                 'Jumlah_Barang' => $item['Jumlah_Barang'] ?? 0,
    //             ];
    //         })->toArray() : [];


    //         // Update status PR menjadi 'Selesai'
    //         $purchaseRequest = PurchaseRequest::where('Kode_PO', $request->Kode_PO)->first();
    //         if ($purchaseRequest) {
    //             $purchaseRequest->Status_PR = 'Selesai';
    //             $purchaseRequest->save();
    //             Log::info("Status PR untuk Kode_PO {$request->Kode_PO} diperbarui menjadi 'Selesai'.");
    //         } else {
    //             Log::warning("Tidak ditemukan PR untuk Kode_PO {$request->Kode_PO}.");
    //         }

    //         // Kirim Email Konfirmasi
    //         Mail::to('rafaelbani03@gmail.com')->send(new ReceivedGoodsNotification($namaKaryawan, $kodePO, $namaBarang));
            
    //         // Kirim WhatsApp Notification
    //         $namaBarangList = implode(", ", array_column($namaBarang, 'Nama_Barang'));
    //         $message = "\uD83D\uDCE2 *Notifikasi Penerimaan Barang* \uD83D\uDCE2\n\n"
    //             . "\uD83D\uDD11 *Kode PO:* $kodePO\n"
    //             . "\uD83D\uDCDA *Nama Barang:* $namaBarangList\n"
    //             . "\uD83D\uDCC5 *Tanggal Diterima:* $request->Tanggal_Barang_Diterima\n\n"
    //             . "Terima kasih telah melakukan pembelian. Barang Anda telah diterima oleh admin.";
            
    //         $whatsappService = new WhatsAppService();
    //         $whatsappService->sendMessage(env('ADMIN_WHATSAPP_NUMBER'), $message);

    //         return redirect()->route('Admin.TerimaBarang')->with('success', 'Goods have been successfully received, and budgets updated.');
    //     } catch (\Exception $e) {
    //         // Logging kesalahan
    //         Log::error("Terjadi kesalahan: {$e->getMessage()}", [
    //             'Kode_PO' => $request->Kode_PO,
    //             'Tanggal_Barang_Diterima' => $request->Tanggal_Barang_Diterima ?? null,
    //             'Departement' => $request->Departement,
    //         ]);

    //         DB::rollBack();
    //         return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
    //     }
    // }



    // Mengarahkan dan menampilkan Asset Management Page
    public function DataAssetPage()
    {   
        // Panggil fungsi untuk memindahkan data ke tabel Maintenance jika jadwal sudah terpenuhi
        Kelola_Asset::moveAssetsToMaintenance();

        // Tampilkan Semua Data Asset
        $dataasset = Kelola_Asset::paginate(10);

        return view('Admin.AssetPage', compact('dataasset'));
    }


    public function detailAsset($kodeAsset)
    {
        // Cari data aset berdasarkan kode dan relasi lainnya
        $asset = Kelola_Asset::with(['purchaseOrder', 'vendor', 'barang', 'karyawan', 'maintenanceHistory'])
            ->where('Kode_Asset', $kodeAsset)
            ->first();

        if ($asset) {
            if (!empty($asset->Bukti_Invoice)) {
                $asset->Bukti_Invoice = json_decode($asset->Bukti_Invoice, true);
            }

            return view('Admin.DetailAsset', compact('asset'));
        } else {
            return redirect()->route('Admin.DetailAsset')->with('error', 'Asset not found');
        }
    }

    public function MaintanancePage(){     
             
      
        $maintenances = Maintenance::paginate(10);

        return view('Admin.Maintenance', compact('maintenances'));
    }

    // public function FormMaintenance($kodeMaintenance)
    // {
    //     $maintenance = Maintenance::with('maintenanceHistory')->findOrFail($kodeMaintenance);
    
    //     $asset = $maintenance->maintenanceHistory->where('Kode_Asset', $maintenance->Kode_Asset)->first();
    
    //     $statusAsset = $asset ? $asset->Status_Asset : $maintenance->Status_Asset;
    
    //     // Cek jika Status_Maintenance = Requires Evidence
    //     if ($maintenance->Status_Maintenance === 'Requires Evidence') {
    //         $statusAsset = 'Dihancurkan';
    //     }
    
    //     return view('Admin.FormMaintenance', compact('maintenance', 'statusAsset', 'asset'));
    // }


    public function FormMaintenance($kodeMaintenance)
    {
        $maintenance = Maintenance::with('maintenanceHistory')->findOrFail($kodeMaintenance);

        $asset = $maintenance->where('Kode_Asset', $maintenance->Kode_Asset)->first();

        // Jika Status_Maintenance = 'Requires Evidence', atur 'Dihancurkan', jika tidak gunakan Status_Asset dari $asset
        $statusAsset = ($maintenance->Status_Maintenance === 'Requires Evidence') 
            ? 'Dihancurkan' 
            : ($asset ? $asset->Status_Asset : $maintenance->Status_Asset);

        return view('Admin.FormMaintenance', compact('maintenance', 'statusAsset', 'asset'));
    }

    
    


    // public function SimpanFormMaintenance(Request $request)
    // {
    //     Log::info('Memulai proses SimpanFormMaintenance.');
    
    //     $request->validate([
    //         'Kode_Maintenance' => 'required|string',
    //         'Kode_Asset' => 'required|string',
    //         'Tanggal_Maintenance' => 'required|date',
    //         'Maintenance_By' => 'required|string',
    //         'Status_Asset' => 'required|string',
    //         'Catatan' => 'nullable|string',
    //         'Bukti_Maintenance' => 'nullable|array',
    //         'Bukti_Maintenance.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,docx,mp4,mov,avi,mkv|max:10240',
    //         'Durasi_Maintenance' => 'nullable|integer',
    //     ]);
    
    //     Log::info('Validasi berhasil.');
    
    //     try {
    //         // Generate kode history maintenance
    //         $tahun = Carbon::now()->year;
    //         $kodemaintenancehistory = HistoryMaintenance::generateKodeMaintenanceHistory($tahun);
    //         Log::info('Kode maintenance history berhasil dibuat: ' . $kodemaintenancehistory);
    
    //         // Simpan data ke tabel history maintenance
    //         $maintenanceHistory = new HistoryMaintenance();
    //         $maintenanceHistory->Kode_Maintenance_History = $kodemaintenancehistory;
    //         $maintenanceHistory->Kode_Asset = $request->Kode_Asset;
    //         $maintenanceHistory->Tanggal_Maintenance = $request->Tanggal_Maintenance;
    //         $maintenanceHistory->Maintenance_By = $request->Maintenance_By;
    //         $maintenanceHistory->Status_Asset = $request->Status_Asset;
    //         $maintenanceHistory->Catatan = $request->Catatan;
    
    //         Log::info('Data history maintenance siap disimpan.');
    
    //         // Simpan bukti maintenance jika ada
    //         $bukti_maintenance = null;
    
    //         if ($request->hasFile('Bukti_Maintenance')) {
    //             Log::info('Bukti Maintenance ditemukan, memulai penyimpanan file.');
    
    //             $kodeAsset = $request->Kode_Asset;
    //             $tahunBulan = Carbon::now()->format('Y-m');
    //             $filePaths = [];
    //             $directory = public_path("Bukti_Maintenance/$kodeAsset/$tahunBulan");
    
    //             if (!file_exists($directory)) {
    //                 mkdir($directory, 0755, true);
    //                 Log::info('Direktori baru dibuat: ' . $directory);
    //             }
    
    //             $fileCounter = 1;
    
    //             foreach ($request->file('Bukti_Maintenance') as $file) {
    //                 $fileName = "Bukti_{$fileCounter}." . $file->getClientOriginalExtension();
    //                 $fileCounter++;
    //                 $file->move($directory, $fileName);
    //                 $filePaths[] = url("Bukti_Maintenance/$kodeAsset/$tahunBulan/" . $fileName);
    //             }
    
    //             $bukti_maintenance = implode(',', $filePaths);
    //             Log::info('Bukti Maintenance berhasil disimpan.');
    //         }
    
    //         // Simpan bukti ke dalam history maintenance
    //         $maintenanceHistory->Bukti_Maintenance = $bukti_maintenance;
    //         $maintenanceHistory->Durasi_Maintenance = $request->Durasi_Maintenance;
    //         $maintenanceHistory->save();
    //         Log::info('Data history maintenance berhasil disimpan.');
    
    //         // Ambil data asset untuk update status
    //         $asset = Kelola_Asset::where('Kode_Asset', $request->Kode_Asset)->first();
    
    //         if ($asset) {
    //             Log::info('Data asset ditemukan, memulai proses update status.');
    
    //             switch ($request->Status_Asset) {
    //                 case 'Rusak':
    //                     $asset->Status_Asset = 'Rusak';
    //                     break;
    //                 case 'Hilang':
    //                     $asset->Status_Asset = 'Hilang';
    //                     break;
    //                 case 'Berfungsi Baik':
    //                     $asset->Status_Asset = 'Aktif';
    //                     break;
    //                 case 'Dihancurkan':
    //                     $asset->Status_Asset = 'Menunggu Approval';
    //                     $asset->save();
    //                     Log::info('Status asset diubah menjadi Menunggu Approval.');
    
    //                     return redirect()->route('Admin.Maintenance', [
    //                         'Kode_Asset' => $request->Kode_Asset,
    //                         'Kode_Maintenance' => $request->Kode_Maintenance
    //                     ])->with('success', 'Menunggu persetujuan manager untuk status Dihancurkan.');
    //             }
    
    //             $asset->save();
    //             Log::info('Status asset berhasil diperbarui: ' . $asset->Status_Asset);
    
    //             // Tambah 20 menit ke Tanggal_Jadwal_Maintenance
    //             if (!empty($asset->Tanggal_Jadwal_Maintenance)) {
    //                 $newDate = Carbon::parse($asset->Tanggal_Jadwal_Maintenance)->addMinutes(20);
                
    //                 DB::table('asset')
    //                     ->where('Kode_Asset', $asset->Kode_Asset)
    //                     ->update(['Tanggal_Jadwal_Maintenance' => $newDate]);
                
    //                 Log::info('Update langsung ke database: ' . $newDate);
    //             }
    //         } else {
    //             Log::warning('Data asset tidak ditemukan untuk Kode_Asset: ' . $request->Kode_Asset);
    //         }
    
    //         // Hapus data dari tabel maintenance setelah disimpan
    //         $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
    //         if ($maintenance) {
    //             Log::info('Data Maintenance ditemukan untuk Kode_Maintenance: ' . $request->Kode_Maintenance);
    //             $maintenance->delete();
    //             Log::info('Data Maintenance dengan Kode_Maintenance: ' . $request->Kode_Maintenance . ' berhasil dihapus.');
    //         } else {
    //             Log::warning('Data Maintenance tidak ditemukan untuk Kode_Maintenance: ' . $request->Kode_Maintenance);
    //             return redirect()->route('Admin.Maintenance')
    //                              ->with('error', 'Data Maintenance tidak ditemukan. Tidak dapat menghapus.');
    //         }
    
    //         Log::info('Proses SimpanFormMaintenance selesai dengan sukses.');
    
    //         return redirect()->route('Admin.Maintenance', ['kodeMaintenance' => $request->Kode_Maintenance])
    //                         ->with('success', 'Maintenance history created and maintenance data deleted successfully.');
    
    //     } catch (\Exception $e) {
    //         Log::error('Terjadi kesalahan dalam SimpanFormMaintenance: ' . $e->getMessage());
    //         return redirect()->route('Admin.Maintenance')
    //                          ->with('error', 'Terjadi kesalahan saat menyimpan data maintenance.');
    //     }
    // }

    // public function SimpanFormMaintenance(Request $request)
    // {
    //     Log::info('Memulai proses SimpanFormMaintenance.');

    //     $request->validate([
    //         'Kode_Maintenance' => 'required|string',
    //         'Kode_Asset' => 'required|string',
    //         'Tanggal_Maintenance' => 'required|date',
    //         'Maintenance_By' => 'required|string',
    //         'Status_Asset' => 'required|string',
    //         'Catatan' => 'nullable|string',
    //         'Bukti_Maintenance' => 'nullable|array',
    //         'Bukti_Maintenance.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,docx,mp4,mov,avi,mkv|max:10240',
    //         'Durasi_Maintenance' => 'nullable|integer',
    //     ]);

    //     Log::info('Validasi berhasil.');

    //     try {
    //         $tahun = Carbon::now()->year;
    //         $kodemaintenancehistory = HistoryMaintenance::generateKodeMaintenanceHistory($tahun);
    //         Log::info('Kode maintenance history berhasil dibuat: ' . $kodemaintenancehistory);

    //         $maintenanceHistory = new HistoryMaintenance();
    //         $maintenanceHistory->Kode_Maintenance_History = $kodemaintenancehistory;
    //         $maintenanceHistory->Kode_Asset = $request->Kode_Asset;
    //         $maintenanceHistory->Tanggal_Maintenance = $request->Tanggal_Maintenance;
    //         $maintenanceHistory->Maintenance_By = $request->Maintenance_By;
    //         $maintenanceHistory->Status_Asset = $request->Status_Asset;
    //         $maintenanceHistory->Catatan = $request->Catatan;

    //         $bukti_maintenance = null;

    //         if ($request->hasFile('Bukti_Maintenance')) {
    //             Log::info('Bukti Maintenance ditemukan, memulai penyimpanan file.');

    //             $kodeAsset = $request->Kode_Asset;
    //             $tahunBulan = Carbon::now()->format('Y-m');
    //             $filePaths = [];
    //             $directory = public_path("Bukti_Maintenance/$kodeAsset/$tahunBulan");

    //             if (!file_exists($directory)) {
    //                 mkdir($directory, 0755, true);
    //                 Log::info('Direktori baru dibuat: ' . $directory);
    //             }

    //             $fileCounter = 1;

    //             foreach ($request->file('Bukti_Maintenance') as $file) {
    //                 $fileName = "Bukti_{$fileCounter}." . $file->getClientOriginalExtension();
    //                 $fileCounter++;
    //                 $file->move($directory, $fileName);
    //                 $filePaths[] = url("Bukti_Maintenance/$kodeAsset/$tahunBulan/" . $fileName);
    //             }

    //             $bukti_maintenance = implode(',', $filePaths);
    //             Log::info('Bukti Maintenance berhasil disimpan.');
    //         }

    //         $maintenanceHistory->Bukti_Maintenance = $bukti_maintenance;
    //         $maintenanceHistory->Durasi_Maintenance = $request->Durasi_Maintenance;
    //         $maintenanceHistory->save();
    //         Log::info('Data history maintenance berhasil disimpan.');

    //         $asset = Kelola_Asset::where('Kode_Asset', $request->Kode_Asset)->first();

    //         if ($asset) {
    //             Log::info('Data asset ditemukan, memulai proses update status.');

    //             switch ($request->Status_Asset) {
    //                 case 'Rusak':
    //                     $asset->Status_Asset = 'Rusak';
    //                     break;
    //                 case 'Hilang':
    //                     $asset->Status_Asset = 'Hilang';
    //                     $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
    //                     if ($maintenance) {
    //                         $maintenance->Status_Maintenance = 'Pending Approval';
    //                         $maintenance->save();
    //                         Log::info('Status maintenance diubah menjadi Pending Approval untuk status Hilang.');
    //                     }
    //                     break;
    //                 case 'Berfungsi Baik':
    //                     $asset->Status_Asset = 'Aktif';
    //                     break;
    //                 case 'Dihancurkan':
    //                     $asset->Status_Asset = 'Menunggu Approval';
    //                     $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
    //                     if ($maintenance) {
    //                         $maintenance->Status_Maintenance = 'Pending Approval';
    //                         $maintenance->save();
    //                         Log::info('Status maintenance diubah menjadi Pending Approval untuk status Dihancurkan.');
    //                     }
    //                     $asset->save();

    //                     return redirect()->route('Admin.Maintenance', [
    //                         'Kode_Asset' => $request->Kode_Asset,
    //                         'Kode_Maintenance' => $request->Kode_Maintenance
    //                     ])->with('success', 'Menunggu persetujuan manager untuk status Dihancurkan.');
    //             }

    //             $asset->save();
    //             Log::info('Status asset berhasil diperbarui: ' . $asset->Status_Asset);

    //             if (!empty($asset->Tanggal_Jadwal_Maintenance)) {
    //                 $newDate = Carbon::parse($asset->Tanggal_Jadwal_Maintenance)->addMinutes(20);

    //                 DB::table('asset')
    //                     ->where('Kode_Asset', $asset->Kode_Asset)
    //                     ->update(['Tanggal_Jadwal_Maintenance' => $newDate]);

    //                 Log::info('Update langsung ke database: ' . $newDate);
    //             }
    //         } else {
    //             Log::warning('Data asset tidak ditemukan untuk Kode_Asset: ' . $request->Kode_Asset);
    //         }

    //         if (!in_array($request->Status_Asset, ['Hilang', 'Dihancurkan'])) {
    //             $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
    //             if ($maintenance) {
    //                 $maintenance->delete();
    //                 Log::info('Data Maintenance dengan Kode_Maintenance: ' . $request->Kode_Maintenance . ' berhasil dihapus.');
    //             }
    //         }

    //         Log::info('Proses SimpanFormMaintenance selesai dengan sukses.');

    //         return redirect()->route('Admin.Maintenance', ['kodeMaintenance' => $request->Kode_Maintenance])
    //             ->with('success', 'Maintenance history created successfully.');

    //     } catch (\Exception $e) {
    //         Log::error('Terjadi kesalahan dalam SimpanFormMaintenance: ' . $e->getMessage());
    //         return redirect()->route('Admin.Maintenance')
    //             ->with('error', 'Terjadi kesalahan saat menyimpan data maintenance.');
    //     }
    // }

    // SUDAH BISA FORM MAINTENANCE
    // public function SimpanFormMaintenance(Request $request)
    // {
    //     Log::info('Memulai proses SimpanFormMaintenance.');

    //     $request->validate([
    //         'Kode_Maintenance' => 'required|string',
    //         'Kode_Asset' => 'required|string',
    //         'Tanggal_Maintenance' => 'required|date',
    //         'Maintenance_By' => 'required|string',
    //         'Status_Asset' => 'required|string',
    //         'Catatan' => 'nullable|string',
    //         'Bukti_Maintenance' => 'nullable|array',
    //         'Bukti_Maintenance.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,docx,mp4,mov,avi,mkv|max:10240',
    //         'Durasi_Maintenance' => 'nullable|integer',
    //         'Status_Approval' => [
    //             function ($attribute, $value, $fail) use ($request) {
    //                 if (in_array($request->Status_Asset, ['Berfungsi Baik', 'Rusak']) && !empty($value)) {
    //                     $fail('Status Approval tidak boleh diisi jika Status Asset adalah Berfungsi Baik atau Rusak.');
    //                 }
    //             }
    //         ]
    //     ]);

    //     Log::info('Validasi berhasil.');

    //     try {
    //         $tahun = Carbon::now()->year;
    //         $kodemaintenancehistory = HistoryMaintenance::generateKodeMaintenanceHistory($tahun);
    //         Log::info('Kode maintenance history berhasil dibuat: ' . $kodemaintenancehistory);

    //         $maintenanceHistory = new HistoryMaintenance();
    //         $maintenanceHistory->Kode_Maintenance_History = $kodemaintenancehistory;
    //         $maintenanceHistory->Kode_Asset = $request->Kode_Asset;
    //         $maintenanceHistory->Tanggal_Maintenance = $request->Tanggal_Maintenance;
    //         $maintenanceHistory->Maintenance_By = $request->Maintenance_By;
    //         $maintenanceHistory->Status_Asset = $request->Status_Asset;
    //         $maintenanceHistory->Catatan = $request->Catatan;

    //         // Mengatur Status Approval hanya jika Status Asset adalah Hilang atau Dihancurkan
    //         if (in_array($request->Status_Asset, [ 'Dihancurkan'])) {
    //             $maintenanceHistory->Status_Approval = "Menunggu Approval";
    //         }

    //         $bukti_maintenance = null;

    //         if ($request->hasFile('Bukti_Maintenance')) {
    //             Log::info('Bukti Maintenance ditemukan, memulai penyimpanan file.');

    //             $kodeAsset = $request->Kode_Asset;
    //             $tahunBulan = Carbon::now()->format('Y-m');
    //             $filePaths = [];
    //             $directory = public_path("Bukti_Maintenance/$kodeAsset/$tahunBulan");

    //             if (!file_exists($directory)) {
    //                 mkdir($directory, 0755, true);
    //                 Log::info('Direktori baru dibuat: ' . $directory);
    //             }

    //             $fileCounter = 1;

    //             foreach ($request->file('Bukti_Maintenance') as $file) {
    //                 $fileName = "Bukti_{$fileCounter}." . $file->getClientOriginalExtension();
    //                 $fileCounter++;
    //                 $file->move($directory, $fileName);
    //                 $filePaths[] = url("Bukti_Maintenance/$kodeAsset/$tahunBulan/" . $fileName);
    //             }

    //             $bukti_maintenance = implode(',', $filePaths);
    //             Log::info('Bukti Maintenance berhasil disimpan.');
    //         }

    //         $maintenanceHistory->Bukti_Maintenance = $bukti_maintenance;
    //         $maintenanceHistory->Durasi_Maintenance = $request->Durasi_Maintenance;
    //         $maintenanceHistory->save();
    //         Log::info('Data history maintenance berhasil disimpan.');

    //         $asset = Kelola_Asset::where('Kode_Asset', $request->Kode_Asset)->first();

    //         if ($asset) {
    //             Log::info('Data asset ditemukan, memulai proses update status.');

    //             switch ($request->Status_Asset) {
    //                 case 'Rusak':
    //                     $asset->Status_Asset = 'Rusak';
    //                     break;
    //                 case 'Hilang':
    //                     $asset->Status_Asset = 'Hilang';
    //                     // $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
    //                     // if ($maintenance) {
    //                     //     $maintenance->Status_Maintenance = 'Pending Approval';
    //                     //     $maintenance->save();
    //                     //     Log::info('Status maintenance diubah menjadi Pending Approval untuk status Hilang.');
    //                     // }
    //                     break;
    //                 case 'Berfungsi Baik':
    //                     $asset->Status_Asset = 'Aktif';
    //                     break;
    //                 case 'Dihancurkan':
    //                     $asset->Status_Asset = 'Menunggu Approval';
    //                     $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
    //                     if ($maintenance) {
    //                         $maintenance->Status_Maintenance = 'Pending Approval';
    //                         $maintenance->save();
    //                         Log::info('Status maintenance diubah menjadi Pending Approval untuk status Dihancurkan.');
    //                     }
    //                     $asset->save();

    //                     return redirect()->route('Admin.Maintenance', [
    //                         'Kode_Asset' => $request->Kode_Asset,
    //                         'Kode_Maintenance' => $request->Kode_Maintenance
    //                     ])->with('success', 'Menunggu persetujuan manager untuk status Dihancurkan.');
    //             }

    //             $asset->save();
    //             Log::info('Status asset berhasil diperbarui: ' . $asset->Status_Asset);

    //             if (!empty($asset->Tanggal_Jadwal_Maintenance)) {
    //                 $newDate = Carbon::parse($asset->Tanggal_Jadwal_Maintenance)->addMinutes(20);

    //                 DB::table('asset')
    //                     ->where('Kode_Asset', $asset->Kode_Asset)
    //                     ->update(['Tanggal_Jadwal_Maintenance' => $newDate]);

    //                 Log::info('Update langsung ke database: ' . $newDate);
    //             }
    //         } else {
    //             Log::warning('Data asset tidak ditemukan untuk Kode_Asset: ' . $request->Kode_Asset);
    //         }

    //         if (!in_array($request->Status_Asset, [ 'Dihancurkan'])) {
    //             $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
    //             if ($maintenance) {
    //                 $maintenance->delete();
    //                 Log::info('Data Maintenance dengan Kode_Maintenance: ' . $request->Kode_Maintenance . ' berhasil dihapus.');
    //             }
    //         }

    //         Log::info('Proses SimpanFormMaintenance selesai dengan sukses.');

    //         return redirect()->route('Admin.Maintenance', ['kodeMaintenance' => $request->Kode_Maintenance])
    //             ->with('success', 'Maintenance history created successfully.');

    //     } catch (\Exception $e) {
    //         Log::error('Terjadi kesalahan dalam SimpanFormMaintenance: ' . $e->getMessage());
    //         return redirect()->route('Admin.Maintenance')
    //             ->with('error', 'Terjadi kesalahan saat menyimpan data maintenance.');
    //     }
    // }

    public function SimpanFormMaintenance(Request $request)
{
    Log::info('Memulai proses SimpanFormMaintenance.');

    $request->validate([
        'Kode_Maintenance' => 'required|string',
        'Kode_Asset' => 'required|string',
        'Tanggal_Maintenance' => 'required|date',
        'Maintenance_By' => 'required|string',
        'Status_Asset' => 'required|string',
        'Catatan' => 'nullable|string',
        'Bukti_Maintenance' => 'nullable|array',
        'Bukti_Maintenance.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,docx,mp4,mov,avi,mkv|max:10240',
        'Durasi_Maintenance' => 'nullable|integer',
        'Status_Approval' => [
            // function ($attribute, $value, $fail) use ($request) {
            //     if (in_array($request->Status_Asset, ['Berfungsi Baik', 'Rusak']) && !empty($value)) {
            //         $fail('Status Approval tidak boleh diisi jika Status Asset adalah Berfungsi Baik atau Rusak.');
            //     }
            // }
        ]
    ]);

    Log::info('Validasi berhasil.');

    try {
        $tahun = Carbon::now()->year;
        $kodemaintenancehistory = HistoryMaintenance::generateKodeMaintenanceHistory($tahun);
        Log::info('Kode maintenance history berhasil dibuat: ' . $kodemaintenancehistory);

        $maintenanceHistory = new HistoryMaintenance();
        $maintenanceHistory->Kode_Maintenance_History = $kodemaintenancehistory;
        $maintenanceHistory->Kode_Asset = $request->Kode_Asset;
        $maintenanceHistory->Tanggal_Maintenance = $request->Tanggal_Maintenance;
        $maintenanceHistory->Maintenance_By = $request->Maintenance_By;
        $maintenanceHistory->Status_Asset = $request->Status_Asset;
        $maintenanceHistory->Catatan = $request->Catatan;

        // Mengatur Status Approval hanya jika Status Asset adalah Hilang atau Dihancurkan
        if ($request->Status_Asset == 'Dihancurkan') {
            $maintenanceHistory->Status_Approval = "Menunggu Approval";
        }

        // Upload file Bukti Maintenance
        $bukti_maintenance = null;
        if ($request->hasFile('Bukti_Maintenance')) {
            Log::info('Bukti Maintenance ditemukan, memulai penyimpanan file.');
            $kodeAsset = $request->Kode_Asset;
            $tahunBulan = Carbon::now()->format('Y-m');
            $filePaths = [];
            $directory = public_path("Bukti_Maintenance/$kodeAsset/$tahunBulan");

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
                Log::info('Direktori baru dibuat: ' . $directory);
            }

            $fileCounter = 1;
            foreach ($request->file('Bukti_Maintenance') as $file) {
                $fileName = "Bukti_{$fileCounter}." . $file->getClientOriginalExtension();
                $fileCounter++;
                $file->move($directory, $fileName);
                $filePaths[] = url("Bukti_Maintenance/$kodeAsset/$tahunBulan/" . $fileName);
            }

            $bukti_maintenance = implode(',', $filePaths);
            Log::info('Bukti Maintenance berhasil disimpan.');
        }

        $maintenanceHistory->Bukti_Maintenance = $bukti_maintenance;
        $maintenanceHistory->Durasi_Maintenance = $request->Durasi_Maintenance;
        $maintenanceHistory->save();
        Log::info('Data history maintenance berhasil disimpan.');

        // Update status asset based on the selected status
        $asset = Kelola_Asset::where('Kode_Asset', $request->Kode_Asset)->first();
        if ($asset) {
            Log::info('Data asset ditemukan, memulai proses update status.');

            switch ($request->Status_Asset) {
                case 'Rusak':
                    $asset->Status_Asset = 'Rusak';
                    break;
                case 'Hilang':
                    $asset->Status_Asset = 'Hilang';
                    break;
                case 'Berfungsi Baik':
                    $asset->Status_Asset = 'Aktif';
                    break;
                case 'Dihancurkan':
                    $asset->Status_Asset = 'Menunggu Approval';
                    break;
            }

            $asset->save();
            Log::info('Status asset berhasil diperbarui: ' . $asset->Status_Asset);
        }

        if (!empty($asset->Tanggal_Jadwal_Maintenance)) {
                            $newDate = Carbon::parse($asset->Tanggal_Jadwal_Maintenance)->addMinutes(20);
        
                            DB::table('asset')
                                ->where('Kode_Asset', $asset->Kode_Asset)
                                ->update(['Tanggal_Jadwal_Maintenance' => $newDate]);
        
                            Log::info('Update langsung ke database: ' . $newDate);
                        }

         // ✅ Jika Status_Maintenance = 'Requires Evidence' dan update lagi ➔ ubah ke 'Selesai' + hapus
         $maintenance = Maintenance::where('Kode_Maintenance', $request->Kode_Maintenance)->first();
         if ($maintenance) {
             if ($maintenance->Status_Maintenance === 'Requires Evidence') {
                 $maintenance->Status_Maintenance = 'Selesai';
                 $maintenance->maintenanceHistory->Status_Approval = 'Disetujui';
                 $asset->Status_Asset = 'DiHancurkan';
                 $maintenance->save();
                 Log::info('Status Maintenance diperbarui menjadi Selesai karena update evidence.');
                 $maintenance->delete();
                 Log::info('Data Maintenance berhasil dihapus setelah evidence diperbarui.');
             } elseif ($request->Status_Asset != 'Dihancurkan') {
                 $maintenance->delete();
                 Log::info('Data Maintenance dihapus karena Status Asset bukan Dihancurkan.');
             }
         }
 
         Log::info('Proses SimpanFormMaintenance selesai dengan sukses.');

        // Redirect to the Maintenance page with a success message
        return redirect()->route('Admin.Maintenance', ['kodeMaintenance' => $request->Kode_Maintenance])
            ->with('success', 'Maintenance history created successfully.');

    } catch (\Exception $e) {
        Log::error('Terjadi kesalahan dalam SimpanFormMaintenance: ' . $e->getMessage());
        return redirect()->route('Admin.Maintenance')
            ->with('error', 'Terjadi kesalahan saat menyimpan data maintenance.');
    }
}


    
        public function KirimPenawaran(Request $request)
        {
            try {
                Log::info('Request data:', $request->all());
    
                // Sanitize input by removing formatting for float values (e.g., "1.750.000" becomes 1750000)
                $request->merge([
                    'Shipping_Cost' => (float) str_replace(['.', ','], ['', ''], $request->Shipping_Cost),
                    'Grand_Total' => (float) str_replace(['.', ','], ['', ''], $request->Grand_Total),
                ]);
    
                // Handle Harga_Barang and Total_Harga (iterating over arrays for proper formatting)
                $formattedHargaBarang = [];
                $formattedTotalHarga = [];
    
                foreach ($request->Harga_Barang as $key => $value) {
                    $formattedHargaBarang[$key] = (float) str_replace(['.', ','], ['', ''], $value);
                }
    
                foreach ($request->Total_Harga as $key => $value) {
                    $formattedTotalHarga[$key] = (float) str_replace(['.', ','], ['', ''], $value);
                }
    
                // Merge sanitized data into the request
                $request->merge([
                    'Harga_Barang' => $formattedHargaBarang,
                    'Total_Harga' => $formattedTotalHarga,
                ]);
    
                // Validate the request data
                $validated = $request->validate([
                    'Discount' => 'nullable|numeric',
                    'Shipping_Cost' => 'nullable|numeric',
                    'Kode_RFQ' => 'required|string',
                    'Harga_Barang' => 'required|array',
                    'Total_Harga' => 'required|array',
                ]);
    
                // Check if the RFQ exists or not
                $penawaran = RFQ::where('Kode_RFQ', $validated['Kode_RFQ'])->first();
    
                // If RFQ doesn't exist, create a new one
                if (!$penawaran) {
                    $penawaran = new RFQ();
                }
    
                // Update or create the Penawaran (Offer) based on the request
                $penawaran->Kode_RFQ = $validated['Kode_RFQ'];
                $penawaran->Discount = $validated['Discount'];
                $penawaran->Shipping_Cost = $validated['Shipping_Cost'];
                $penawaran->save();
    
                Log::info('Penawaran saved successfully', [
                    'Kode_RFQ' => $penawaran->Kode_RFQ,
                    'Discount' => $penawaran->Discount,
                    'Shipping_Cost' => $penawaran->Shipping_Cost
                ]);
                
                $details = [];

                // Handle RFQ details (Harga_Barang and Total_Harga)
                foreach ($validated['Harga_Barang'] as $kode_barang => $harga_barang) {
                    // Check if detail exists for the given Kode_RFQ and Kode_Barang
                    $detail = RFQDetails::where('Kode_RFQ', $validated['Kode_RFQ'])
                                        ->where('Kode_Barang', $kode_barang)
                                        ->first();
    
                    // If detail doesn't exist, create a new one
                    if (!$detail) {
                        $detail = new RFQDetails();
                    }
    
                    // Update or create the RFQ detail
                    $detail->Kode_RFQ = $validated['Kode_RFQ'];
                    $detail->Kode_Barang = $kode_barang;
                    $detail->Harga_Barang = $harga_barang;
                    $detail->Total_Harga = $validated['Total_Harga'][$kode_barang];
                    $detail->save();
                    
                    $details[] = $detail;
                    Log::info('RFQ detail saved', [
                        'Kode_RFQ' => $detail->Kode_RFQ,
                        'Kode_Barang' => $detail->Kode_Barang,
                        'Harga_Barang' => $detail->Harga_Barang,
                        'Total_Harga' => $detail->Total_Harga
                    ]);
                }

                try {
                    // Kirimkan email ke vendor
                    $vendorEmail = 'rafaelbani03@gmail.com'; // Ubah sesuai email vendor
                    Mail::to($vendorEmail)->send(new RFQSubmittedNotification($penawaran, $details));
                
                    Log::info("Email berhasil dikirim ke vendor: $vendorEmail");
                } catch (\Exception $e) {
                    // Log error jika email gagal dikirim
                    Log::error("Gagal mengirim email ke vendor: $vendorEmail", [
                        'error' => $e->getMessage(),
                        'stack' => $e->getTraceAsString(),
                    ]);
                }

                return redirect()->route('Admin.DetailRFQ', ['id' => $penawaran->Kode_RFQ])
                         ->with('success', 'Penawaran Anda berhasil dikirim!');
    
            } catch (\Exception $e) {
                // Log the error message
                Log::error('Failed to save Penawaran', [
                    'error' => $e->getMessage(),
                    'stack' => $e->getTraceAsString(),
                    'request_data' => $request->all()
                ]);
    
                return redirect()->route('Admin.DetailRFQ', ['kodeRFQ' => $request->Kode_RFQ])
                ->with('error', 'Terjadi kesalahan saat mengirim Penawaran. Silakan coba lagi.');
    
            }
        }
    
    public function showComplainForm ($kodePo){

            // Periksa apakah Kode_PO ada dalam database
            $purchaseOrder = DB::table('purchase_order')
            ->where('Kode_PO', $kodePo)
            ->first();

            if (!$purchaseOrder) {
                // Redirect jika Kode_PO tidak ditemukan
                return redirect()->route('Admin.TerimaBarang')  
                ->withErrors(['error' => 'Purchase Order tidak ditemukan.']);
            }

                // Kirim data Purchase Order ke view form complain
                return view('Admin.FormComplaint', [
                    'purchaseOrder' => $purchaseOrder,
                    'Kode_PO' => $kodePo, 
                ]); 
    }

    // Simpan Complain Form

    public function submitComplain(Request $request)
    {
        try {
            // Validasi input, termasuk bukti foto
            $request->validate([
                'Kode_PO' => 'required|exists:purchase_order,Kode_PO',
                'Tipe_Keluhan' => 'required|in:Barang Kurang,Barang Lebih,Barang Rusak,Barang Tidak Sesuai,Lainnya',
                'Keluhan' => 'required|string|max:1000',
                'Bukti' => 'nullable|array',
                'Bukti.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf,docx,mp4,mov,avi,mkv|max:10240',
            ]);
        
            // Buat Kode_Complaint_Log unik
            $kodeComplaintLog = Complaint::generateKodeComplaint();

            // Menyimpan data keluhan
            $data = [
                'Kode_PO' => $request->Kode_PO,
                'Tipe_Keluhan' => $request->Tipe_Keluhan,
                'Keluhan' => $request->Keluhan,
                'Kode_Complaint_Log' => $kodeComplaintLog,
            ];
        
            // Menyimpan foto bukti keluhan jika ada
            if ($request->hasFile('Bukti')) {
                $kodePo = $request->Kode_PO;
                $path = public_path('Complain/' . $kodePo . '/');
        
                // Pastikan folder ada, jika tidak buat folder baru
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }

                $buktiPaths = [];
        
                // Loop melalui setiap file yang diupload
                foreach ($request->file('Bukti') as $file) {
                    $fileExtension = $file->getClientOriginalExtension();
                    $fileName = 'Complain-' . Carbon::now()->format('m-Y') . '-' . uniqid() . '.' . $fileExtension;
                    $filePath = $file->move($path, $fileName);
                    $buktiPaths[] = 'Complain/' . $kodePo . '/' . $fileName;
                }
        
                // Simpan array path bukti ke dalam data
                $data['Bukti'] = json_encode($buktiPaths);
            }

            // Simpan data keluhan ke database
            Complaint::create($data);

            // Update status PO menjadi "Terdapat Keluhan" di purchase_order
            $purchaseOrder = PurchaseOrder::where('Kode_PR', $request->Kode_PR)->first();
            if ($purchaseOrder) {
                $purchaseOrder->update(['Status_PR' => 'Terdapat Keluhan']);
            }

            $purchaseOrder = PurchaseOrder::where('Kode_PO', $request->Kode_PO)->first();
            if ($purchaseOrder) {
                $purchaseOrder->update(['Status_PO' => 'Terdapat Keluhan']);
            }

            // Log the success of the complaint submission
            Log::info('Complaint submitted successfully for PO: ' . $request->Kode_PO);

            // Redirect or return response
            return redirect()->route('Admin.TerimaBarang')->with('success', 'Complaint has been submitted successfully!');
        } catch (\Exception $e) {
            // Log the error if something goes wrong
            Log::error('Error submitting complaint for PO: ' . $request->Kode_PO . ' | Error: ' . $e->getMessage());

            // Return back with error message
            return back()->with('error', 'Failed to submit complaint. Please try again later.');
        }
    }

    public function DetailComplaint($Kode_Complaint)
    {
         // Ambil semua data complaint dengan pagination
         $complaint = DB::table('complaint_log')->where('Kode_Complaint_Log', $Kode_Complaint)->first();

         // Decode the JSON encoded 'Bukti' field
        $buktiPaths = json_decode($complaint->Bukti, true);
        // Kirim data ke view
        return view('Admin.DetailComplaint', compact('complaint','buktiPaths'));
    }




    // DATA BARANG DAN KATEGORI
    public function DataBarangKategori()
    {
        // Ambil data kategori dan master barang
        $categories = Kategori::paginate(5); // Membatasi jumlah data per halaman
        $masterBarang = MasterBarang::paginate(5); // Batasi 5 data per halaman
        $kategoridropdown = Kategori::all();

        // Kirim data ke view
        return view('Admin.DataBarang', compact('categories', 'masterBarang','kategoridropdown'));
    }


    public function SaveKategori(Request $request)
    {
        $request->validate([
            'Nama_Kategori' => 'required|max:100',
        ]);

        try {
            // Generate kode kategori secara otomatis
            $kodeKategori = Kategori::generateKodeKategori();

            // Simpan kategori ke database
            $kategori = Kategori::create([
                'Kode_Kategori' => $kodeKategori,
                'Nama_Kategori' => $request->Nama_Kategori,
            ]);

            // Tambahkan log informasi
            Log::info('Kategori berhasil disimpan.', [
                'Kode_Kategori' => $kodeKategori,
                'Nama_Kategori' => $request->Nama_Kategori,
                'Waktu' => now()
            ]);

            return redirect()->back()->with('success', 'Kategori berhasil ditambahkan.');
        } catch (\Exception $e) {
            // Tambahkan log error jika terjadi kesalahan
            Log::error('Gagal menyimpan kategori.', [
                'Error' => $e->getMessage(),
                'Data Input' => $request->all(),
                'Waktu' => now()
            ]);

            return redirect()->back()->with('error', 'Gagal menambahkan kategori. Silakan coba lagi.');
        }
    }

    public function SaveBarang(Request $request)
    {
        // Log permintaan input
        Log::info('Menerima permintaan untuk menambahkan barang.', [
            'Nama_Barang' => $request->Nama_Barang,
            'Kode_Kategori' => $request->Kode_Kategori,
            'Jumlah_Stok_Barang' => $request->Jumlah_Stok_Barang,
            'Jumlah_Barang_Masuk' => $request->Jumlah_Barang_Masuk,
            'Jumlah_Barang_Keluar' => $request->Jumlah_Barang_Keluar,
        ]);

        // Validasi input
        $request->validate([
            'Kode_Kategori' => 'required',
            'Nama_Barang' => 'required|max:100',
            'Satuan' => 'required|max:50',
            'Jumlah_Stok_Barang' => 'required|numeric',
            'Jumlah_Barang_Masuk' => 'required|numeric',
            'Jumlah_Barang_Keluar' => 'required|numeric',
        ]);

        // Generate kode barang otomatis
        $kodeBarang = MasterBarang::generateKodeBarang();
        Log::info('Generated Kode Barang: ' . $kodeBarang);

        try {
            // Simpan data barang ke database
            MasterBarang::create([
                'Kode_Barang' => $kodeBarang,
                'Kode_Kategori' => $request->Kode_Kategori,
                'Nama_Barang' => $request->Nama_Barang,
                'Satuan' => $request->Satuan,
                'Jumlah_Stok_Barang' => $request->Jumlah_Stok_Barang,
                'Jumlah_Barang_Masuk' => $request->Jumlah_Barang_Masuk,
                'Jumlah_Barang_Keluar' => $request->Jumlah_Barang_Keluar,
                'Jumlah_Barang_Akhir' => $request->Jumlah_Stok_Barang + $request->Jumlah_Barang_Masuk - $request->Jumlah_Barang_Keluar,
            ]);

            Log::info('Barang berhasil ditambahkan dengan Kode Barang: ' . $kodeBarang);

            return redirect()->back()->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan barang. Kesalahan: ' . $e->getMessage(), [
                'request' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menambahkan barang.');
        }
    }



    // // HALAMAN RFQ VENDOR
    // public function RFQVendor($Kode_PR)
    // {
    //     // Ambil data dari tabel rfq_vendor berdasarkan Kode_PR
    //     $rfqVendors = RFQVendor::where('Kode_PR', $Kode_PR)
    //         ->with(['vendor', 'rfqVendorDetails']) // Eager load vendor dan rfq_vendor_details
    //         ->get();

    //     // Ambil detail RFQ Vendor untuk setiap RFQ Vendor
    //     $rfqVendorDetails = RFQVendorDetails::whereIn('Kode_RFQ_Vendor', $rfqVendors->pluck('Kode_RFQ_Vendor'))
    //         ->with(['masterBarang.kategori']) // Jika ada relasi ke master_barang dan kategori
    //         ->get();

    //     // Kirim data ke view
    //     return view('Admin.RFQVendor', compact('rfqVendors', 'rfqVendorDetails'));
    // }

    // Public function RFQVendor($Kode_RFQ)
    // {
    //     try {
    //         // Validasi apakah Kode_RFQ ada di database
    //         $rfq = RFQ::where('Kode_RFQ', $Kode_RFQ)->first();
    //         if (!$rfq) {
    //             return redirect()->back()->with('error', 'Kode RFQ tidak ditemukan.');
    //         }

    //         // Ambil data dari tabel rfq_vendor berdasarkan Kode_RFQ
    //         $rfqVendors = RFQVendor::where('Kode_RFQ', $Kode_RFQ)
    //             ->with([
    //                 'vendor', 
    //                 'rfqVendorDetails.masterBarang.kategori' // Pastikan relasi sudah terdefinisi di model
    //             ])
    //             ->get();

    //         // Pastikan data RFQ Vendor ditemukan
    //         if ($rfqVendors->isEmpty()) {
    //             return redirect()->back()->with('error', 'RFQ Vendor tidak ditemukan untuk Kode RFQ ini.');
    //         }

    //         // Kirim data ke view
    //         return view('Admin.RFQVendor', [
    //             'rfqVendors' => $rfqVendors,
    //             'rfq' => $rfq
    //         ]);

    //     } catch (\Exception $e) {
    //         // Tangani error tak terduga
    //         Log::error("Error fetching RFQ Vendors: " . $e->getMessage());
    //         return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses permintaan Anda.');
    //     }
    // }

    public function RFQVendor($Kode_RFQ)
    {
        try {
            // Validasi apakah Kode_RFQ ada di database
            $rfq = RFQ::where('Kode_RFQ', $Kode_RFQ)->first();
            if (!$rfq) {
                return redirect()->back()->with('error', 'Kode RFQ tidak ditemukan.');
            }

            // Ambil data dari tabel rfq_vendor berdasarkan Kode_RFQ
            $rfqVendors = RFQVendor::where('Kode_RFQ', $Kode_RFQ)
                ->with([
                    'vendor', 
                    'rfqVendorDetails.masterBarang.kategori' 
                ])
                ->get();

            // Ambil data RFQ Negotiations terkait
            $rfqNegotiations = RFQNegotiation::where('Kode_RFQ', $Kode_RFQ)
            ->with('vendor')
            ->paginate(10); 

            // Pastikan data RFQ Vendor ditemukan
            // if ($rfqVendors->isEmpty()) {
            //     return redirect()->back()->with('error', 'RFQ Vendor tidak ditemukan untuk Kode RFQ ini.');
            // }

            // Kirim data ke view
            return view('Admin.RFQVendor', [
                'rfqVendors' => $rfqVendors,
                'rfqNegotiations' => $rfqNegotiations,  // Kirim data RFQ Negotiation ke view
                'rfq' => $rfq
            ]);
        } catch (\Exception $e) {
            // Tangani error tak terduga
            Log::error("Error fetching RFQ Vendors: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses permintaan Anda.');
        }
    }

    public function showRFQVendorDetails($Kode_RFQ_Vendor)
    {
        // Ambil data RFQ Vendor berdasarkan kode
        $rfqVendor = RFQVendor::with('rfqVendorDetails')->where('Kode_RFQ_Vendor', $Kode_RFQ_Vendor)->first();

        // Pastikan data ditemukan
        if (!$rfqVendor) {
            return redirect()->route('Admin.RFQVendorList')->with('error', 'RFQ Vendor not found.');
        }

         // Ambil data RFQ Negotiations untuk vendor terkait
        $rfqNegotiations = RFQNegotiation::where('Kode_RFQ_Vendor', $Kode_RFQ_Vendor)->get();
        // Ambil data Karyawan berdasarkan Kode Karyawan dari PR

        $purchaseRequest = PurchaseRequest::where('Kode_PR', $rfqVendor->Kode_PR ?? null)->first();
        $karyawan = $purchaseRequest ? User::where('Kode_Karyawan', $purchaseRequest->Kode_Karyawan)->first() : null;

        // Ambil Budget berdasarkan Budget_ID di tabel users
        $budgetAmount = 0;
        if ($karyawan && $karyawan->Budget_ID) {
            $budget = Budget::where('Kode_Budget_Departement', $karyawan->Budget_ID)->first();
            $budgetAmount = $budget ? $budget->Budget_Amount : 0;
        }

        // Return ke view detail RFQ Vendor
        return view('Admin.RFQVendorDetails', compact('rfqVendor','rfqNegotiations','budgetAmount'));
    }





    // public function submitNegotiations(Request $request)
    // {
    //     // Log incoming data
    //     Log::debug('Incoming Request Data:', $request->all());

    //     // Log awal untuk memulai proses
    //     Log::info('Proses submitNegotiations dimulai.', [
    //         'Kode_RFQ' => $request->Kode_RFQ,
    //         'Kode_Vendor' => $request->Kode_Vendor,
    //         'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
    //         'Kode_PR' => $request->Kode_PR,
    //         'Harga_Tawar_Admin' => $request->input('Harga_Tawar_Admin'),
    //     ]);

    //     // Memulai proses penyimpanan negosiasi
    //     foreach ($request->input('Harga_Tawar_Admin') as $detailId => $hargaTawarAdmin) {
    //         // Mencari RFQVendorDetail berdasarkan ID
    //         $rfqVendorDetail = RFQVendorDetails::find($detailId);

    //         if ($rfqVendorDetail) {
    //             // Log untuk detail yang ditemukan
    //             Log::info('RFQ Vendor Detail ditemukan.', [
    //                 'detailId' => $detailId,
    //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
    //                 'Harga_Barang_Vendor' => $rfqVendorDetail->Harga_Barang,
    //             ]);

    //             // Menyimpan data negosiasi
    //             $negotiation = RFQNegotiation::create([
    //                 'Kode_RFQ_Negotiation' => RFQNegotiation::generateKodeRFQNegotiation(),
    //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
    //                 'Kode_Vendor' => $request->Kode_Vendor,
    //                 'Kode_RFQ' => $request->Kode_RFQ,
    //                 'Kode_PR' => $request->Kode_PR,
    //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
    //                 'Shipping_Cost' => $request->Shipping_Cost,
    //                 'Discount' => $request->Discount,
    //                 'Harga_Tawar_Vendor' => $rfqVendorDetail->Harga_Barang, // Harga barang vendor
    //                 'Role' => 'Admin',
    //                 'Status' => 'Negotiation Ongoing',
    //             ]);

    //             // Log setelah berhasil menyimpan data negosiasi
    //             Log::info('Data negosiasi berhasil disimpan.', [
    //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
    //                 'Kode_Vendor' => $request->Kode_Vendor,
    //                 'Kode_RFQ' => $request->Kode_RFQ,
    //                 'Kode_PR' => $request->Kode_PR,
    //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
    //                 'Shipping_Cost' => $request->Shipping_Cost,
    //                 'Discount' => $request->Discount,
    //             ]);
    //         } else {
    //             // Log jika detail tidak ditemukan
    //             Log::error('RFQ Vendor Detail dengan ID tidak ditemukan.', ['detailId' => $detailId]);
    //         }
    //     }

    //     // Log selesai dan redirect sukses
    //     Log::info('Proses submitNegotiations selesai.');

    //     return redirect()->route('Admin.RFQVendors', ['Kode_RFQ' => $request->Kode_RFQ])
    //         ->with('success', 'Negosiasi berhasil diajukan!');
    // }

    private function cleanCurrencyInput($input)
    {
        if (!$input) {
            return 0;
        }
        // Menghapus semua karakter kecuali angka dan titik desimal
        $cleaned = preg_replace('/[^0-9.]/', '', $input);
        return (float) str_replace(',', '', $cleaned);
    }

        // public function submitNegotiations(Request $request)
        // {
        //     // Log incoming data
        //     Log::debug('Incoming Request Data:', $request->all());
        //     Log::info('Kode_RFQ_Vendor_details data:', $request->input('Kode_RFQ_Vendor_details'));

        //     // Log awal untuk memulai proses
        //     Log::info('Proses submitNegotiations dimulai.', [
        //         'Kode_RFQ' => $request->Kode_RFQ,
        //         'Kode_Vendor' => $request->Kode_Vendor,
        //         'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //         'Kode_PR' => $request->Kode_PR,
        //         'Kode_RFQ_Vendor_details' => $request->Kode_RFQ_Vendor_details,
        //         'Harga_Tawar_Admin' => $request->input('Harga_Tawar_Admin'),
        //     ]);

        //     Log::info('Kode_RFQ_Vendor_details data:', $request->input('Kode_RFQ_Vendor_details'));


        //     // Membersihkan format mata uang dari seluruh input terkait
        //     $request->merge([
        //         'Shipping_Cost' => $this->cleanCurrencyInput($request->input('Shipping_Cost')),
        //         'Discount' => $this->cleanCurrencyInput($request->input('Discount')),
        //         'Harga_Tawar_Admin' => array_map([$this, 'cleanCurrencyInput'], $request->input('Harga_Tawar_Admin')),
        //     ]);

        //     // Memulai proses penyimpanan negosiasi
        //     foreach ($request->input('Harga_Tawar_Admin') as $detailId => $hargaTawarAdmin) {
        //         // Mencari RFQVendorDetail berdasarkan ID
        //         $rfqVendorDetail = RFQVendorDetails::find($detailId);

        //         if ($rfqVendorDetail) {
        //             // Log untuk detail yang ditemukan
        //             Log::info('RFQ Vendor Detail ditemukan.', [
        //                 'detailId' => $detailId,
        //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
        //                 'Harga_Barang_Vendor' => $rfqVendorDetail->Harga_Barang,
        //             ]);

        //             // Mendapatkan Kode_RFQ_Vendor_details untuk detail tersebut
        //             $kodeRFQVendorDetail = $request->input('Kode_RFQ_Vendor_details.' . $detailId);


        //             // Menyimpan data negosiasi
        //             $negotiation = RFQNegotiation::create([
        //                 'Kode_RFQ_Negotiation' => RFQNegotiation::generateKodeRFQNegotiation(),
        //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //                 'Kode_Vendor' => $request->Kode_Vendor,
        //                 'Kode_RFQ' => $request->Kode_RFQ,
        //                 'Kode_PR' => $request->Kode_PR,
        //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
        //                 'Shipping_Cost' => $request->input('Shipping_Cost'),
        //                 'Discount' => $request->input('Discount'),
        //                 'Harga_Tawar_Vendor' => $rfqVendorDetail->Harga_Barang, 
        //                 'Role' => 'Admin',
        //                 'Status' => 'Negotiation Ongoing',
        //                 'Kode_RFQ_Vendor_details' => $kodeRFQVendorDetail, 
        //             ]);

        //             // Log setelah berhasil menyimpan data negosiasi
        //             Log::info('Data negosiasi berhasil disimpan.', [
        //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //                 'Kode_Vendor' => $request->Kode_Vendor,
        //                 'Kode_RFQ' => $request->Kode_RFQ,
        //                 'Kode_PR' => $request->Kode_PR,
        //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
        //                 'Shipping_Cost' => $request->input('Shipping_Cost'),
        //                 'Discount' => $request->input('Discount'),
        //             ]);
        //         } else {
        //             // Log jika detail tidak ditemukan
        //             Log::error('RFQ Vendor Detail dengan ID tidak ditemukan.', ['detailId' => $detailId]);
        //         }
        //     }

        //         // Update status RFQ Vendor menjadi "Negotiation"
        //         $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->first();

        //         if ($rfqVendor) {
        //             $rfqVendor->update([
        //                 'Status_RFQ_Vendor' => 'Negotiating',
        //             ]);

        //             // Log setelah update status RFQ Vendor
        //             Log::info('Status RFQ Vendor berhasil diperbarui menjadi Negotiation.', [
        //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //                 'Status_RFQ_Vendor' => 'Negotiation',
        //             ]);
        //         } else {
        //             // Log jika RFQ Vendor tidak ditemukan
        //             Log::error('RFQ Vendor dengan kode tidak ditemukan.', [
        //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //             ]);
        //         }
                
        //     // Log selesai dan redirect sukses
        //     Log::info('Proses submitNegotiations selesai.');

        //     return redirect()->route('Admin.RFQVendorDetails', ['Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor])
        //     ->with('success', 'Negosiasi berhasil diajukan!');
        
        // }

        // public function submitNegotiations(Request $request)
        // {
        //     // Log incoming data
        //     Log::debug('Incoming Request Data:', $request->all());
        
        //     // Pastikan semua data yang diperlukan ada
        //     if (!$request->filled(['Kode_RFQ', 'Kode_Vendor', 'Kode_RFQ_Vendor', 'Kode_PR', 'Kode_RFQ_Vendor_details', 'Harga_Tawar_Admin'])) {
        //         Log::error('Data yang diperlukan tidak lengkap.', $request->all());
        //         return redirect()->back()->with('error', 'Data yang diperlukan tidak lengkap.');
        //     }
        
        //     Log::info('Proses submitNegotiations dimulai.', [
        //         'Kode_RFQ' => $request->Kode_RFQ,
        //         'Kode_Vendor' => $request->Kode_Vendor,
        //         'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //         'Kode_PR' => $request->Kode_PR,
        //         'Kode_RFQ_Vendor_details' => $request->Kode_RFQ_Vendor_details,
        //         'Harga_Tawar_Admin' => $request->input('Harga_Tawar_Admin'),
        //     ]);
        
        //     // Membersihkan format mata uang dari seluruh input terkait
        //     $request->merge([
        //         'Shipping_Cost' => $this->cleanCurrencyInput($request->input('Shipping_Cost')),
        //         'Discount' => $this->cleanCurrencyInput($request->input('Discount')),
        //         'Harga_Tawar_Admin' => array_map([$this, 'cleanCurrencyInput'], (array) $request->input('Harga_Tawar_Admin')),
        //     ]);
        
        //     // Proses penyimpanan negosiasi
        //     foreach ($request->input('Harga_Tawar_Admin') as $detailId => $hargaTawarAdmin) {
        //         // Mencari RFQVendorDetail berdasarkan ID
        //         $rfqVendorDetail = RFQVendorDetails::find($detailId);
        
        //         if ($rfqVendorDetail) {
        //             Log::info('RFQ Vendor Detail ditemukan.', [
        //                 'detailId' => $detailId,
        //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
        //                 'Harga_Barang_Vendor' => $rfqVendorDetail->Harga_Barang,
        //             ]);
        
        //             // Mendapatkan Kode_RFQ_Vendor_details untuk detail tersebut
        //             $kodeRFQVendorDetail = $request->input("Kode_RFQ_Vendor_details.$detailId");
        
        //             // Simpan data negosiasi
        //             RFQNegotiation::create([
        //                 'Kode_RFQ_Negotiation' => RFQNegotiation::generateKodeRFQNegotiation(),
        //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //                 'Kode_Vendor' => $request->Kode_Vendor,
        //                 'Kode_RFQ' => $request->Kode_RFQ,
        //                 'Kode_PR' => $request->Kode_PR,
        //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
        //                 'Shipping_Cost' => $request->input('Shipping_Cost'),
        //                 'Discount' => $request->input('Discount'),
        //                 'Harga_Tawar_Vendor' => $rfqVendorDetail->Harga_Barang, // Harga barang vendor
        //                 'Role' => 'Admin',
        //                 'Status' => 'Negotiation Ongoing',
        //                 'Kode_RFQ_Vendor_details' => $kodeRFQVendorDetail,
        //             ]);
        
        //             Log::info('Data negosiasi berhasil disimpan.', [
        //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //                 'Kode_Vendor' => $request->Kode_Vendor,
        //                 'Kode_RFQ' => $request->Kode_RFQ,
        //                 'Kode_PR' => $request->Kode_PR,
        //                 'Harga_Tawar_Admin' => $hargaTawarAdmin,
        //                 'Shipping_Cost' => $request->input('Shipping_Cost'),
        //                 'Discount' => $request->input('Discount'),
        //             ]);
        //         } else {
        //             Log::error('RFQ Vendor Detail tidak ditemukan.', ['detailId' => $detailId]);
        //         }
        //     }
        
        //     // Update status RFQ Vendor menjadi "Negotiating"
        //     $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->first();
        
        //     if ($rfqVendor) {
        //         $rfqVendor->update(['Status_RFQ_Vendor' => 'Negotiating']);
        
        //         Log::info('Status RFQ Vendor diperbarui menjadi Negotiating.', [
        //             'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
        //         ]);
        //     } else {
        //         Log::error('RFQ Vendor tidak ditemukan.', ['Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor]);
        //     }
        
          
        //     // Log selesai dan redirect sukses
        //     Log::info('Proses submitNegotiations selesai.');
        
        //     return redirect()->route('Admin.RFQVendorDetails', ['Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor])
        //         ->with('success', 'Negosiasi berhasil diajukan!');
        // }



    // Method untuk menangani submit negosiasi RFQ
    public function submitNegotiations(Request $request)
    {
        // Log incoming data
        Log::debug('Incoming Request Data:', $request->all());
    
        // Pastikan semua data yang diperlukan ada
        if (!$request->filled(['Kode_RFQ', 'Kode_Vendor', 'Kode_RFQ_Vendor', 'Kode_PR', 'Kode_RFQ_Vendor_details', 'Harga_Tawar_Admin'])) {
            Log::error('Data yang diperlukan tidak lengkap.', $request->all());
            return redirect()->back()->with('error', 'Data yang diperlukan tidak lengkap.');
        }
    
        Log::info('Proses submitNegotiations dimulai.', [
            'Kode_RFQ' => $request->Kode_RFQ,
            'Kode_Vendor' => $request->Kode_Vendor,
            'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
            'Kode_PR' => $request->Kode_PR,
            'Kode_RFQ_Vendor_details' => $request->Kode_RFQ_Vendor_details,
            'Harga_Tawar_Admin' => $request->input('Harga_Tawar_Admin'),
        ]);
    
        // Membersihkan format mata uang dari seluruh input terkait
        $request->merge([
            'Shipping_Cost' => $this->cleanCurrencyInput($request->input('Shipping_Cost')),
            'Discount' => $this->cleanCurrencyInput($request->input('Discount')),
            'Harga_Tawar_Admin' => array_map([$this, 'cleanCurrencyInput'], (array) $request->input('Harga_Tawar_Admin')),
        ]);
    
        // Proses penyimpanan negosiasi
        foreach ($request->input('Harga_Tawar_Admin') as $detailId => $hargaTawarAdmin) {
            // Mencari RFQVendorDetail berdasarkan ID
            $rfqVendorDetail = RFQVendorDetails::find($detailId);
    
            if ($rfqVendorDetail) {
                Log::info('RFQ Vendor Detail ditemukan.', [
                    'detailId' => $detailId,
                    'Harga_Tawar_Admin' => $hargaTawarAdmin,
                    'Harga_Barang_Vendor' => $rfqVendorDetail->Harga_Barang,
                ]);
    
                // Mendapatkan Kode_RFQ_Vendor_details untuk detail tersebut
                $kodeRFQVendorDetail = $request->input("Kode_RFQ_Vendor_details.$detailId");
    
                // Simpan data negosiasi
                RFQNegotiation::create([
                    'Kode_RFQ_Negotiation' => RFQNegotiation::generateKodeRFQNegotiation(),
                    'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
                    'Kode_Vendor' => $request->Kode_Vendor,
                    'Kode_RFQ' => $request->Kode_RFQ,
                    'Kode_PR' => $request->Kode_PR,
                    'Harga_Tawar_Admin' => $hargaTawarAdmin,
                    'Shipping_Cost' => $request->input('Shipping_Cost'),
                    'Discount' => $request->input('Discount'),
                    'Harga_Tawar_Vendor' => $rfqVendorDetail->Harga_Barang, 
                    'Role' => 'Admin',
                    'Status' => 'Negotiation Ongoing',
                    'Kode_RFQ_Vendor_details' => $kodeRFQVendorDetail,
                ]);
    
                Log::info('Data negosiasi berhasil disimpan.', [
                    'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
                    'Kode_Vendor' => $request->Kode_Vendor,
                    'Kode_RFQ' => $request->Kode_RFQ,
                    'Kode_PR' => $request->Kode_PR,
                    'Harga_Tawar_Admin' => $hargaTawarAdmin,
                    'Shipping_Cost' => $request->input('Shipping_Cost'),
                    'Discount' => $request->input('Discount'),
                ]);

                // Update Harga_Barang di RFQVendorDetails dengan Harga_Tawar_Admin
                $rfqVendorDetail->update([
                    'Harga_Barang' => $hargaTawarAdmin,
                ]);
            } else {
                Log::error('RFQ Vendor Detail tidak ditemukan.', ['detailId' => $detailId]);
            }
        }
    
        // Update status RFQ Vendor menjadi "Negotiating"
        $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->first();
    
        if ($rfqVendor) {
            $rfqVendor->update([
                'Status_RFQ_Vendor' => 'Negotiating',
                'Shipping_Cost' => $request->Shipping_Cost,
                'Discount_Percentage' => $request->Discount,
            ]);            

            Log::info('Status RFQ Vendor diperbarui menjadi Negotiating.', [
                'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
                'Shipping_Cost' => $request->Shipping_Cost,
                'Discount_Percentage' => $request->Discount,
            ]);
        } else {
            Log::error('RFQ Vendor tidak ditemukan.', ['Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor]);
        }
    
        // Ambil data negosiasi terbaru berdasarkan Kode_RFQ_Vendor
        $penawaran = RFQNegotiation::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->get();
    
        // Ambil detail RFQ Vendor berdasarkan Kode_RFQ_Vendor
        $details = RFQVendorDetails::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->get();
    
        // Jika data negosiasi dan detail ditemukan, kirimkan email
        if ($penawaran->isNotEmpty() && $details->isNotEmpty()) {
            $vendorEmail = 'rafaelbani03@gmail.com'; 
            Mail::to($vendorEmail)->send(new AdminSendRFQNotification($penawaran, $details));
    
            Log::info("Email berhasil dikirim ke vendor: $vendorEmail");
        } else {
            Log::warning("Email tidak dikirim karena data tidak ditemukan.", [
                'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
                'Penawaran Ditemukan' => $penawaran->isNotEmpty(),
                'Details Ditemukan' => $details->isNotEmpty(),
            ]);
        }
    
        // Log selesai dan redirect sukses
        Log::info('Proses submitNegotiations selesai.');
    
        return redirect()->route('Admin.RFQVendorDetails', ['Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor])
            ->with('success', 'Negosiasi berhasil diajukan!');
    }
                


    // ACC RFQ VENDOR
    public function acceptRfqVendor(Request $request)
    {
        $validated = $request->validate([
            'Kode_RFQ_Vendor' => 'required|string',
        ]);

        $kodeRfqVendor = $request->input('Kode_RFQ_Vendor');

        // Cari data RFQ Vendor berdasarkan kode
        $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $kodeRfqVendor)->first();

        if (!$rfqVendor) {
            return redirect()->back()->with('error', 'RFQ Vendor not found.');
        }

        try {
            // Perbarui status RFQ Vendor yang diterima
            $rfqVendor->Status_RFQ_Vendor = 'Accepted';
            $rfqVendor->save();

            // Proses negosiasi untuk vendor yang diterima
            foreach ($rfqVendor->rfqVendorDetails as $detail) {
                $negotiation = new RfqNegotiation();
                $negotiation->Kode_RFQ_Negotiation = RfqNegotiation::generateKodeRFQNegotiation();
                $negotiation->Kode_RFQ = $rfqVendor->Kode_RFQ;
                $negotiation->Kode_Vendor = $rfqVendor->Kode_Vendor;
                $negotiation->Kode_PR = $rfqVendor->Kode_PR;
                $negotiation->Kode_RFQ_Vendor = $rfqVendor->Kode_RFQ_Vendor;
                $negotiation->Kode_RFQ_Vendor_details = $detail->Kode_RFQ_Vendor_details;
                $negotiation->Harga_Tawar_Admin = $detail->Harga_Barang;
                $negotiation->Harga_Tawar_Vendor = $detail->Harga_Barang;
                $negotiation->Shipping_Cost = $rfqVendor->Shipping_Cost;
                $negotiation->Discount = $rfqVendor->Discount_Percentage;
                $negotiation->Role = 'Admin';
                $negotiation->Status = 'Finalized';
                $negotiation->save();
            }

            // Kirim email ke vendor
            $vendorEmail = 'rafaelbani03@gmail.com'; 
            Mail::to($vendorEmail)->send(new RfqAcceptedNotification($rfqVendor, $rfqVendor->rfqVendorDetails));

            // Rejection untuk vendor lain yang mengajukan penawaran untuk RFQ yang sama
            $otherVendors = RfqVendor::where('Kode_RFQ', $rfqVendor->Kode_RFQ)
                ->where('Kode_RFQ_Vendor', '!=', $rfqVendor->Kode_RFQ_Vendor)
                ->get();

            foreach ($otherVendors as $vendor) {
                // Update status vendor lain menjadi 'Rejected'
                $vendor->Status_RFQ_Vendor = 'Rejected';
                $vendor->save();

                // Tambahkan data ke dalam tabel RFQ Negotiation
                foreach ($vendor->rfqVendorDetails as $detail) {
                    $negotiation = new RfqNegotiation();
                    $negotiation->Kode_RFQ_Negotiation = RfqNegotiation::generateKodeRFQNegotiation();
                    $negotiation->Kode_RFQ = $vendor->Kode_RFQ;
                    $negotiation->Kode_Vendor = $vendor->Kode_Vendor;
                    $negotiation->Kode_PR = $vendor->Kode_PR;
                    $negotiation->Kode_RFQ_Vendor = $vendor->Kode_RFQ_Vendor;
                    $negotiation->Kode_RFQ_Vendor_details = $detail->Kode_RFQ_Vendor_details;
                    $negotiation->Harga_Tawar_Admin = $detail->Harga_Barang;
                    $negotiation->Harga_Tawar_Vendor = $detail->Harga_Barang;
                    $negotiation->Shipping_Cost = $vendor->Shipping_Cost;
                    $negotiation->Discount = $vendor->Discount_Percentage;
                    $negotiation->Role = 'Admin';
                    $negotiation->Status = 'Canceled';
                    $negotiation->save();
                }
            }

            // Redirect ke form PO dengan SweetAlert
            return redirect()->route('Admin.CreatePO', [
                'Kode_RFQ' => $rfqVendor->Kode_RFQ,
                'Kode_Vendor' => $rfqVendor->Kode_Vendor
            ])->with('success', 'RFQ Vendor has been accepted. Proceed to create a PO.');

        } catch (\Exception $e) {
            Log::error('Error while accepting RFQ Vendor.', [
                'Kode_RFQ_Vendor' => $kodeRfqVendor,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Failed to accept RFQ Vendor. Please try again.');
        }
    }


    // public function acceptRfqVendor(Request $request)
    // {
    //     $validated = $request->validate([
    //         'Kode_RFQ_Vendor' => 'required|string',
    //     ]);

    //     $kodeRfqVendor = $request->input('Kode_RFQ_Vendor');

    //     // Cari data RFQ Vendor berdasarkan kode
    //     $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $kodeRfqVendor)->first();

    //     if (!$rfqVendor) {
    //         return redirect()->back()->with('error', 'RFQ Vendor not found.');
    //     }

    //     try {
    //         // Perbarui status RFQ Vendor yang diterima
    //         $rfqVendor->Status_RFQ_Vendor = 'Accepted';
    //         $rfqVendor->save();

    //         // Proses negosiasi untuk vendor yang diterima
    //         foreach ($rfqVendor->rfqVendorDetails as $detail) {
    //             $negotiation = new RfqNegotiation();
    //             $negotiation->Kode_RFQ_Negotiation = RfqNegotiation::generateKodeRFQNegotiation();
    //             $negotiation->Kode_RFQ = $rfqVendor->Kode_RFQ;
    //             $negotiation->Kode_Vendor = $rfqVendor->Kode_Vendor;
    //             $negotiation->Kode_PR = $rfqVendor->Kode_PR;
    //             $negotiation->Kode_RFQ_Vendor = $rfqVendor->Kode_RFQ_Vendor;
    //             $negotiation->Kode_RFQ_Vendor_details = $detail->Kode_RFQ_Vendor_details;
    //             $negotiation->Harga_Tawar_Admin = $detail->Harga_Barang;
    //             $negotiation->Harga_Tawar_Vendor = $detail->Harga_Barang;
    //             $negotiation->Shipping_Cost = $rfqVendor->Shipping_Cost;
    //             $negotiation->Discount = $rfqVendor->Discount_Percentage;
    //             $negotiation->Role = 'Admin';
    //             $negotiation->Status = 'Finalized';
    //             $negotiation->save();
    //         }

    //         // Rejection untuk vendor lain yang mengajukan penawaran untuk RFQ yang sama
    //         $otherVendors = RfqVendor::where('Kode_RFQ', $rfqVendor->Kode_RFQ)
    //             ->where('Kode_RFQ_Vendor', '!=', $rfqVendor->Kode_RFQ_Vendor)
    //             ->get();

    //         foreach ($otherVendors as $vendor) {
    //             // Update status vendor lain menjadi 'Rejected'
    //             $vendor->Status_RFQ_Vendor = 'Rejected';
    //             $vendor->save();

    //             // Tambahkan data ke dalam tabel RFQ Negotiation
    //             foreach ($vendor->rfqVendorDetails as $detail) {
    //                 $negotiation = new RfqNegotiation();
    //                 $negotiation->Kode_RFQ_Negotiation = RfqNegotiation::generateKodeRFQNegotiation();
    //                 $negotiation->Kode_RFQ = $vendor->Kode_RFQ;
    //                 $negotiation->Kode_Vendor = $vendor->Kode_Vendor;
    //                 $negotiation->Kode_PR = $vendor->Kode_PR;
    //                 $negotiation->Kode_RFQ_Vendor = $vendor->Kode_RFQ_Vendor;
    //                 $negotiation->Kode_RFQ_Vendor_details = $detail->Kode_RFQ_Vendor_details;
    //                 $negotiation->Harga_Tawar_Admin = $detail->Harga_Barang;
    //                 $negotiation->Harga_Tawar_Vendor = $detail->Harga_Barang;
    //                 $negotiation->Shipping_Cost = $vendor->Shipping_Cost;
    //                 $negotiation->Discount = $vendor->Discount_Percentage;
    //                 $negotiation->Role = 'Admin';
    //                 $negotiation->Status = 'Canceled';
    //                 $negotiation->save();
    //             }

    //             // Log untuk vendor yang ditolak
    //             Log::info('RFQ Vendor rejected.', [
    //                 'Kode_RFQ_Vendor' => $vendor->Kode_RFQ_Vendor,
    //                 'Status_RFQ_Vendor' => 'Rejected',
    //             ]);
    //         }

    //         // Log sukses
    //         Log::info('RFQ Vendor accepted successfully.', [
    //             'Kode_RFQ_Vendor' => $kodeRfqVendor,
    //             'Status_RFQ_Vendor' => 'Accepted',
    //         ]);

    //         // Setelah semua proses selesai, redirect ke form PO
    //         return redirect()->route('Admin.CreatePO', [
    //             'Kode_RFQ' => $rfqVendor->Kode_RFQ,
    //             'Kode_Vendor' => $rfqVendor->Kode_Vendor
    //         ])->with('success', 'RFQ Vendor has been accepted. Proceed to create a PO.');
    //     } catch (\Exception $e) {
    //         // Log jika terjadi error
    //         Log::error('Error while accepting RFQ Vendor.', [
    //             'Kode_RFQ_Vendor' => $kodeRfqVendor,
    //             'error' => $e->getMessage(),
    //         ]);

    //         return redirect()->back()->with('error', 'Failed to accept RFQ Vendor. Please try again.');
    //     }
    // }

    // public function acceptRfqVendor(Request $request)
    // {
    //     $validated = $request->validate([
    //         'Kode_RFQ_Vendor' => 'required|string',
    //     ]);

    //     $kodeRfqVendor = $request->input('Kode_RFQ_Vendor');

    //     // Cari data RFQ Vendor berdasarkan kode
    //     $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $kodeRfqVendor)->first();

    //     if (!$rfqVendor) {
    //         return redirect()->back()->with('error', 'RFQ Vendor not found.');
    //     }

    //     try {
    //         // Perbarui status RFQ Vendor yang diterima
    //         $rfqVendor->Status_RFQ_Vendor = 'Accepted';
    //         $rfqVendor->save();

    //         // Rejection untuk vendor lain yang mengajukan penawaran untuk RFQ yang sama
    //         $otherVendors = RfqVendor::where('Kode_RFQ', $rfqVendor->Kode_RFQ)
    //                                 ->where('Kode_RFQ_Vendor', '!=', $rfqVendor->Kode_RFQ_Vendor)
    //                                 ->get();

    //         foreach ($otherVendors as $vendor) {
    //             // Update status vendor lain menjadi 'Rejected'
    //             $vendor->Status_RFQ_Vendor = 'Rejected';
    //             $vendor->save();

    //             // Log untuk vendor yang ditolak
    //             Log::info('RFQ Vendor rejected.', [
    //                 'Kode_RFQ_Vendor' => $vendor->Kode_RFQ_Vendor,
    //                 'Status_RFQ_Vendor' => 'Rejected',
    //             ]);
    //         }

    //         // Proses untuk menyimpan negosiasi
    //         foreach ($rfqVendor->rfqVendorDetails as $detail) {
    //             $negotiation = new RfqNegotiation();
    //             $negotiation->Kode_RFQ_Negotiation = RfqNegotiation::generateKodeRFQNegotiation();
    //             $negotiation->Kode_RFQ = $rfqVendor->Kode_RFQ;
    //             $negotiation->Kode_Vendor = $rfqVendor->Kode_Vendor;
    //             $negotiation->Kode_PR = $rfqVendor->Kode_PR;
    //             $negotiation->Kode_RFQ_Vendor = $rfqVendor->Kode_RFQ_Vendor;
    //             $negotiation->Kode_RFQ_Vendor_details = $detail->Kode_RFQ_Vendor_details;
    //             $negotiation->Harga_Tawar_Admin = $detail->Harga_Barang;
    //             $negotiation->Harga_Tawar_Vendor = $detail->Harga_Barang;
    //             $negotiation->Shipping_Cost = $rfqVendor->Shipping_Cost;
    //             $negotiation->Discount = $rfqVendor->Discount_Percentage;
    //             $negotiation->Role = 'Admin';
    //             $negotiation->Status = 'Finalized';
    //             $negotiation->save();
    //         }

    //         // Log sukses
    //         Log::info('RFQ Vendor accepted successfully.', [
    //             'Kode_RFQ_Vendor' => $kodeRfqVendor,
    //             'Status_RFQ_Vendor' => 'Accepted',
    //         ]);

    //         return redirect()->back()->with('success', 'RFQ Vendor has been accepted and recorded in negotiation history. Other vendors have been rejected.');
    //     } catch (\Exception $e) {
    //         // Log jika terjadi error
    //         Log::error('Error while accepting RFQ Vendor.', [
    //             'Kode_RFQ_Vendor' => $kodeRfqVendor,
    //             'error' => $e->getMessage(),
    //         ]);

    //         return redirect()->back()->with('error', 'Failed to accept RFQ Vendor. Please try again.');
    //     }
    // }



    // public function acceptRfqVendor(Request $request)
    // {
    //     $validated = $request->validate([
    //         'Kode_RFQ_Vendor' => 'required|string',
    //     ]);

    //     $kodeRfqVendor = $request->input('Kode_RFQ_Vendor');

    //     // Cari data RFQ Vendor berdasarkan kode
    //     $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $kodeRfqVendor)->first();

    //     if (!$rfqVendor) {
    //         return redirect()->back()->with('error', 'RFQ Vendor not found.');
    //     }

    //     try {
    //         // Perbarui status RFQ Vendor menjadi Accepted
    //         $rfqVendor->Status_RFQ_Vendor = 'Accepted';
    //         $rfqVendor->save();

    //         foreach ($rfqVendor->rfqVendorDetails as $detail) {
    //             $negotiation = new RfqNegotiation();
    //             $negotiation->Kode_RFQ_Negotiation = RfqNegotiation::generateKodeRFQNegotiation();
    //             $negotiation->Kode_RFQ = $rfqVendor->Kode_RFQ;
    //             $negotiation->Kode_Vendor = $rfqVendor->Kode_Vendor;
    //             $negotiation->Kode_PR = $rfqVendor->Kode_PR;
    //             $negotiation->Kode_RFQ_Vendor = $rfqVendor->Kode_RFQ_Vendor;
    //             $negotiation->Kode_RFQ_Vendor_details = $detail->Kode_RFQ_Vendor_details;
    //             $negotiation->Harga_Tawar_Admin = $detail->Harga_Barang;
    //             $negotiation->Harga_Tawar_Vendor = $detail->Harga_Barang;
    //             $negotiation->Shipping_Cost = $rfqVendor->Shipping_Cost;
    //             $negotiation->Discount = $rfqVendor->Discount_Percentage;
    //             $negotiation->Role = 'Admin';
    //             $negotiation->Status = 'Finalized';
    //             $negotiation->save();
    //         }

    //         // Log sukses
    //         Log::info('RFQ Vendor accepted successfully.', [
    //             'Kode_RFQ_Vendor' => $kodeRfqVendor,
    //             'Status_RFQ_Vendor' => 'Accepted',
    //         ]);

    //         return redirect()->back()->with('success', 'RFQ Vendor has been accepted and recorded in negotiation history.');
    //     } catch (\Exception $e) {
    //         // Log jika terjadi error
    //         Log::error('Error while accepting RFQ Vendor.', [
    //             'Kode_RFQ_Vendor' => $kodeRfqVendor,
    //             'error' => $e->getMessage(),
    //         ]);

    //         return redirect()->back()->with('error', 'Failed to accept RFQ Vendor. Please try again.');
    //     }
    // }

    // [Profile]
    public function ProfilePage(){
        return view('Admin.AdminProfile');
    }

    public function updateProfile(Request $request)
    {
        try {
            // Ambil data user yang sedang login
            $user = Auth::user();
    
            // Validasi input
            $validatedData = $request->validate([
                'Alamat' => 'required|string|max:255',
                'Tanggal_Lahir' => 'required|date',
                'No_Telepon' => 'required|string|max:15',
            ]);
    
            // Update data menggunakan query builder
            DB::table('datakaryawan')
                ->where('Kode_Karyawan', $user->Kode_Karyawan)
                ->update([
                    'Alamat' => $validatedData['Alamat'],
                    'Tanggal_Lahir' => $validatedData['Tanggal_Lahir'],
                    'No_Telepon' => $validatedData['No_Telepon'],
                ]);
    
            // Redirect dengan session untuk sukses
            return redirect()->back()->with('success', 'Profile updated successfully.');
    
        } catch (\Exception $e) {
            // Jika terjadi error, redirect dengan pesan error
            return redirect()->back()->with('error', 'Failed to update profile. Please try again later.');
        }
    }

    public function resetPasswordAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'newPassword' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/', // Harus ada huruf besar
            ],
            'confirmPassword' => 'required|same:newPassword',
        ], [
            'newPassword.required' => 'Password baru wajib diisi.',
            'newPassword.min' => 'Password harus minimal 8 karakter.',
            'newPassword.regex' => 'Password harus mengandung minimal satu huruf besar.',
            'confirmPassword.required' => 'Konfirmasi password wajib diisi.',
            'confirmPassword.same' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Update password dengan memastikan instance User
        $user = User::find(Auth::id());
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        $user->password = bcrypt($request->newPassword);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui.',
        ]);
    }


}
