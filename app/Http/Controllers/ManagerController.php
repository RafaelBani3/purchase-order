<?php

namespace App\Http\Controllers;

use App\Mail\VendorNotificationMail;
use App\Models\Budget;
use App\Models\HistoryMaintenance;
use App\Models\Kategori;
use App\Models\Kelola_Asset;
use App\Models\Maintenance;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetails;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestDetail;
use App\Models\RFQ;
use App\Models\RFQNegotiation;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade as PDF;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;

class ManagerController extends Controller
{
    // Mengarahkan dan Menampilkan Halaman Dashboard Mnager berserta isi kontennya
    public function DashboardManagerPage()
    {
        // Log informasi akses pengguna
        Log::info('User accessed Manager dashboard: ' . Auth::user()->Email_Karyawan);
    
        // Menghitung jumlah PR yang Pending
        $pendingPRCount = PurchaseRequest::where('Status_PR', 'Menunggu Approval')->count();
    
        // Menghitung jumlah PO yang Pending
        $pendingPOCount = PurchaseOrder::where('Status_PO', 'Menunggu Approval')->count();
    
        // Menghitung total pengeluaran dari Grand Total PO yang berstatus 'Selesai'
        $totalExpenditure = PurchaseOrder::where('Status_PO', 'Selesai')->sum('Grand_Total');
        
        // Menghitung jumlah aset yang Aktif
        $activeAssetsCount = Kelola_Asset::where('Status_Asset', 'Aktif')->count();


        // Mengirim data ke view
        return view('Manager.DashboardManager', [
            'pendingPRCount' => $pendingPRCount,
            'pendingPOCount' => $pendingPOCount,
            'totalExpenditure' => $totalExpenditure,
            'activeAssetsCount' => $activeAssetsCount,
        ]);
    }

    // Mengarahakan dan Menampilkan Halaman PR Approval
    public function PRApprovalPage(){
        $pendingPR = PurchaseRequest::where('Status_PR', 'Menunggu Approval')
            ->get();

        return view('Manager.PRApproval', compact('pendingPR'));
    }

    // Mengarahkan dan Menampilkan Halaman Detail PR Yang hendak di Approval
    public function DetailPRApprovalPage($id){
        $request = PurchaseRequest::where('Kode_PR', $id)->first();
        
        $items = PurchaseRequestDetail::where('Kode_PR', $id)->get();

        return view('Manager.DetailPRApproval', compact('request','items'));
    }

    // Method untuk Approve PR
    public function PRapproved($id)
    {
        $request = PurchaseRequest::where('Kode_PR', $id)->first();

        if (!$request) {
            return redirect()->back()->with('error', 'Purchase Request tidak ditemukan.');
        }

        $request->Status_PR = 'Disetujui';
        $request->Tanggal_Persetujuan = now();
        $request->Diproses_Oleh = Auth::user()->Nama_Karyawan;
        $request->save();

        return redirect()->route('Manager.PRApprovalPage')->with('success', 'Purchase Request telah disetujui.');
    }

    public function PRreject(Request $request, $id)
    {
        $pr = PurchaseRequest::where('Kode_PR', $id)->first();

        if (!$pr) {
            return redirect()->back()->with('error', 'Purchase Request tidak ditemukan.');
        }

        $pr->Status_PR = 'Ditolak';
        $pr->Tanggal_Persetujuan = now();
        $pr->Diproses_Oleh = Auth::user()->Nama_Karyawan; 
        $pr->Catatan = $request->reason; 

        $pr->save();

        return redirect()->route('Manager.PRApprovalPage')->with('success', 'Purchase Request telah ditolak.');
    }


    // Mengarahakan dan Menampilkan Halaman PR Approval
    public function POApprovalPage(){
        $pendingPO = PurchaseOrder::where('Status_PO', 'Menunggu Approval')
            ->get();

        return view('Manager.POApproval', compact('pendingPO'));
    }


    public function DetailPOApprovalPage($id){
        // Ambil data Purchase Order berdasarkan Kode_PO
        $request = PurchaseOrder::where('Kode_PO', $id)->first();
    
        // Ambil detail item berdasarkan Kode_PO
        $items = PurchaseOrderDetails::where('Kode_PO', $id)->get();
    
        // Ambil data Karyawan berdasarkan Kode_Karyawan dari Purchase Order
        $karyawan = User::where('Kode_Karyawan', $request->Kode_Karyawan)->first();
    
        // Ambil Budget berdasarkan Budget_ID di tabel users (karyawan)
        $budgetAmount = 0;
        $budgetDepartment = 'Unknown';
        $budgetUsagePercentage = 0; // Default persentase 0%
    
        if ($karyawan && $karyawan->Budget_ID) {
            $budget = Budget::where('Kode_Budget_Departement', $karyawan->Budget_ID)->first();
            if ($budget) {
                $budgetAmount = $budget->Budget_Amount;
                $budgetDepartment = $budget->Nama_Department;
    
                // Hitung persentase budget yang akan terpakai
                if ($budgetAmount > 0) {
                    $budgetUsagePercentage = ($request->Grand_Total / $budgetAmount) * 100;
                }
            }
        }
        $po = PurchaseOrder::with(['items', 'purchaseRequest.rfqs', 'vendor'])
        ->where('Kode_PO', $id)
        ->first();

        $Kode_PR = $po->Kode_PR;

            // Ambil data RFQ Negotiation berdasarkan Kode_PR yang ada di PO
            $rfqNegotiations = RFQNegotiation::where('Kode_PR', $Kode_PR)
            ->where('Kode_Vendor', $po->vendor->Kode_Vendor)  
            ->with('vendor')  
            ->get();
    
        return view('Manager.DetailPOApproval', compact('request', 'items', 'budgetDepartment', 'budgetAmount', 'budgetUsagePercentage','rfqNegotiations'));
    }
    
    
    


    // Untuk Approves PO
    // public function POapproved($id)
    // {
    //     $purchaseOrder = PurchaseOrder::where('Kode_PO', $id)->first();
    
    //     if (!$purchaseOrder) {
    //         return redirect()->back()->with('error', 'Purchase Order tidak ditemukan.');
    //     }

    //     $purchaseOrder->Status_PO = 'DiProses';
    //     $purchaseOrder->Tanggal_Persetujuan = now();
    //     $purchaseOrder->Diproses_Oleh = Auth::user()->Nama_Karyawan;
    //     $purchaseOrder->save();
    
    //     $rfq = RFQ::where('Kode_PR', $purchaseOrder->Kode_PR)->first();
    //     if ($rfq) {
    //         $rfq->Status_RFQ = 'On Process';
    //         $rfq->save();
    //     }

    //     $purchaseRequest = PurchaseRequest::where('Kode_PR', $purchaseOrder->Kode_PR)->first();

    //     if ($purchaseRequest) {
    //         $purchaseRequest->Status_PR = 'DiProses';
    //         $purchaseRequest->save();
    //     }

    //     $rfqVendors = DB::table('rfq_vendor')
    //     ->where('Kode_PR', $purchaseOrder->Kode_PR)
    //     ->update(['Status_RFQ_Vendor' => 'On Process']);

        
    //     return redirect()->route('Manager.POApprovalPage')->with('success', 'Purchase Order telah disetujui dan RFQ status diubah ke Accepted.');
    // }


    public function POapproved($id)
    {
        try {
            $purchaseOrder = PurchaseOrder::where('Kode_PO', $id)->with('items')->first();
    
            if (!$purchaseOrder) {
                return redirect()->back()->with('error', 'Purchase Order tidak ditemukan.');
            }
    
            // Update Status PO
            $purchaseOrder->Status_PO = 'DiProses';
            $purchaseOrder->Tanggal_Persetujuan = now();
            $purchaseOrder->Diproses_Oleh = Auth::user()->Nama_Karyawan;
            $purchaseOrder->save();
    
            // Update Status RFQ
            $rfq = RFQ::where('Kode_PR', $purchaseOrder->Kode_PR)->first();
            if ($rfq) {
                $rfq->Status_RFQ = 'On Process';
                $rfq->save();
            }
    
            // Update Status PR
            $purchaseRequest = PurchaseRequest::where('Kode_PR', $purchaseOrder->Kode_PR)->first();
            if ($purchaseRequest) {
                $purchaseRequest->Status_PR = 'DiProses';
                $purchaseRequest->save();
            }
    
            // Update Status RFQ Vendor
            DB::table('rfq_vendor')
                ->where('Kode_PR', $purchaseOrder->Kode_PR)
                ->update(['Status_RFQ_Vendor' => 'On Process']);
    
            // === 1. Kirim Notifikasi WhatsApp ===
            $itemsList = "";
            foreach ($purchaseOrder->items as $item) {
                $itemsList .= "📦 *Nama Barang:* {$item->Nama_Barang}\n"
                            . "🔢 *Jumlah:* {$item->Jumlah_Barang}\n"
                            . "💰 *Harga:* Rp " . number_format($item->Harga_Barang, 0, ',', '.') . "\n\n";
            }
    
            $message = "✅ *Purchase Order Disetujui!* ✅\n\n"
                . "🆔 *Kode PO:* {$purchaseOrder->Kode_PO}\n"
                . "🏢 *Vendor:* {$purchaseOrder->Kode_Vendor}\n"
                . "📂 *Departement:* " . ($purchaseRequest ? $purchaseRequest->Departement : '-') . "\n"
                . "📌 *Tujuan PR:* " . ($purchaseRequest ? $purchaseRequest->Tujuan_PR : '-') . "\n"
                . "👤 *Disetujui Oleh:* " . Auth::user()->Nama_Karyawan . "\n"
                . "⏳ *Status:* DiProses\n\n"
                . "📦 *Barang yang Dipesan:*\n"
                . "$itemsList"
                . "💵 *Grand Total:* Rp " . number_format($purchaseOrder->Grand_Total, 0, ',', '.') . "\n\n"
                . "🔗 *Detail PO:* " . url("/Admin/FormPO/{$purchaseOrder->Project_Name}/{$purchaseOrder->Kode_PO}/" . now()->format('n') . "/" . now()->year) . "\n\n"
                . "Terima kasih.";
    
            $whatsappService = new WhatsAppService();
            $whatsappService->sendMessage(env('ADMIN_WHATSAPP_NUMBER'), $message);
    
            // === 2. Kirim Email ke Vendor ===
        $vendorEmail = 'rafaelbani03@gmail.com'; 

        try {
            Mail::to($vendorEmail)->send(new VendorNotificationMail($purchaseOrder));
            Log::info("Email berhasil dikirim ke: " . $vendorEmail . " untuk PO: " . $purchaseOrder->Kode_PO);
        } catch (\Exception $e) {
            Log::error("Gagal mengirim email ke: " . $vendorEmail . " untuk PO: " . $purchaseOrder->Kode_PO . ". Error: " . $e->getMessage());
        }

         // === 3. Mengurangi Budget Departemen ===
         $karyawan = User::where('Kode_Karyawan', $purchaseOrder->Kode_Karyawan)->first();
         if ($karyawan && $karyawan->Budget_ID) {
             $budget = Budget::where('Kode_Budget_Departement', $karyawan->Budget_ID)->first();
             if ($budget) {
                 $budgetAmount = $budget->Budget_Amount;
 
                 // Kurangi Budget_Amount sesuai dengan Grand Total PO
                 if ($budgetAmount >= $purchaseOrder->Grand_Total) {
                     $budget->Budget_Amount -= $purchaseOrder->Grand_Total;
                     $budget->Used_Amount += $purchaseOrder->Grand_Total;
                     $budget->save();
 
                     // Log perubahan budget
                     Log::info("Budget Departemen " . $budget->Nama_Department . " berhasil dikurangi sebesar Rp " . number_format($purchaseOrder->Grand_Total, 0, ',', '.') . ". Sisa budget: Rp " . number_format($budget->Budget_Amount, 0, ',', '.'));
                 } else {
                     // Jika budget tidak mencukupi
                     return redirect()->back()->with('error', 'Budget tidak mencukupi untuk melakukan proses PO.');
                 }
             }
         }
    
            return redirect()->route('Manager.POApprovalPage')
                ->with('success', 'Purchase Order telah disetujui dan RFQ status diubah ke On Process.');
    
        } catch (\Exception $e) {
            Log::error("Terjadi kesalahan dalam menyetujui PO: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }
    
    
    // Method untuk Reject PO
    public function POreject(Request $request, $id)
    {
        $pr = PurchaseOrder::where('Kode_PO', $id)->first();

        if (!$pr) {
            return redirect()->back()->with('error', 'Purchase Order tidak ditemukan.');
        }

        $pr->Status_PO = 'Ditolak';
        $pr->Tanggal_Persetujuan = now(); 
        $pr->Diproses_Oleh = Auth::user()->Nama_Karyawan; 
        $pr->Catatan = $request->reason; 

        $pr->save();

        return redirect()->route('Manager.POApprovalPage')->with('success', 'Purchase Orders telah ditolak.');
    }


    public function RFQPage()
    {
        $rfqs = RFQ::with('rfqDetails')->get();

        return view('Manager.RFQApproval', compact('rfqs'));
    }

    public function LaporanPO(){
        $purchaseOrderPagenation= PurchaseOrder::paginate(5);
        $purchaseOrderData = PurchaseOrder::all(); 
        $user = Auth::user();

        return view('Manager.LaporanPOPage',compact('purchaseOrderData','purchaseOrderPagenation'));
    }

   

    public function showDetail($Kode_PO)
    {
        // Ambil data PO berdasarkan Kode_PO
        $po = PurchaseOrder::with(['vendor', 'items', 'purchaseRequest.dataKaryawan'])->where('Kode_PO', $Kode_PO)->first();

        // Cek apakah PO ditemukan
        if (!$po) {
            return redirect()->back()->with('error', 'Purchase Order not found.');
        }

        // Ambil data asset terkait dengan PO
        $asset = Kelola_Asset::where('Kode_PO', $Kode_PO)->first();

        // Jika asset tidak ditemukan, bisa diberi penanganan tambahan
        if (!$asset) {
            return redirect()->back()->with('error', 'Asset terkait tidak ditemukan.');
        }

        // Kirim data ke view DetailPOManager
        return view('Manager.DetailPOManager', compact('po', 'asset'));

    }

    public function SearchDataLaporanPO(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');
        $project = $request->input('project');
        $department = $request->input('department');
        $status = $request->input('status');
    
        // Mulai query dengan tabel purchase_order
        $query = DB::table('purchase_order');
    
        // Tambahkan filter jika parameter diberikan
        if ($month) {
            $query->whereMonth('created_at', $month);
        }
    
        if ($year) {
            $query->whereYear('created_at', $year);
        }
    
        if ($project) {
            $query->where('Project_Name', $project);
        }
    
        if ($department) {
            $query->where('Departement', $department);
        }
    
        if ($status) {
            $query->where('Status_PO', $status);
        }
    
        // Eksekusi query dan ambil hasil
        $purchaseOrders = $query->get();
    
        // Return view dengan data hasil query
        return view('Manager.LaporanPOPage', compact('purchaseOrders'));
    }
    
    public function exportToExcel(Request $request)
    {
        // Ambil filter dari request
        $month = $request->input('month');
        $year = $request->input('year');
        $project = $request->input('project');
        $department = $request->input('department');
    
        // Validasi jika data filter kosong, beri nilai default
        $query = PurchaseOrder::query();
    
        if ($month) {
            $query->whereMonth('created_at', $month);
        }
    
        if ($year) {
            $query->whereYear('created_at', $year);
        }
    
        if ($project) {
            $query->where('Project_Name', 'like', "%{$project}%");
        }
    
        if ($department) {
            $query->where('Departement', 'like', "%{$department}%");
        }
    
        // Fetch the filtered Purchase Orders along with related PO details
        $purchaseOrders = $query->with('items', 'vendor', 'assets')->get();
    
        // Create a new spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Purchase Orders and Details');
    
        // Add headers to the sheet for PO
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Barang');
        $sheet->setCellValue('C1', 'Deskripsi Barang');
        $sheet->setCellValue('D1', 'Jumlah Barang');
        $sheet->setCellValue('E1', 'Purchase Date');
        $sheet->setCellValue('F1', 'Vendor');
        $sheet->setCellValue('G1', 'Invoice Number');
        $sheet->setCellValue('H1', 'PO Number');
        $sheet->setCellValue('I1', 'Entity');
        $sheet->setCellValue('J1', 'Harga Barang');
    
        // Style untuk header (bold dan background warna)
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D3D3D3']
            ],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);
    
        // Add data rows to the sheet
        $row = 2;
        $number = 1; // Inisialisasi nomor urut
        foreach ($purchaseOrders as $po) {
            $sheet->setCellValue('H' . $row, $po->Kode_PO);
            $sheet->setCellValue('I' . $row, $po->Project_Name);
            $sheet->setCellValue('F' . $row, optional($po->vendor)->Nama_Vendor);
            $sheet->setCellValue('E' . $row, Carbon::parse($po->Tanggal_PO_Dibuat)->translatedFormat('d F Y'));
    
            foreach ($po->items as $detail) {
                // Isi data untuk setiap item
                $sheet->setCellValue('A' . $row, $number); // Nomor urut
                $sheet->setCellValue('B' . $row, $detail->Nama_Barang);
                $sheet->setCellValue('C' . $row, $detail->Deskripsi_Barang);
                $sheet->setCellValue('D' . $row, $detail->Jumlah_Barang);
    
                foreach ($po->assets as $asset) {
                    $sheet->setCellValue('G' . $row, $asset->No_Invoice);
                    $sheet->setCellValue('J' . $row, $asset->Harga_Barang);
                }
    
                $row++;
                $number++;
            }
    
            // Tambahkan baris kosong untuk memisahkan PO
            $row++;
        }
    
        // Atur lebar kolom agar otomatis
        foreach (range('A', 'J') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
    
        // Write the file to a PHP output stream and send the file to the browser
        $writer = new Xlsx($spreadsheet);
    
        // Set the correct headers for the file download
        $filename = 'PO_Data_with_Details_' . now()->format('Ymd_His') . '.xlsx';
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment;filename="' . $filename . '"',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }   

    public function exportPOPDF(Request $request)
{
    $month = $request->input('month');
    $year = $request->input('year');
    $project = $request->input('project');
    $department = $request->input('department');
    $status = $request->input('status');

    $query = PurchaseOrder::query()
        ->with(['items', 'vendor']) // Pastikan relasi sudah dibuat di model
        ->when($month, fn($q) => $q->whereMonth('Tanggal_PO_Dibuat', $month))
        ->when($year, fn($q) => $q->whereYear('Tanggal_PO_Dibuat', $year))
        ->when($project, fn($q) => $q->where('Project_Name', $project))
        ->when($department, fn($q) => $q->where('Departement', $department))
        ->when($status, fn($q) => $q->where('Status_PO', $status))
        ->get();

    if ($query->isEmpty()) {
        return back()->with('error', 'No data found for the selected criteria.');
    }

    // Format Data untuk PDF
    $formattedData = $query->flatMap(function ($po) {
        return $po->items->map(function ($item) use ($po) {
            // Ambil No Invoice dari tabel Asset berdasarkan Kode_PO
            $noInvoice = Kelola_Asset::where('Kode_PO', $po->Kode_PO)->value('No_Invoice') ?? '-';

            return [
                'Kode_PO'       => $po->Kode_PO,
                'Project_Name'  => $po->Project_Name,
                'Departement'   => $po->Departement,
                'Tanggal_PO'    => date('d F Y', strtotime($po->Tanggal_PO_Dibuat)),
                'Status_PO'     => $po->Status_PO,
                'Grand_Total'   => number_format($po->Grand_Total, 2, ',', '.'),
                'No_Invoice'    => $noInvoice, // Data dari tabel Asset
                'Nama_Barang'   => $item->Nama_Barang,
                'Jumlah_Barang' => $item->Jumlah_Barang,
                'Nama_Vendor'   => $po->vendor->Nama_Vendor ?? '-',
            ];
        });
    });

    // Generate PDF
    $pdf = FacadePdf::loadView('PDF.LaporanPO', compact('formattedData'));

    return $pdf->download('Purchase_Orders.pdf');
}

    



















    public function KaryawanPage()
    {
        $kodeKaryawan = User::generateKodeKaryawan();

        $karyawans = User::all(); // Ambil semua data karyawan
        return view('Manager.DataKaryawan', compact('karyawans','kodeKaryawan'));
    }

    public function saveKaryawan(Request $request)
    {
        try {
            // Validasi input
            $validatedData = $request->validate([
                'Nama_Karyawan' => 'required|string|max:255',
                'email_karyawan' => 'required|email|unique:datakaryawan,Email_Karyawan',
                'password' => 'required|string|min:8',
                'no_telepon' => 'required|string|max:15',
                'Departement' => 'required|string|max:100',
                'tanggal_masuk' => 'required|date',
                'alamat' => 'required|string|max:255',
                'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
                'status_karyawan' => 'required|in:Aktif,Non-Aktif',
                'Tanggal_Lahir' => 'nullable|date',
                'Jabatan' => 'nullable|string|max:255',
                'role' => 'required|string|max:50', // Tambahkan validasi untuk role
            ]);
    
            // Generate Kode Karyawan
            $kodeKaryawan = User::generateKodeKaryawan();
    
            // Generate Kode Budget
            $kodeBudget = User::generateKodeBudget($validatedData['Departement']);
    
            // Buat instance User baru
            $user = new User([
                'Kode_Karyawan' => $kodeKaryawan,
                'Nama_Karyawan' => $validatedData['Nama_Karyawan'],
                'Email_Karyawan' => $validatedData['email_karyawan'],
                'Password' => bcrypt($validatedData['password']),
                'No_Telepon' => $validatedData['no_telepon'],
                'Departement' => $validatedData['Departement'],
                'Tanggal_Masuk' => $validatedData['tanggal_masuk'],
                'Alamat' => $validatedData['alamat'],
                'Jenis_Kelamin' => $validatedData['jenis_kelamin'],
                'Status_Karyawan' => $validatedData['status_karyawan'],
                'Role' => $validatedData['role'],
                'Tanggal_Lahir' => $validatedData['Tanggal_Lahir'] ?? null,
                'Jabatan' => $validatedData['Jabatan'] ?? null,
                'Budget_ID' => $kodeBudget, // Assign kode budget langsung
            ]);
    
            // Simpan data ke database
            $user->save();
    
            // Redirect dengan pesan sukses
            return redirect()->back()->with('success', 'Karyawan berhasil ditambahkan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log pesan error validasi
            Log::error('Validation error: ' . $e->getMessage(), [
                'errors' => $e->errors(),
            ]);
    
            // Redirect kembali dengan pesan error
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            // Log pesan error umum
            Log::error('Error saving employee: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
    
            // Redirect kembali dengan pesan error
            return redirect()->back()->with('error', 'Gagal menambahkan karyawan. Silakan coba lagi.');
        }
    }

    public function EditKaryawan($id)
    {
        // Ambil data karyawan berdasarkan Kode_Karyawan
        $karyawan = User::where('Kode_Karyawan', $id)->first();

        // Jika data karyawan ditemukan, tampilkan halaman edit
        if ($karyawan) {
            return view('Manager.EditKaryawan', compact('karyawan'));
        }

        // Jika data karyawan tidak ditemukan, kembalikan 404
        return redirect()->route('Manager.DataKaryawan')->with('error', 'Karyawan tidak ditemukan');
    }

    public function UpdateKaryawan(Request $request, $id)
    {
        $karyawan = User::where('Kode_Karyawan', $id)->first();
    
        // Validasi input data
        $validated = $request->validate([
            'Nama_Karyawan' => 'required|string|max:255',
            'Email_Karyawan' => 'required|email|unique:datakaryawan,Email_Karyawan,' . $id . ',Kode_Karyawan', // Mengganti id dengan Kode_Karyawan
            'Password' => 'nullable|string|min:8',  
            'Alamat' => 'required|string|max:255',
            'No_Telepon' => 'required|string|max:20',
            'Tanggal_Lahir' => 'required|date',
            'Jenis_Kelamin' => 'required|in:Laki-Laki,Perempuan',
            'Departement' => 'required|string|max:255',
            'Jabatan' => 'required|string|max:255',
            'Tanggal_Masuk' => 'required|date',
            'Status_Karyawan' => 'required|in:Aktif,Non-Aktif',
            'Role' => 'required|in:Admin,Manager,Employee',
            'Budget_ID' => 'nullable|string',
        ]);
    
        // Cek apakah password diubah atau tidak
        if (!$request->filled('Password')) {
            // Jika tidak ada password yang diisi, set password default
            $validated['Password'] = bcrypt('karyawan123');
        } else {
            // Jika password diisi, maka hash password baru
            $validated['Password'] = bcrypt($request->Password);
        }
    
        // Update data karyawan
        $karyawan->update($validated);
    
        return redirect()->route('Manager.DataKaryawan')->with('success', 'Data karyawan berhasil diperbarui.');
    }



    // PROFILE SETTING
    public function ProfilePage(){
        return view('Manager.ManagerProfilePage');
    }

    public function updateProfileManager(Request $request)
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

    public function resetPasswordManager(Request $request)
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

    

    // APPROVAL HANCURKAN ASSET

    public function ApprovalAsset()
    {
        // Ambil data asset dengan Status_Asset = "Menunggu Approval"
        $assets = Kelola_Asset::where('Status_Asset', 'Menunggu Approval')->paginate(10);


        // Tampilkan data ke view
        return view('Manager.AssetApproval', compact('assets'));
    }

    // Approve
    public function approveAsset($kodeAsset)
    {
        try {
            Log::info("Starting asset approval process for asset code: {$kodeAsset}");

            $asset = Kelola_Asset::where('Kode_Asset', $kodeAsset)->first();
            if (!$asset) {
                Log::error("Asset approval failed: Asset with code {$kodeAsset} not found.");
                return response()->json(['error' => 'Asset not found.'], 404);
            }
            $asset->update(['Status_Asset' => 'Dihancurkan']);
            Log::info("Asset status updated to 'Dihancurkan' for asset code: {$kodeAsset}");

            $maintenance = Maintenance::where('Kode_Asset', $kodeAsset)->latest()->first();
            if (!$maintenance) {
                Log::warning("No maintenance record found for asset code: {$kodeAsset}");
                return response()->json(['error' => 'Maintenance record not found.'], 404);
            }
            $maintenance->update(['Status_Maintenance' => 'Requires Evidence']);
            Log::info("Maintenance status updated to 'Requires Evidence' for asset code: {$kodeAsset}");

            $history = HistoryMaintenance::where('Kode_Asset', $kodeAsset)->latest()->first();
            if ($history) {
                $history->update([
                    'Status_Approval' => 'Disetujui',
                    'Approval_By' => Auth::user()->Nama_Karyawan,
                    'updated_at' => now(),
                ]);
                Log::info("HistoryMaintenance updated: Asset {$kodeAsset} approved by " . Auth::user()->Nama_Karyawan);
            } else {
                Log::warning("No HistoryMaintenance record found for asset code: {$kodeAsset}");
                return response()->json(['error' => 'History record not found.'], 404);
            }

            Log::info("Asset approval process completed successfully for asset code: {$kodeAsset}");

            return response()->json(['success' => 'Asset successfully approved.']);
        } catch (\Exception $e) {
            Log::error("Error during asset approval for asset code: {$kodeAsset}. Error: " . $e->getMessage());
            return response()->json(['error' => 'An error occurred during asset approval.'], 500);
        }
    }


    // Reject an asset.

    public function rejectAsset(Request $request, $kodeAsset)
    {
        $asset = Kelola_Asset::find($kodeAsset);
    
        if (!$asset) {
            return redirect()->back()->with('error', 'Asset not found.');
        }
    
        // Update Maintenance record with rejection note
        $maintenance = Maintenance::where('Kode_Asset', $kodeAsset)->latest()->first();
        if ($maintenance) {
            $maintenance->update(['Catatan' => $request->catatan]);
        }
    
        // ✅ Generate Kode_Maintenance_History otomatis
        $lastHistory = HistoryMaintenance::orderBy('Kode_Maintenance_History', 'desc')->first();
        $newKode = 'MH-' . str_pad(($lastHistory ? (intval(substr($lastHistory->Kode_Maintenance_History, 3)) + 1) : 1), 4, '0', STR_PAD_LEFT);
    
        // ✅ Simpan data ke HistoryMaintenance
        HistoryMaintenance::create([
            'Kode_Maintenance_History' => $newKode, // <-- Tambahkan field ini
            'Kode_Asset' => $kodeAsset,
            'Status_Approval' => 'Ditolak',
            'Approval_By' => Auth::user()->Nama_Karyawan, 
        ]);
    
        return redirect()->back()->with('success', 'Asset successfully rejected.');
    }
    

    // Vendor Management
    public function VendorPage(Request $request) {
        $query = Vendor::query();
    
        // Filter berdasarkan status jika ada
        if ($request->filled('status')) {
            $query->where('Status_Vendor', $request->status);
        }
    
        // Filter berdasarkan kategori jika ada
        if ($request->filled('category')) {
            $query->where('Kode_Kategori', $request->category);
        }
    
        // Ambil data vendor dengan pagination
        $vendors = $query->paginate(5); 
        $categories = Kategori::all(); 
    
        // Kembalikan view dengan data vendor dan kategori
        return view('Manager.VendorPage', compact('vendors', 'categories'));
    }
     

    public function SaveVendor(Request $request)
{
    try {
        // Validasi data yang diterima dari form
        $request->validate([
            'NPWP' => 'required|string|max:50',
            'Nama_Vendor' => 'required|string|max:255',
            'Alamat_Vendor' => 'required|string|max:500',
            'No_Telp_Vendor' => 'required|string|max:20',
            'Email_Vendor' => 'required|email|max:255',
            'PIC_Vendor' => 'required|string|max:255',
            'Status_Vendor' => 'required|in:Active,Not Active',
            'Kode_Kategori' => 'required|exists:kategori,Kode_Kategori', // Pastikan kategori valid
            'Dokumen_Vendor.*' => 'required|file|mimes:pdf,doc,docx,png,jpg|max:20048',
        ]);

        // Simpan data vendor ke database
        $vendor = new Vendor();
        $vendor->Kode_Vendor = Vendor::generateKodeVendor(); // Generate kode vendor
        $vendor->NPWP = $request->NPWP;
        $vendor->Nama_Vendor = $request->Nama_Vendor;
        $vendor->Alamat_Vendor = $request->Alamat_Vendor;
        $vendor->No_Telp_Vendor = $request->No_Telp_Vendor;
        $vendor->Email_Vendor = $request->Email_Vendor;
        $vendor->PIC_Vendor = $request->PIC_Vendor;
        $vendor->Status_Vendor = $request->Status_Vendor;
        $vendor->Kode_Kategori = $request->Kode_Kategori; // Menyimpan kategori yang dipilih

        // Generate password hash untuk password default
        $vendor->Password = Hash::make('Vendor123');
        $vendor->save();

        // Simpan dokumen jika ada
        if ($request->hasFile('Dokumen_Vendor')) {
            $uploadedFiles = [];
            $vendorFolder = 'Data Vendor/' . $vendor->Nama_Vendor;

            foreach ($request->file('Dokumen_Vendor') as $file) {
                // Buat folder berdasarkan nama vendor
                $folderPath = public_path($vendorFolder);

                if (!is_dir($folderPath)) {
                    mkdir($folderPath, 0775, true);
                }

                // Simpan file ke folder
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move($folderPath, $filename);

                // Tambahkan path file ke array
                $uploadedFiles[] = $vendorFolder . '/' . $filename;
            }

            // Simpan file paths sebagai JSON di database
            $vendor->Dokumen_Vendor = json_encode($uploadedFiles);
            $vendor->save();
        }

        // Log sukses
        Log::info('Vendor berhasil disimpan: ' . $vendor->Nama_Vendor);

        // Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Vendor berhasil ditambahkan.');
    } catch (\Exception $e) {
        // Log error
        Log::error('Terjadi kesalahan saat menyimpan vendor: ' . $e->getMessage());

        // Redirect dengan pesan error
        return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan vendor. Silakan coba lagi.');
    }
}


    // Buat Manggilnya
//         @foreach (json_decode($vendor->Dokumen_Vendor, true) as $filePath)
//     <a href="{{ url($filePath) }}" target="_blank">{{ basename($filePath) }}</a>
// @endforeach

    public function DetailsVendor($code)
    {
        // Cari vendor berdasarkan kode yang diberikan
        $vendor = Vendor::where('Kode_Vendor', $code)->first();

        if ($vendor) {
            // Mendekode Dokumen_Vendor dari JSON
            $documents = json_decode($vendor->Dokumen_Vendor, true) ?? [];

            return view('Manager.VendorDetail', compact('vendor','documents'));
        } else {
            return redirect()->route('Manager.VendorDetail')->with('error', 'Vendor not found');
        }
    }


    public function showBudgetForm()
    {
        $budgets = Budget::paginate(5);
        return view('Manager.BudgetPage', compact('budgets'));
    }

    public function SimpanBudget(Request $request)
    {
        $validatedData = $request->merge([
            'Budget_Amount' => str_replace(',', '', $request->Budget_Amount),
        ])->validate([
            'Department' => 'required',
            'Budget_Amount' => 'required|numeric|min:0',
        ]);

        try {
            $existingBudget = Budget::where('Departement', $validatedData['Department'])->first();

            if ($existingBudget) {
                // Jika request mengandung 'update', langsung update budget
                if ($request->has('update') && $request->update == true) {
                    $existingBudget->Budget_Amount = $validatedData['Budget_Amount'];
                    $existingBudget->save();

                    Log::info('Budget berhasil diperbarui', [
                        'Kode_Budget_Departement' => $existingBudget->Kode_Budget_Departement,
                        'Departement' => $existingBudget->Departement,
                        'Budget_Amount' => $existingBudget->Budget_Amount,
                    ]);

                    return response()->json(['status' => 'updated', 'message' => 'Budget berhasil diperbarui!']);
                }

                return response()->json([
                    'status' => 'exists',
                    'message' => "Department ini sudah memiliki anggaran sebesar Rp " . number_format($existingBudget->Budget_Amount, 0, ',', '.') . ". Apakah Anda ingin memperbaruinya?"
                ]);
            }

            // Simpan budget baru
            $budget = new Budget();
            $budget->Departement = $validatedData['Department'];
            $budget->Budget_Amount = $validatedData['Budget_Amount'];
            $budget->Used_Amount = 0;
            $budget->Kode_Budget_Departement = $budget->generateKodeBudget();
            $budget->save();

            Log::info('Budget berhasil disimpan', [
                'Kode_Budget_Departement' => $budget->Kode_Budget_Departement,
                'Departement' => $budget->Departement,
                'Budget_Amount' => $budget->Budget_Amount,
            ]);

            return response()->json(['status' => 'success', 'message' => 'Budget berhasil ditambahkan!']);
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan budget', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan saat menyimpan budget!']);
        }
    }

}
