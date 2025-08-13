<?php

namespace App\Http\Controllers;

use App\Mail\StatusPengirimanMail;
use App\Mail\VendorOfferEmail;
use App\Models\Complaint;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\RFQ;
use App\Models\RFQDetails;
use App\Models\RFQNegotiation;
use App\Models\RFQVendor;
use App\Models\RFQVendorDetails;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use PDF;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class VendorController extends Controller
{
    public function DashboardVendorPage(){
        // Log::info('User accessed Karyawan dashboard: ' . Auth::user()->PIC_);

        return view('Vendor.DashboardVendor');
    }

    // Mengarahkan dan menampilkan halaman orders
    // public function OrdersVendorPage()
    // {
    //     // Ambil data vendor dari session
    //     $vendorSession = Session::get('vendor');
    
    //     if (!$vendorSession || !isset($vendorSession['Kode_Vendor'])) {
    //         // Redirect ke halaman login jika tidak ada sesi vendor
    //         return redirect()->route('Login.VendorPage')->with('error', 'Please login first.');
    //     }
    
    //     $kodeVendor = $vendorSession['Kode_Vendor']; // Ambil kode vendor dari session
    
    //     // Filter RFQ berdasarkan vendor yang login
    //     $rfqs = Rfq::with(['details', 'vendor'])
    //                 ->where('Kode_Vendor', $kodeVendor)
    //                 ->get();
    
    //     return view('Vendor.Orders', compact('rfqs'));
    // }

//     public function OrdersVendorPage()
// {
//     // Ambil data vendor dari session
//     $vendorSession = Session::get('vendor');

//     if (!$vendorSession || !isset($vendorSession['Kode_Vendor'])) {
//         // Redirect ke halaman login jika tidak ada sesi vendor
//         return redirect()->route('Login.VendorPage')->with('error', 'Please login first.');
//     }

//     $kodeVendor = $vendorSession['Kode_Vendor']; // Ambil kode vendor dari session

//     // Filter RFQ berdasarkan vendor yang login
//     $rfqs = Rfq::with(['details', 'vendor'])
//                 ->where('Kode_Vendor', $kodeVendor)
//                 ->get();

//       // Filter Purchase Order berdasarkan Kode_Vendor dan Status_PO
//       $purchaseOrders = PurchaseOrder::with(['details', 'purchaseRequest.rfqs', 'vendor'])
//       ->where('Kode_Vendor', $kodeVendor)
//       ->where('Status_PO', 'DiSetujui')
//       ->get();

//     return view('Vendor.Orders', compact('rfqs', 'purchaseOrders','vendorSession'));
// }


    // public function OrdersVendorPage()
    // {
    //     // Ambil data vendor dari session
    //     $vendorSession = Session::get('vendor');

    //     if (!$vendorSession || !isset($vendorSession['Kode_Vendor'])) {
    //         // Log untuk menunjukkan bahwa sesi vendor tidak ditemukan
    //         Log::warning('Vendor session not found or Kode_Vendor is missing.');

    //         // Redirect ke halaman login jika tidak ada sesi vendor
    //         return redirect()->route('Login.VendorPage')->with('error', 'Please login first.');
    //     }

    //     $kodeVendor = $vendorSession['Kode_Vendor']; // Ambil kode vendor dari session

    //     // Log untuk memastikan vendor session ditemukan
    //     Log::info('Vendor session found:', $vendorSession);

    //     // Filter RFQ berdasarkan vendor yang login
    //     $rfqs = Rfq::with(['details', 'vendor'])
    //                 ->where('Kode_Vendor', $kodeVendor)
    //                 ->get();

    //     // Log data RFQ yang ditemukan
    //     if ($rfqs->isEmpty()) {
    //         Log::info('No RFQs found for Kode_Vendor:', ['Kode_Vendor' => $kodeVendor]);
    //     } else {
    //         Log::info('RFQs found for Kode_Vendor:', $rfqs->toArray());
    //     }

    //     // Filter Purchase Order berdasarkan Kode_Vendor dan Status_PO
    //     $purchaseOrders = PurchaseOrder::with(['details', 'purchaseRequest.rfqs', 'vendor'])
    //         ->where('Kode_Vendor', $kodeVendor)
    //         ->where('Status_PO', 'DiSetujui')
    //         ->get();

    //     // Log data Purchase Order yang ditemukan
    //     if ($purchaseOrders->isEmpty()) {
    //         Log::info('No Purchase Orders found for Kode_Vendor:', ['Kode_Vendor' => $kodeVendor]);
    //     } else {
    //         Log::info('Purchase Orders found for Kode_Vendor:', $purchaseOrders->toArray());
    //     }

    //     // Log untuk memastikan semua data terkumpul
    //     Log::info('All data prepared for view.', [
    //         'vendorSession' => $vendorSession,
    //         'rfqs' => $rfqs->count(),
    //         'purchaseOrders' => $purchaseOrders->count()
    //     ]);

    //     return view('Vendor.Orders', compact('rfqs', 'purchaseOrders', 'vendorSession'));
    // }


    public function OrdersVendorPage()
    {
        try {
            // Ambil data vendor dari session
            $vendorSession = session()->get('vendor');
    
            if (!$vendorSession || empty($vendorSession['Kode_Vendor'])) {
                Log::warning('Vendor session not found or Kode_Vendor is missing.');
                return redirect()->route('Login.VendorPage')->with('error', 'Silakan login terlebih dahulu.');
            }
    
            $kodeVendor = $vendorSession['Kode_Vendor']; // Ambil kode vendor dari session
    
            // Ambil data vendor dari database
            $vendor = Vendor::where('Kode_Vendor', $kodeVendor)->first();
    
            if (!$vendor) {
                Log::warning('Vendor not found in database.', ['Kode_Vendor' => $kodeVendor]);
                return redirect()->back()->with('error', 'Vendor tidak ditemukan.');
            }
    
            // Ambil Kode_Kategori dari vendor
            $kodeKategoriVendor = $vendor->Kode_Kategori ?? null;
    
            if (!$kodeKategoriVendor) {
                Log::warning('Kode_Kategori not found for vendor.', ['Kode_Vendor' => $kodeVendor]);
                return redirect()->back()->with('error', 'Kategori vendor tidak ditemukan.');
            }
    
            // Ambil Kode_RFQ yang berkaitan dengan kategori vendor
            $rfqs = Rfq::with(['details', 'vendors' => function ($query) use ($kodeVendor) {
                    $query->where('Kode_Vendor', $kodeVendor);
                }])
                ->whereHas('details.masterBarang', function ($query) use ($kodeKategoriVendor) {
                    $query->where('Kode_Kategori', $kodeKategoriVendor);
                })
                ->paginate(10);
    
            if ($rfqs->isEmpty()) {
                Log::info('No RFQs found for Kode_Kategori:', ['Kode_Kategori' => $kodeKategoriVendor]);
            }
    
            // Ambil Purchase Order berdasarkan Kode_Vendor
            $purchaseOrders = PurchaseOrder::with(['details', 'purchaseRequest.rfqs', 'vendor'])
                ->where('Kode_Vendor', $kodeVendor)
                ->paginate(10);
    
            if ($purchaseOrders->isEmpty()) {
                Log::info('No Purchase Orders found for Kode_Vendor:', ['Kode_Vendor' => $kodeVendor]);
            }
    
            return view('Vendor.Orders', compact('rfqs', 'purchaseOrders', 'vendorSession'));
        } catch (\Exception $e) {
            Log::error('Error in OrdersVendorPage:', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman pesanan.');
        }
    }
    
    


    // public function DetailRFQVendor($kodeRFQ)
    // {
    //     $rfq = Rfq::with(['details', 'vendor'])->where('Kode_RFQ', $kodeRFQ)->firstOrFail();
    //     $vendorId = Session::get('vendor')['Kode_Vendor'] ?? null;

    //        // Ambil data RFQ Negotiations terkait
    //        $rfqNegotiations = RFQNegotiation::where('Kode_RFQ', $kodeRFQ)
    //        ->with('vendor') // Mengambil informasi vendor terkait
    //        ->get();

    //     return view('Vendor.DetailRFQ', compact('rfq','vendorId','rfqNegotiations'));
    // }
    
//     public function DetailRFQVendor($kodeRFQ)
// {
//     $rfq = Rfq::with(['details', 'vendor'])->where('Kode_RFQ', $kodeRFQ)->firstOrFail();
//     $vendorId = Session::get('vendor')['Kode_Vendor'] ?? null;

//     // Ambil data dari RFQ Vendor dan RFQ Vendor Details
//     $rfqVendors = RFQVendor::with(['rfqVendorDetails'])
//         ->where('Kode_RFQ', $kodeRFQ)
//         ->get();

//        // Ambil data RFQ Negotiations yang sesuai dengan Kode_RFQ dan Kode_Vendor
//       $rfqNegotiations = RFQNegotiation::with(['rfqVendorDetails']) // Ensure rfqVendorDetails is eager-loaded
//     ->where('Kode_RFQ', $kodeRFQ)
//     ->where('Kode_Vendor', $vendorId) // Filter berdasarkan Kode_Vendor yang login
//     ->get();

//             // Kelompokkan RFQ Negotiations berdasarkan Kode_RFQ
//     $groupedNegotiations = $rfqNegotiations->groupBy('Kode_RFQ');


//     return view('Vendor.DetailRFQ', compact('rfq', 'vendorId', 'rfqVendors', 'rfqNegotiations','groupedNegotiations'));
// }


    // public function DetailRFQVendor($kodeRFQ)
    // {
    //     // Get RFQ details along with associated vendor data
    //     $rfq = Rfq::with(['details', 'vendor'])->where('Kode_RFQ', $kodeRFQ)->firstOrFail();
        
    //     // Get vendorId from session
    //     $vendorId = Session::get('vendor')['Kode_Vendor'] ?? null;

    //     // Retrieve RFQ Vendor data with RFQ Vendor Details for the specific RFQ
    //     $rfqVendors = RFQVendor::with(['rfqVendorDetails'])
    //         ->where('Kode_RFQ', $kodeRFQ)
    //         ->get();

    //     // Ambil RFQ Negotiations dengan relasi ke rfqVendorDetails dan filter berdasarkan Kode_Vendor
    //     $rfqNegotiations = RFQNegotiation::with(['rfqVendorDetails.rfqVendor'])
    //         ->where('Kode_RFQ', $kodeRFQ)
    //         ->where('Kode_Vendor', $vendorId)
    //         ->get();


    //     // Ambil semua RFQ Negotiations berdasarkan Kode_RFQ_Vendor
    //     $negotiations = RFQNegotiation::with(['rfqVendorDetails'])
    //     ->where('Kode_RFQ_Vendor', $kodeRFQ)
    //     ->distinct('Kode_RFQ_Vendor_details')
    //     ->get();

    //     // Group RFQ Negotiations by Kode_RFQ
    //     $groupedNegotiations = $rfqNegotiations->groupBy('Kode_RFQ_Vendor');

    //     // Return the view with necessary data
    //     return view('Vendor.DetailRFQ', compact('rfq', 'vendorId', 'rfqVendors', 'rfqNegotiations', 'groupedNegotiations','negotiations'));
    // }

    public function DetailRFQVendor($kodeRFQ)
    {
        // Ambil detail RFQ dengan relasi yang relevan
        $rfq = Rfq::with(['details', 'vendor'])->where('Kode_RFQ', $kodeRFQ)->firstOrFail();

        // Ambil kode vendor dari sesi
        $vendorId = Session::get('vendor')['Kode_Vendor'] ?? null;

        if (!$vendorId) {
            return redirect()->route('Login.VendorPage')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data RFQ Vendor berdasarkan Kode_RFQ dan Kode_Vendor yang login
        $rfqVendors = RFQVendor::with(['rfqVendorDetails'])
            ->where('Kode_RFQ', $kodeRFQ)
            ->where('Kode_Vendor', $vendorId)
            ->get();

        // Ambil RFQ Negotiations terkait vendor login
        $rfqNegotiations = RFQNegotiation::with(['rfqVendorDetails.rfqVendor'])
            ->where('Kode_RFQ', $kodeRFQ)
            ->where('Kode_Vendor', $vendorId)
            ->paginate(5);

        // Ambil semua RFQ Negotiations berdasarkan RFQ
        $negotiations = RFQNegotiation::with(['rfqVendorDetails'])
            ->where('Kode_RFQ', $kodeRFQ)
            ->distinct('Kode_RFQ_Vendor_details')
            ->get();

        // Cek status RFQ Vendor untuk vendor login
        $rfqVendorStatus = RFQVendor::where('Kode_RFQ', $kodeRFQ)
            ->where('Kode_Vendor', $vendorId)
            ->value('Status_RFQ_Vendor');

        // Kelompokkan RFQ Negotiations berdasarkan Kode_RFQ_Vendor
        // Group the negotiations by 'Kode_RFQ_Vendor' using map() or foreach
        $groupedNegotiations = [];
        foreach ($rfqNegotiations as $negotiation) {
            $kodeRFQVendor = $negotiation->Kode_RFQ_Vendor;
            if (!isset($groupedNegotiations[$kodeRFQVendor])) {
                $groupedNegotiations[$kodeRFQVendor] = [];
            }
            $groupedNegotiations[$kodeRFQVendor][] = $negotiation;
        }
        
        // Return ke view dengan data yang dibutuhkan
        return view('Vendor.DetailRFQ', compact(
            'rfq',
            'vendorId',
            'rfqVendors',
            'rfqNegotiations',
            'groupedNegotiations',
            'negotiations',
            'rfqVendorStatus'
        ));
    }


    // public function KirimNegosiasi(Request $request)
    // {
    //     $validated = $request->validate([
    //         'Kode_RFQ_Negotiation' => 'required|string|max:50',
    //         'Harga_Tawar_Vendor' => 'required|numeric',
    //         'Shipping_Cost' => 'required|numeric',
    //         'Discount' => 'required|numeric',
    //     ]);

    //     // Menyimpan data RFQ Negotiation
    //     $negotiation = new RfqNegotiation();
    //     $negotiation->Kode_RFQ_Negotiation = RFQNegotiation::generateKodeRFQNegotiation();

    //     $negotiation->Kode_Vendor = $request->Kode_Vendor; 
    //     $negotiation->Kode_PR = $request->Kode_PR;
    //     $negotiation->Kode_RFQ = $request->Kode_RFQ; 
    //     $negotiation->Kode_RFQ_Vendor = $request->Kode_RFQ_Vendor; 

    //     $negotiation->Harga_Tawar_Admin = $request->Harga_Tawar_Admin;
    //     $negotiation->Harga_Tawar_Vendor = $request->Harga_Tawar_Vendor;
    //     $negotiation->Shipping_Cost = $request->Shipping_Cost;
    //     $negotiation->Discount = $request->Discount;
    //     $negotiation->Role = 'Vendor';
    //     $negotiation->Status = 'Negotiation Ongoing';
    //     $negotiation->save();

    //     // Update Harga_Tawar_Vendor di rfq_vendor_details
    //     $rfqVendorDetail = RFQVendorDetails::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->first();
    //     if ($rfqVendorDetail) {
    //         $rfqVendorDetail->Harga_Barang = $request->Harga_Tawar_Vendor;
    //         $rfqVendorDetail->Total_Harga = $rfqVendorDetail->Harga_Barang ; // Hitung Total
    //         $rfqVendorDetail->save();
    //     }

    //     return redirect()->back()->with('success', 'Offer submitted successfully');
    // }

    // public function KirimNegosiasi(Request $request)
    // {
    //     $validated = $request->validate([
    //         'Kode_RFQ_Negotiation' => 'required|string|max:50',
    //         'Harga_Tawar_Vendor' => 'required|numeric',
    //         'Shipping_Cost' => 'required|numeric',
    //         'Discount' => 'required|numeric',
    //     ]);
    
    //     // Menyimpan data RFQ Negotiation
    //     $negotiation = new RfqNegotiation();
    //     $negotiation->Kode_RFQ_Negotiation = RFQNegotiation::generateKodeRFQNegotiation();
    
    //     $negotiation->Kode_Vendor = $request->Kode_Vendor; 
    //     $negotiation->Kode_PR = $request->Kode_PR;
    //     $negotiation->Kode_RFQ = $request->Kode_RFQ; 
    //     $negotiation->Kode_RFQ_Vendor = $request->Kode_RFQ_Vendor; 
    //     $negotiation->Kode_RFQ_Vendor_details = $request->Kode_RFQ_Vendor_details; // Simpan Kode_RFQ_Vendor_details ke tabel RFQ Negotiations
    
    //     $negotiation->Harga_Tawar_Admin = $request->Harga_Tawar_Admin;
    //     $negotiation->Harga_Tawar_Vendor = $request->Harga_Tawar_Vendor;
    //     $negotiation->Shipping_Cost = $request->Shipping_Cost;
    //     $negotiation->Discount = $request->Discount;
    //     $negotiation->Role = 'Vendor';
    //     $negotiation->Status = 'Negotiation Ongoing';
    //     $negotiation->save();
    
    //     // Ambil data RFQ Vendor Details berdasarkan Kode_RFQ_Vendor_details yang dipilih
    //     $rfqVendorDetail = RFQVendorDetails::where('Kode_RFQ_Vendor_details', $request->Kode_RFQ_Vendor_details)
    //         ->first(); // Pencarian berdasarkan Kode_RFQ_Vendor_details
    
    //     if ($rfqVendorDetail) {
    //         // Update Harga_Tawar_Vendor di RFQ Vendor Details
    //         $rfqVendorDetail->Harga_Barang = $request->Harga_Tawar_Vendor;
    //         $rfqVendorDetail->Total_Harga = $rfqVendorDetail->Harga_Barang * $rfqVendorDetail->Jumlah_Barang; // Hitung Total Harga berdasarkan jumlah barang
    //         $rfqVendorDetail->save();
    
    //         // Ambil data RFQ Vendor terkait dan update Shipping_Cost dan Discount
    //         $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->first();
    
    //         if ($rfqVendor) {
    //             $rfqVendor->Shipping_Cost = $request->Shipping_Cost;
    //             $rfqVendor->Discount_Percentage = $request->Discount;
    //             $rfqVendor->save();
    
    //             // Log perubahan
    //             Log::info('RFQ Vendor berhasil diperbarui.', [
    //                 'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
    //                 'Shipping_Cost' => $request->Shipping_Cost,
    //                 'Discount_Percentage' => $request->Discount,
    //             ]);
    //         } else {
    //             // Jika tidak ditemukan RFQ Vendor, beri respon error
    //             return redirect()->back()->with('error', 'RFQ Vendor not found for the specified Vendor.');
    //         }
    //     } else {
    //         // Jika tidak ditemukan RFQ Vendor Detail, beri respon error
    //         return redirect()->back()->with('error', 'RFQ Vendor Detail not found for the specified Vendor Detail.');
    //     }
    
    //     return redirect()->back()->with('success', 'Offer submitted successfully');
    // }
    
    // public function KirimNegosiasi(Request $request)
    // {
    //     try {
    //         // Sanitize numeric fields by removing commas and dots
    //         $request->merge([
    //             'Harga_Tawar_Vendor' => str_replace([',', '.'], '', $request->Harga_Tawar_Vendor),
    //             'Shipping_Cost' => str_replace([',', '.'], '', $request->Shipping_Cost),
    //             'Discount' => str_replace([',', '.'], '', $request->Discount),
            
    //             'Harga_Tawar_Admin' => str_replace([',', '.'], '', $request->Harga_Tawar_Admin),
    //         ]);

    //         // Validating the request data
    //         $validated = $request->validate([
    //             'Kode_RFQ_Negotiation' => 'required|string|max:50',
    //             'Harga_Tawar_Vendor' => 'required|numeric',
    //             'Shipping_Cost' => 'required|numeric',
    //             'Discount' => 'required|numeric',
    //             'Harga_Tawar_Admin' => 'required|numeric', // Validate Harga_Tawar_Admin
    //         ]);

    //         // Menyimpan data RFQ Negotiation
    //         $negotiation = new RfqNegotiation();
    //         $negotiation->Kode_RFQ_Negotiation = RFQNegotiation::generateKodeRFQNegotiation();
    //         $negotiation->Kode_Vendor = $request->Kode_Vendor;
    //         $negotiation->Kode_PR = $request->Kode_PR;
    //         $negotiation->Kode_RFQ = $request->Kode_RFQ;
    //         $negotiation->Kode_RFQ_Vendor = $request->Kode_RFQ_Vendor;
    //         $negotiation->Kode_RFQ_Vendor_details = $request->Kode_RFQ_Vendor_details;

    //         $negotiation->Harga_Tawar_Admin = $request->Harga_Tawar_Admin;
    //         $negotiation->Harga_Tawar_Vendor = $request->Harga_Tawar_Vendor;
    //         $negotiation->Shipping_Cost = $request->Shipping_Cost;
    //         $negotiation->Discount = $request->Discount;
    //         $negotiation->Role = 'Vendor';
    //         $negotiation->Status = 'Negotiation Ongoing';
    //         $negotiation->save();   

    //         Log::info('RFQ Negotiation successfully saved', [
    //             'Kode_RFQ_Negotiation' => $negotiation->Kode_RFQ_Negotiation,
    //             'Kode_Vendor' => $negotiation->Kode_Vendor,
    //             'Kode_PR' => $negotiation->Kode_PR,
    //         ]);

    //         // Update RFQ Vendor Details and related fields
    //         $rfqVendorDetail = RFQVendorDetails::where('Kode_RFQ_Vendor_details', $request->Kode_RFQ_Vendor_details)
    //             ->first();

    //         if ($rfqVendorDetail) {
    //             // Update Harga_Tawar_Vendor
    //             $rfqVendorDetail->Harga_Barang = $request->Harga_Tawar_Vendor;
    //             $rfqVendorDetail->Total_Harga = $rfqVendorDetail->Harga_Barang * $rfqVendorDetail->Jumlah_Barang;
    //             $rfqVendorDetail->save();

    //             Log::info('RFQ Vendor Detail updated successfully', [
    //                 'Kode_RFQ_Vendor_details' => $rfqVendorDetail->Kode_RFQ_Vendor_details,
    //                 'Harga_Tawar_Vendor' => $request->Harga_Tawar_Vendor,
    //                 'Total_Harga' => $rfqVendorDetail->Total_Harga,
    //             ]);

    //             // Update RFQ Vendor related data
    //             $rfqVendor = RfqVendor::where('Kode_RFQ_Vendor', $request->Kode_RFQ_Vendor)->first();

    //             if ($rfqVendor) {
    //                 $rfqVendor->Shipping_Cost = $request->Shipping_Cost;
    //                 $rfqVendor->Discount_Percentage = $request->Discount;
    //                 $rfqVendor->save();

    //                 Log::info('RFQ Vendor updated successfully', [
    //                     'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
    //                     'Shipping_Cost' => $request->Shipping_Cost,
    //                     'Discount_Percentage' => $request->Discount,
    //                 ]);
    //             } else {
    //                 Log::error('RFQ Vendor not found for the specified Vendor', [
    //                     'Kode_RFQ_Vendor' => $request->Kode_RFQ_Vendor,
    //                 ]);
    //                 return redirect()->back()->with('error', 'RFQ Vendor not found for the specified Vendor.');
    //             }
    //         } else {
    //             Log::error('RFQ Vendor Detail not found for the specified Vendor Detail', [
    //                 'Kode_RFQ_Vendor_details' => $request->Kode_RFQ_Vendor_details,
    //             ]);
    //             return redirect()->back()->with('error', 'RFQ Vendor Detail not found for the specified Vendor Detail.');
    //         }

    //         return redirect()->back()->with('success', 'Offer submitted successfully.');

    //     } catch (\Exception $e) {
    //         // Log the exception if any errors occur
    //         Log::error('Error occurred during RFQ negotiation submission', [
    //             'error' => $e->getMessage(),
    //             'request_data' => $request->all(),
    //         ]);

    //         return redirect()->back()->with('error', 'An error occurred while submitting the offer.');
    //     }
    // }

    public function KirimNegosiasi(Request $request)
    {
        // Membersihkan format mata uang dari input
        $request->merge([
            'Shipping_Cost' => $this->cleanCurrencyInput($request->input('Shipping_Cost')),
            'Discount' => $this->cleanCurrencyInput($request->input('Discount')),
            'Harga_Tawar_Vendor' => array_map([$this, 'cleanCurrencyInput'], $request->input('Harga_Tawar_Vendor')),
            'Harga_Tawar_Admin' => array_map([$this, 'cleanCurrencyInput'], $request->input('Harga_Tawar_Admin')),

        ]);
    
        DB::beginTransaction();
    
        try {
            // Ambil data dari request
            $kodeRFQVendor = $request->Kode_RFQ_Vendor;
            $kodeVendor = $request->Kode_Vendor;
            $kodeRFQ = $request->Kode_RFQ;
            $kodePR = $request->Kode_PR;
            $shippingCost = $request->Shipping_Cost;
            $discount = $request->Discount;
    
            Log::info("Memulai proses negosiasi untuk Kode RFQ Vendor: $kodeRFQVendor");
    
            // Loop untuk setiap barang yang dinegosiasikan
            foreach ($request->Kode_RFQ_Vendor_details as $kodeDetail => $value) {
                // Simpan data negosiasi
                $negotiation = RFQNegotiation::create([
                    'Kode_RFQ_Negotiation' => RFQNegotiation::generateKodeRFQNegotiation(),
                    'Kode_RFQ_Vendor' => $kodeRFQVendor,
                    'Kode_Vendor' => $kodeVendor,
                    'Kode_RFQ' => $kodeRFQ,
                    'Kode_PR' => $kodePR,
                    'Kode_RFQ_Vendor_details' => $kodeDetail,
                    'Harga_Tawar_Admin' => $request->Harga_Tawar_Admin[$kodeDetail] ?? null,
                    'Harga_Tawar_Vendor' => $request->Harga_Tawar_Vendor[$kodeDetail] ?? null,
                    'Shipping_Cost' => $shippingCost,
                    'Discount' => $discount,
                    'Role' => 'Vendor',
                    'Status' => 'Negotiation Ongoing',
                ]);
    
                Log::info("Data negosiasi berhasil disimpan: ", $negotiation->toArray());
    
                // Ambil data RFQVendorDetails berdasarkan Kode_RFQ_Vendor_details
                $rfqVendorDetail = RFQVendorDetails::where('Kode_RFQ_Vendor_details', $kodeDetail)->first();
    
                // Update Harga_Barang dan Total_Harga
                if ($rfqVendorDetail) {
                    $rfqVendorDetail->Harga_Barang = $request->Harga_Tawar_Vendor[$kodeDetail] ?? null;
                    $rfqVendorDetail->Total_Harga = $rfqVendorDetail->Harga_Barang * $rfqVendorDetail->Jumlah_Barang; // Menghitung Total Harga
                    $rfqVendorDetail->save(); 

                    Log::info("Harga Barang dan Total Harga diperbarui di RFQ_Vendor_Details (Kode Detail: $kodeDetail)");
                }
            }
    
            // Update Shipping Cost dan Discount di tabel RFQ_Vendor
            RFQVendor::where('Kode_RFQ_Vendor', $kodeRFQVendor)
                ->update([
                    'Shipping_Cost' => $shippingCost,
                    'Discount_Percentage' => $discount
                ]);
    
            Log::info("Shipping Cost dan Discount diperbarui di RFQ_Vendor (Kode RFQ Vendor: $kodeRFQVendor)");
    
            DB::commit();
    
            Log::info("Negosiasi untuk Kode RFQ Vendor: $kodeRFQVendor berhasil disimpan.");
    
            return redirect()->back()->with('success', 'Negotiation submitted successfully!');
    
        } catch (\Exception $e) {
            DB::rollBack();
    
            Log::error("Error saat menyimpan negosiasi: " . $e->getMessage(), [
                'request' => $request->all()
            ]);
    
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function cleanCurrencyInput($input)
    {
        if (!$input) {
            return 0;
        }
        // Menghapus semua karakter kecuali angka dan titik desimal
        $cleaned = preg_replace('/[^0-9.]/', '', $input);
        return (float) str_replace(',', '', $cleaned);
    }

    

    


    // 1. KIRIM PENAWRAN VENDOR KEPADA PERUSAHAAN UDAH PASTI BISA 

//     public function submitOffer(Request $request)
// {
//     // Cek apakah kode vendor ada dalam sesi
//     $vendorId = Session::get('vendor')['Kode_Vendor'] ?? null;

//     // Pastikan vendorId ada
//     if (!$vendorId) {
//         return redirect()->route('vendor.login')->with('error', 'You must be logged in to submit an offer.');
//     }

//     // Validasi input
//     $request->validate([
//         'Nama_Barang.*' => 'required|string',
//         'Harga_Barang.*' => 'required|numeric|min:0',
//         'Deskripsi_Barang.*' => 'required|string',
//         'Jumlah_Barang.*' => 'required|integer|min:1',
//         'Discount_Percentage' => 'nullable|numeric|min:0',
//     ]);

//     DB::beginTransaction();
//     try {

//         // Simpan RFQ Vendor
//         $rfqVendors = RFQVendor::create([
//             'Kode_RFQ_Vendor' => RFQVendor::generateKodeRFQVendor(),
//             'Kode_RFQ' => $request->input('Kode_RFQ'),
//             'Kode_PR' => $request->input('Kode_PR'),
//             'Kode_Vendor' => $vendorId,
//             'VAT' => 12,
//             'Shipping_Cost' => $request->input('Shipping_Cost', 0),
//             'Discount_Percentage' => $request->input('Discount_Percentage', 0),
//             'Keterangan' => $request->input('Keterangan', null),
//         ]);

//         // Simpan detail RFQ Vendor
//         $items = $request->input('Nama_Barang', []);
//         $hargaBarang = $request->input('Harga_Barang', []);
//         $jumlahBarang = $request->input('Jumlah_Barang', []);
//         $deskripsiBarang = $request->input('Deskripsi_Barang', []);

//         foreach ($items as $index => $namaBarang) {
//             $hargaBarangItem = $hargaBarang[$index] ?? 0;
//             $jumlahBarangItem = $jumlahBarang[$index] ?? 0;
//             $totalHarga = $hargaBarangItem * $jumlahBarangItem;


//             // Simpan detail RFQ Vendors
//             RFQVendorDetails::create([
//                 'Kode_RFQ_Vendor_details' => RFQVendorDetails::generateKodeRFQVendorDetails(),
//                 'Kode_RFQ_Vendor' => $rfqVendors->Kode_RFQ_Vendor, // Kode_RFQ_Vendor yang baru
//                 'Nama_Barang' => $namaBarang,
//                 'Harga_Barang' => $hargaBarangItem,
//                 'Jumlah_Barang' => $jumlahBarangItem,
//                 'Total_Harga' => $totalHarga,
//                 'catatan_barang' => $deskripsiBarang[$index] ?? null,
//             ]);
//         }

//         // Commit transaksi
//         DB::commit();

//         return redirect()->route('Vendor.Orders')->with('success', 'Penawaran telah diajukan.');
//     } catch (\Exception $e) {
//         DB::rollBack();
//         return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
//     }
// }

// public function submitOffer(Request $request)
// {
//     // Validasi data sebelum memproses
//     $request->validate([
//         'Kode_RFQ' => 'required|string',
//         'Kode_PR' => 'required|string',
//         'Kode_Vendor' => 'required|string',
//         'Nama_Barang' => 'required|array',
//         'Brand' => 'required|array',
//         'Brand.*' => 'required|string', 
//         'catatan_barang' => 'nullable|array',
//         'Jumlah_Barang' => 'required|array',
//         'Harga_Barang' => 'required|array',
//         'Total_Harga' => 'required|array',
//         'Warranty' => 'nullable|array',
//         'VAT' => 'nullable|numeric',
//         'Shipping_Cost' => 'nullable|numeric',
//         'Discount_Percentage' => 'nullable|numeric',
//     ]);

//     // Mulai transaksi database
//     DB::beginTransaction();

//     try {
        
//         $rfqVendor = RfqVendor::create([
//             'Kode_RFQ_Vendor' => RFQVendor::generateKodeRFQVendor(),
//             'Kode_RFQ' => $request->Kode_RFQ,
//             'Kode_PR' => $request->Kode_PR,
//             'Kode_Vendor' => $request->Kode_Vendor,
//             'VAT' => $request->VAT ?? 0,
//             'Shipping_Cost' => $request->Shipping_Cost ?? 0,
//             'Discount_Percentage' => $request->Discount_Percentage ?? 0,
//             'Keterangan' => $request->Keterangan,
//             'Status_RFQ_Vendor' => 'Pending',
//         ]);

//         // Simpan data ke tabel rfq_vendor_details
//         $namaBarang = $request->Nama_Barang;
//         $brand = $request->Brand;
//         $catatanBarang = $request->catatan_barang ?? [];
//         $jumlahBarang = $request->Jumlah_Barang;
//         $hargaBarang = $request->Harga_Barang;
//         $totalHarga = $request->Total_Harga;
//         $garansi = $request->Warranty ?? [];

//         foreach ($namaBarang as $index => $nama) {
//             RfqVendorDetails::create([
//                 'Kode_RFQ_Vendor_details' => RFQVendorDetails::generateKodeRFQVendorDetails(),
//                 'Kode_RFQ_Vendor' => $rfqVendor->Kode_RFQ_Vendor,
//                 'Nama_Barang' => $nama,
//                 'Brand' => $brand[$index] ?? 'Unknown', // Berikan nilai default jika Brand tidak ada
//                 'catatan_barang' => $catatanBarang[$index] ?? null,
//                 'Jumlah_Barang' => $jumlahBarang[$index],
//                 'Harga_Barang' => $hargaBarang[$index],
//                 'Total_Harga' => $totalHarga[$index],
//                 'Garansi' => $garansi[$index] ?? null,
//             ]);
//         }

//         // Commit transaksi jika semuanya berhasil
//         DB::commit();

//         Log::info("Penawaran berhasil diajukan untuk RFQ Vendor: {$rfqVendor->KodKode_RFQ_Vendor}");

//         return redirect()->back()->with('success', 'Penawaran berhasil diajukan.');
//     } catch (\Exception $e) {
//         // Rollback transaksi jika terjadi error
//         DB::rollback();

//         // Log error untuk debugging
//         Log::error("Error saat menyimpan penawaran RFQ: " . $e->getMessage(), [
//             'trace' => $e->getTraceAsString(),
//         ]);

//         // Berikan pesan error yang jelas kepada pengguna
//         return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan penawaran. Silakan periksa kembali data Anda.');
//     }
// }

    public function submitOffer(Request $request)
    {
        // Konversi format angka sebelum validasi
        $request->merge([
            'VAT' => (float) str_replace(['.', ','], ['', ''], $request->VAT),
            'Shipping_Cost' => (float) str_replace(['.', ','], ['', ''], $request->Shipping_Cost),
            'Discount_Percentage' => (float) str_replace(['.', ','], ['', ''], $request->Discount_Percentage),
        ]);

        // Validasi data sebelum memproses
        $request->validate([
            'Kode_RFQ' => 'required|string',
            'Kode_PR' => 'required|string',
            'Kode_Vendor' => 'required|string',
            'Nama_Barang' => 'required|array',
            'Brand' => 'required|array',
            'Brand.*' => 'required|string', 
        ]);

        // Mulai transaksi database
        DB::beginTransaction();

        try {
            // Buat entri RFQ Vendor
            $rfqVendor = RfqVendor::create([
                'Kode_RFQ_Vendor' => RFQVendor::generateKodeRFQVendor(),
                'Kode_RFQ' => $request->Kode_RFQ,
                'Kode_PR' => $request->Kode_PR,
                'Kode_Vendor' => $request->Kode_Vendor,
                'VAT' => $request->VAT ?? 0,
                'Shipping_Cost' => $request->Shipping_Cost,
                'Discount_Percentage' => $request->Discount_Percentage,
                'Keterangan' => $request->Keterangan,
                'Status_RFQ_Vendor' => 'Negotiating',
            ]);

            // Simpan data ke tabel rfq_vendor_details
            $Kode_Barang = $request->Kode_Barang;
            $namaBarang = $request->Nama_Barang;
            $brand = $request->Brand;
            $catatanBarang = $request->catatan_barang ?? [];
            $jumlahBarang = $request->Jumlah_Barang;
            $hargaBarang = array_map(function ($value) {
                return (float) str_replace(['.', ','], ['', ''], $value);
            }, $request->Harga_Barang);
            $totalHarga = array_map(function ($value) {
                return (float) str_replace(['.', ','], ['', ''], $value);
            }, $request->Total_Harga);
            $garansi = $request->Warranty ?? [];

            foreach ($namaBarang as $index => $nama) {
                RfqVendorDetails::create([
                    'Kode_RFQ_Vendor_details' => RFQVendorDetails::generateKodeRFQVendorDetails(),
                    'Kode_RFQ_Vendor' => $rfqVendor->Kode_RFQ_Vendor,
                    'Kode_Barang' => $Kode_Barang[$index],
                    'Nama_Barang' => $nama,
                    'Brand' => $brand[$index] ?? 'Unknown',
                    'catatan_barang' => $catatanBarang[$index] ?? null,
                    'Jumlah_Barang' => $jumlahBarang[$index],
                    'Harga_Barang' => $hargaBarang[$index],
                    'Total_Harga' => $totalHarga[$index],
                    'Garansi' => $garansi[$index] ?? null,
                ]);
            }

            // Commit transaksi jika semuanya berhasil
            DB::commit();

            // Update status di tabel rfqs menjadi "Negotiating"
            // RFQ::where('Kode_RFQ', $request->Kode_RFQ)->update([
            //     'Status_RFQ' => 'Negotiating'
            // ]);

            // Kirim Notifikasi Email ke Admin
            $adminEmail = "rafaelbani03@gmail.com"; // Ganti dengan email admin
            Mail::to($adminEmail)->send(new VendorOfferEmail($rfqVendor));

            Log::info("Penawaran berhasil diajukan untuk RFQ Vendor: {$rfqVendor->Kode_RFQ_Vendor}");

            Log::info("Penawaran berhasil diajukan untuk RFQ Vendor: {$rfqVendor->Kode_RFQ_Vendor}");

            return redirect()->back()->with('success', 'Penawaran berhasil diajukan.');
        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi error
            DB::rollback();

            // Log error untuk debugging
            Log::error("Error saat menyimpan penawaran RFQ: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            // Berikan pesan error yang jelas kepada pengguna
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan penawaran. Silakan periksa kembali data Anda.');
        }
    }

    
    // 2. KIRIM PENAWARAN KE VENDOR TETAPI BISA MILIH ITEM MANA YG MAU DITAWARIN
//     public function submitOffer(Request $request)
// {
//     Log::info('Memulai proses submitOffer.', [
//         'request_data' => $request->all(),
//         'vendor_session' => Session::get('vendor'),
//     ]);

//     $vendorId = Session::get('vendor')['Kode_Vendor'] ?? null;

//     if (!$vendorId) {
//         Log::warning('Vendor mencoba mengajukan penawaran tanpa login.');
//         return redirect()->route('vendor.login')->with('error', 'Anda harus login terlebih dahulu.');
//     }

//     $validatedData = $request->validate([
//         'selected_items' => 'required|array',
//         'Jumlah_Barang.*' => 'nullable|integer|min:1',
//         'Harga_Barang.*' => 'nullable|numeric|min:0',
//         'Brand.*' => 'nullable|string|max:255',
//         'Warrannty.*' => 'nullable|string|max:255',
//     ]);

//     Log::info('Data validasi berhasil:', $validatedData);

//     DB::beginTransaction();
//     try {
//         Log::info('Memulai pembuatan RFQ Vendor.');

//         $rfqVendor = RFQVendor::create([
//             'Kode_RFQ_Vendor' => RFQVendor::generateKodeRFQVendor(),
//             'Kode_RFQ' => $request->input('Kode_RFQ'),
//             'Kode_PR' => $request->input('Kode_PR'),
//             'Kode_Vendor' => $vendorId,
//             'VAT' => 12,
//             'Shipping_Cost' => $request->input('Shipping_Cost', 0),
//             'Discount_Percentage' => $request->input('Discount_Percentage', 0),
//             'Keterangan' => $request->input('Keterangan', null),
//         ]);

//         Log::info('RFQ Vendor berhasil dibuat:', [
//             'Kode_RFQ_Vendor' => $rfqVendor->Kode_RFQ_Vendor,
//         ]);

//         $selectedItems = $request->input('selected_items', []);
//         foreach ($selectedItems as $index => $kodeBarang) {
//             $namaBarang = $request->input('Nama_Barang')[$index] ?? null;
//             $hargaBarang = $request->input('Harga_Barang')[$index] ?? 0;
//             $jumlahBarang = $request->input('Jumlah_Barang')[$index] ?? 0;
//             $totalHarga = $hargaBarang * $jumlahBarang;
//             $brand = $request->input('Brand')[$index] ?? null;
//             $warranty = $request->input('Warrannty')[$index] ?? null;

//             Log::info('Menambahkan detail barang untuk RFQ Vendor:', [
//                 'Kode_Barang' => $kodeBarang,
//                 'Nama_Barang' => $namaBarang,
//                 'Harga_Barang' => $hargaBarang,
//                 'Jumlah_Barang' => $jumlahBarang,
//                 'Total_Harga' => $totalHarga,
//             ]);

//             RFQVendorDetails::create([
//                 'Kode_RFQ_Vendor_details' => RFQVendorDetails::generateKodeRFQVendorDetails(),
//                 'Kode_RFQ_Vendor' => $rfqVendor->Kode_RFQ_Vendor,
//                 'Nama_Barang' => $namaBarang,
//                 'Kode_Barang' => $kodeBarang,
//                 'Harga_Barang' => $hargaBarang,
//                 'Jumlah_Barang' => $jumlahBarang,
//                 'Total_Harga' => $totalHarga,
//                 'Brand' => $brand,
//                 'catatan_barang' => $request->input('catatan_barang')[$index] ?? null,
//                 'Garansi' => $warranty,
//             ]);

//             Log::info('Detail barang berhasil ditambahkan:', [
//                 'Kode_Barang' => $kodeBarang,
//                 'Nama_Barang' => $namaBarang,
//             ]);
//         }

//         DB::commit();
//         Log::info('RFQ Vendor dan detail barang berhasil disimpan.');

//         return redirect()->route('Vendor.Orders')->with('success', 'Penawaran berhasil diajukan.');
//     } catch (\Exception $e) {
//         DB::rollBack();

//         Log::error('Error saat mengajukan penawaran:', [
//             'error_message' => $e->getMessage(),
//             'trace' => $e->getTraceAsString(),
//             'input_data' => $request->all(),
//         ]);

//         return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
//     }
// }



// GA BISA SIMPEN 2 BARANG
// public function submitOffer(Request $request)
// {
//     $vendorId = Session::get('vendor')['Kode_Vendor'] ?? null;
//     if (!$vendorId) {
//         return redirect()->route('vendor.login')->with('error', 'Anda harus login terlebih dahulu.');
//     }

//     // Validasi untuk memastikan array yang diperlukan ada dan panjangnya sama
//     $request->validate([
//         'Kode_Barang' => 'required|array|min:1',
//         'Nama_Barang' => 'required|array|min:1',
//         'Jumlah_Barang' => 'required|array|min:1',
//         'Harga_Barang' => 'required|array|min:1',
//         'Kode_Barang.*' => 'string', // Pastikan tiap elemen dalam array adalah string
//         'Nama_Barang.*' => 'string',
//         'Jumlah_Barang.*' => 'integer|min:1',
//         'Harga_Barang.*' => 'numeric|min:0',
//     ]);

//     // Menjamin bahwa panjang array sama
//     if (count($request->Kode_Barang) !== count($request->Nama_Barang) ||
//         count($request->Kode_Barang) !== count($request->Jumlah_Barang) ||
//         count($request->Kode_Barang) !== count($request->Harga_Barang)) {
//         return redirect()->back()->with('error', 'Data barang tidak lengkap.');
//     }

//     DB::beginTransaction();
//     try {
//         $rfqVendor = RFQVendor::create([
//             'Kode_RFQ_Vendor' => RFQVendor::generateKodeRFQVendor(),
//             'Kode_RFQ' => $request->input('Kode_RFQ'),
//             'Kode_PR' => $request->input('Kode_PR'),
//             'Kode_Vendor' => $vendorId,
//             'VAT' => 12,
//             'Shipping_Cost' => $request->input('Shipping_Cost', 0),
//             'Discount_Percentage' => $request->input('Discount_Percentage', 0),
//             'Keterangan' => $request->input('Keterangan', null),
//         ]);

//         // Mendapatkan data barang yang dipilih
//         $kodeBarang = $request->input('Kode_Barang');
//         $namaBarang = $request->input('Nama_Barang');
//         $jumlahBarang = $request->input('Jumlah_Barang');
//         $hargaBarang = $request->input('Harga_Barang');
//         $catatanBarang = $request->input('catatan_barang');

//         foreach ($kodeBarang as $index => $barang) {
//             $totalHarga = $hargaBarang[$index] * $jumlahBarang[$index];

//             RFQVendorDetails::create([
//                 'Kode_RFQ_Vendor_details' => RFQVendorDetails::generateKodeRFQVendorDetails(),
//                 'Kode_RFQ_Vendor' => $rfqVendor->Kode_RFQ_Vendor,
//                 'Kode_Barang' => $barang,
//                 'Nama_Barang' => $namaBarang[$index],
//                 'Jumlah_Barang' => $jumlahBarang[$index],
//                 'Harga_Barang' => $hargaBarang[$index],
//                 'Total_Harga' => $totalHarga,
//                 'catatan_barang' => $catatanBarang[$index] ?? null,
//             ]);
//         }

//         DB::commit();
//         return redirect()->route('Vendor.Orders')->with('success', 'Penawaran berhasil diajukan.');
//     } catch (\Exception $e) {
//         DB::rollBack();
//         return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
//     }
// }



    // TERIMA RFQ (SUDAH BISA)
    // public function accept($kodeRFQ)
    // {
    //     try {
    //         // Cari RFQ berdasarkan kode
    //         $rfq = RFQ::where('Kode_RFQ', $kodeRFQ)->first();

    //         // Jika RFQ tidak ditemukan
    //         if (!$rfq) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'RFQ tidak ditemukan.'
    //             ], 404);
    //         }

    //         // Ubah status RFQ menjadi Accepted
    //         $rfq->Status_RFQ = 'Accepted';
    //         $rfq->updated_at = now(); // Perbarui timestamp
    //         $rfq->save();

    //           // Cari data PR yang terkait dengan RFQ dan ubah statusnya
    //         $pr = PurchaseRequest::where('Kode_PR', $rfq->Kode_PR)->first();

    //         if ($pr) {
    //             $pr->Status_PR = 'DiProses';
    //             $pr->updated_at = now(); // Perbarui timestamp
    //             $pr->save();
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'RFQ berhasil diterima.'
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }


    public function checkRFQValues($Kode_RFQ)
    {
        $rfq = RFQ::where('Kode_RFQ', $Kode_RFQ)->first();

        if (!$rfq) {
            return response()->json(['isValid' => false], 404);
        }

        $isValid = $rfq->harga_barang > 0 && $rfq->total_harga > 0 && $rfq->shipping_cost > 0;

        return response()->json(['isValid' => $isValid]);
    }


    public function accept($kodeRFQ)
{
    try {
        // Cari RFQ berdasarkan kode
        $rfq = RFQ::where('Kode_RFQ', $kodeRFQ)->first();

        // Jika RFQ tidak ditemukan
        if (!$rfq) {
            return response()->json([
                'success' => false,
                'message' => 'RFQ tidak ditemukan.'
            ], 404);
        }

        // Periksa apakah nilai harga_barang, total_harga, dan shipping_cost valid
        $invalidDetail = $rfq->rfqDetails->first(function ($detail) {
            return $detail->Harga_Barang == 0 || $detail->Total_Harga == 0;
        });

        if ($invalidDetail || $rfq->Shipping_Cost == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Harga barang, total harga, atau biaya pengiriman tidak boleh bernilai 0.'
            ], 400);
        }

        // Ubah status RFQ menjadi Accepted
        $rfq->Status_RFQ = 'Accepted';
        $rfq->updated_at = now(); // Perbarui timestamp
        $rfq->save();

        // Cari data PR terkait
        $pr = PurchaseRequest::where('Kode_PR', $rfq->Kode_PR)->first();

        if ($pr) {
            // Ambil semua barang pada PR terkait
            $prDetails = $pr->PRDetails;

            // Periksa apakah semua barang sudah memiliki Kode_RFQ
            $allItemsHaveRFQ = true;
            $allRFQsAccepted = true;

            foreach ($prDetails as $detail) {
                // Cek apakah barang memiliki Kode_RFQ
                $rfqForItem = RFQ::where('Kode_PR', $pr->Kode_PR)
                                ->whereHas('details', function ($query) use ($detail) {
                                    $query->where('Kode_Barang', $detail->Kode_Barang);
                                })->first();

                if (!$rfqForItem) {
                    $allItemsHaveRFQ = false;
                    break;
                }

                // Cek apakah RFQ memiliki status Accepted
                if ($rfqForItem->Status_RFQ !== 'Accepted') {
                    $allRFQsAccepted = false;
                    break;
                }
            }

            // Jika semua barang memiliki RFQ dan semua RFQ berstatus Accepted, ubah Status_PR menjadi "DiProses"
            if ($allItemsHaveRFQ && $allRFQsAccepted) {
                $pr->Status_PR = 'DiProses';
                $pr->updated_at = now(); // Perbarui timestamp
                $pr->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'RFQ berhasil diterima.'
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}


    // TOLAK RFQ
    public function reject(Request $request, $kode_rfq)
    {
        try {
            // Cari RFQ berdasarkan kode
            $rfq = RFQ::where('Kode_RFQ', $kode_rfq)->first();

            // Jika RFQ tidak ditemukan
            if (!$rfq) {
                return response()->json([
                    'success' => false,
                    'message' => 'RFQ tidak ditemukan.'
                ], 404);
            }

            // Ubah status RFQ menjadi "Rejected" dan tambahkan catatan (alasan)
            $rfq->Status_RFQ = 'Rejected';
            // $rfq->Catatan = $request->input('reason', ''); // Alasan penolakan (jika diisi)
            $rfq->updated_at = now(); // Perbarui timestamp
            $rfq->save();

            return response()->json([
                'success' => true,
                'message' => 'RFQ berhasil ditolak.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Mengarahkan dan menampilkan Detail PO
    public function DetailPO($kode_po)
    {
        // Ambil data PO berdasarkan kode_po
        $purchaseOrder = PurchaseOrder::with(['details', 'purchaseRequest.rfqs', 'vendor'])
            ->where('Kode_PO', $kode_po)
            ->first();
    
        // Jika PO tidak ditemukan, redirect dengan pesan error
        if (!$purchaseOrder) {
            return redirect()->route('Vendor.OrdersVendorPage')->with('error', 'Purchase Order not found.');
        }
    
        return view('Vendor.DetailPO', compact('purchaseOrder'));
    }

    

    



    // Mencetak Invoice
    public function cetakInvoice($kode_po)
    {
        $purchaseOrder = PurchaseOrder::with(['details', 'details.masterBarang'])->where('Kode_PO', $kode_po)->first();

        if (!$purchaseOrder) {
            abort(404, 'Purchase Order tidak ditemukan');
        }

        // Generate PDF menggunakan view
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('PDF.VendorInvoice', compact('purchaseOrder'));

        // Nama file PDF yang akan diunduh
        $filename = 'Invoice_' . $purchaseOrder->Kode_PO . '_' . date('m_Y') . '.pdf';

        return $pdf->download($filename); // Stream PDF ke browser
    }


    
    public function savePenawaran(Request $request)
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

                Log::info('RFQ detail saved', [
                    'Kode_RFQ' => $detail->Kode_RFQ,
                    'Kode_Barang' => $detail->Kode_Barang,
                    'Harga_Barang' => $detail->Harga_Barang,
                    'Total_Harga' => $detail->Total_Harga
                ]);
            }

            return redirect()->route('Vendor.DetailRFQ', ['kodeRFQ' => $penawaran->Kode_RFQ])
            ->with('success', 'Penawaran Anda berhasil dikirim!');

        } catch (\Exception $e) {
            // Log the error message
            Log::error('Failed to save Penawaran', [
                'error' => $e->getMessage(),
                'stack' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return redirect()->route('Vendor.DetailRFQ', ['kodeRFQ' => $request->Kode_RFQ])
            ->with('error', 'Terjadi kesalahan saat mengirim Penawaran. Silakan coba lagi.');

        }
    }

    public function ComplaintPage(Request $request) {
        // Mendapatkan Kode_Vendor dari session atau autentikasi
        $kodeVendor = Session::get(key: 'vendor.Kode_Vendor');


        // Ambil keluhan yang terkait dengan Kode_PO yang ada pada PurchaseOrder yang memiliki Kode_Vendor yang sama
        $complaintLogs = DB::table('complaint_log')
            ->join('purchase_order', 'complaint_log.Kode_PO', '=', 'purchase_order.Kode_PO')
            ->where('purchase_order.Kode_Vendor', $kodeVendor)  // Memfilter berdasarkan Kode_Vendor
            ->select('complaint_log.*', 'purchase_order.Kode_Vendor')
            ->orderBy('complaint_log.Tanggal_Keluhan', 'desc')
            ->paginate(5);
    
        return view('Vendor.ComplaintPage', compact('complaintLogs'));
    }
    

    public function DetailComplaint($Kode_Complaint)
    {
         // Ambil semua data complaint dengan pagination
         $complaint = DB::table('complaint_log')->where('Kode_Complaint_Log', $Kode_Complaint)->first();

         // Decode the JSON encoded 'Bukti' field
        $buktiPaths = json_decode($complaint->Bukti, true);
        // Kirim data ke view
        return view('Vendor.DetailComplaint', compact('complaint','buktiPaths'));
    }



    // public function acceptComplaint(Request $request, $kode_po)
    // {
    //     $complaint = Complaint::where('Kode_PO', $kode_po)->first();

    //     if (!$complaint) {
    //         return response()->json(['success' => false, 'message' => 'Keluhan tidak ditemukan.']);
    //     }

    //     // Update status dan simpan tindak lanjut
    //     $complaint->update([
    //         'Status_Keluhan' => 'Dalam Proses',
    //         'Tindak_Lanjut' => $request->tindak_lanjut, // Data dari SweetAlert
    //     ]);

    //     return response()->json(['success' => true, 'message' => 'Keluhan diterima.']);
    // }

    public function acceptComplaint(Request $request, $kode_po)
    {
        // Find the complaint based on Kode_PO
        $complaint = Complaint::where('Kode_PO', $kode_po)->first();

        // Check if the complaint exists
        if (!$complaint) {
            return response()->json(['success' => false, 'message' => 'Keluhan tidak ditemukan.']);
        }

        // Update the complaint status and save the follow-up plan
        $complaint->update([
            'Status_Keluhan' => 'Dalam Proses',  // Update status to 'In Process'
            'Tindak_Lanjut' => $request->tindak_lanjut,  // Save the follow-up plan
        ]);

        // Return success message
        return response()->json(['success' => true, 'message' => 'Keluhan diterima dan tindak lanjut tersimpan.']);
    }


    public function rejectComplaint($kode_po)
    {
        $complaint = Complaint::where('Kode_PO', $kode_po)->first();

        if (!$complaint) {
            return response()->json(['success' => false, 'message' => 'Keluhan tidak ditemukan.']);
        }

        // Update status menjadi ditolak
        $complaint->update([
            'Status_Keluhan' => 'Ditolak',
        ]);

        return response()->json(['success' => true, 'message' => 'Keluhan ditolak.']);
    }


    public function cetakSuratJalan($Kode_PO)
    {
        try {
            // Ambil data PO
            $purchaseOrder = PurchaseOrder::where('Kode_PO', $Kode_PO)->first();

            if (!$purchaseOrder) {
                return response()->json(["error" => "Pesanan tidak ditemukan."], 404);
            }

            // Cek apakah status sudah "Dalam Pengiriman"
            if ($purchaseOrder->Status_PO === 'Dalam Pengiriman') {
                return response()->json(["info" => "Pesanan ini sudah dalam proses pengiriman."], 200);
            }

            // Update status PO
            $purchaseOrder->Status_PO = 'Dalam Pengiriman';
            $purchaseOrder->save();

             // Kirim Notifikasi Email
            Mail::to('rafaelbani03@gmail.com')->send(new StatusPengirimanMail($purchaseOrder));

            return response()->json(["success" => "Status pesanan berhasil diperbarui menjadi 'Dalam Pengiriman'."], 200);
        } catch (\Exception $e) {
            return response()->json(["error" => "Terjadi kesalahan."], 500);
        }
    }
 
}
