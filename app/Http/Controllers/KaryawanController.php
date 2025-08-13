<?php

namespace App\Http\Controllers;

use App\Mail\PRSubmittedNotification;
use App\Models\Kategori;
use App\Models\MasterBarang;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetails;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PDF; 
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KaryawanController extends Controller
{
    // Mengarahkan dan Menampilkan Halaman Dashboard Karyawan berserta isi kontennya
    public function DashboardKaryawanPage(Request $request)
    {
        Log::info('User accessed Karyawan dashboard: ' . Auth::user()->Email_Karyawan);
    
        $kodeKaryawan = Auth::user()->Kode_Karyawan;
    
        // Total PR Diajukan (Total Purchase Requests)
        $totalPR = PurchaseRequest::count();
    
        // Total PR bulan lalu (Previous Month)
        $previousTotalPR = PurchaseRequest::whereYear('Tanggal_Dibuat', now()->subMonth()->year)
            ->whereMonth('Tanggal_Dibuat', now()->subMonth()->month)
            ->count();
    
        // Total PR Menunggu Persetujuan (Waiting for Approval)
        $prMenunggu = PurchaseRequest::where('Status_PR', 'Menunggu Approval')->count();
    
        // Average Approval Time (in days) for PR Menunggu Persetujuan
        $averageApprovalTime = PurchaseRequest::where('Status_PR', 'Menunggu Approval')
            ->avg(DB::raw('DATEDIFF(Tanggal_Persetujuan, Tanggal_Dibuat)'));
    
        // PR Disetujui (Approved)
        $prDisetujui = PurchaseRequest::where('Status_PR', 'DiSetujui')->count();
    
        // Total Cost for Approved PRs
        $totalApprovedCost = PurchaseOrderDetails::join('purchase_order', 'purchase_order_detail.Kode_PO', '=', 'purchase_order.Kode_PO')
            ->join('purchase_request', 'purchase_order.Kode_PR', '=', 'purchase_request.Kode_PR')
            ->where('purchase_request.Status_PR', 'DiSetujui')
            ->sum('purchase_order_detail.Total_Harga');
    
        // PR Ditolak (Rejected)
        $prDitolak = PurchaseRequest::where('Status_PR', 'Ditolak')->count();
    
        // Reasons for Rejection (if available)
        $rejectionReasons = PurchaseRequest::where('Status_PR', 'Ditolak')
            ->pluck('Catatan')
            ->toArray();
    
        // Periode untuk grafik (bisa dikendalikan melalui query parameter)
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());
    
        // Hitung jumlah PR disetujui dan ditolak dalam periode tertentu
        $approvedCount = PurchaseRequest::where('Status_PR', 'DiSetujui')
            ->whereBetween('Tanggal_Dibuat', [$startDate, $endDate])
            ->count();
    
        $rejectedCount = PurchaseRequest::where('Status_PR', 'Ditolak')
            ->whereBetween('Tanggal_Dibuat', [$startDate, $endDate])
            ->count();
    
        // Query untuk mendapatkan jumlah PR berdasarkan bulan, status, dan tahun
        $prPerMonth = PurchaseRequest::select(
            DB::raw('YEAR(Tanggal_Dibuat) as year'),
            DB::raw('MONTH(Tanggal_Dibuat) as month'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN Status_PR = "Ditolak" THEN 1 ELSE 0 END) as ditolak'),
            DB::raw('SUM(CASE WHEN Status_PR = "DiSetujui" THEN 1 ELSE 0 END) as disetujui')
        )
            ->whereBetween('Tanggal_Dibuat', [$startDate, $endDate])
            ->groupBy(DB::raw('YEAR(Tanggal_Dibuat), MONTH(Tanggal_Dibuat)'))
            ->orderBy(DB::raw('YEAR(Tanggal_Dibuat), MONTH(Tanggal_Dibuat)'))
            ->get();
    
        // Notifikasi PR Disetujui dan Ditolak
        $notifications = PurchaseRequest::whereIn('Status_PR', ['DiSetujui', 'Ditolak'])
            ->whereBetween('Tanggal_Dibuat', [$startDate, $endDate])
            ->orderByDesc('updated_at')
            ->get();
    
        // Riwayat PR (Purchase Request History)
        $prHistory = PurchaseRequest::where('Kode_Karyawan', $kodeKaryawan)
            ->select('Kode_PR', 'Tanggal_Dibuat', 'Status_PR')
            ->orderByDesc('Tanggal_Dibuat')
            ->get();
    
        // Prepare data to pass to the view
        return view('Karyawan.DashboardKaryawan', [
            'totalPR' => $totalPR,
            'prMenunggu' => $prMenunggu,
            'averageApprovalTime' => $averageApprovalTime,
            'prDisetujui' => $prDisetujui,
            'totalApprovedCost' => $totalApprovedCost,
            'prDitolak' => $prDitolak,
            'rejectionReasons' => $rejectionReasons,
            'kodeKaryawan' => $kodeKaryawan,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'startDate' => $startDate,
            'previousTotalPR' => $previousTotalPR,
            'prPerMonth' => $prPerMonth, // Data per bulan
            'endDate' => $endDate,
            'notifications' => $notifications, // Data notifikasi
            'prHistory' => $prHistory // Riwayat PR
        ]);
    }
    
    // Menampilkan Halaman Purchase Request
    public function PRPage(Request $request)
    {
        $UserLogin = Auth::user();
        $UserDepartement = $UserLogin->Departement;

        // Paginate the pending PRs (using paginate instead of get)
        $pendingPR = PurchaseRequest::join('datakaryawan', 'purchase_request.Kode_Karyawan', '=', 'datakaryawan.Kode_Karyawan')
            ->where('purchase_request.Status_PR', 'Menunggu Approval')
            ->where('datakaryawan.Departement', $UserDepartement)
            ->paginate(10);  // Add pagination (adjust the number 10 to whatever page size you want)

        // Get processed PRs
        $processedPRs = PurchaseRequest::join('datakaryawan', 'purchase_request.Kode_Karyawan', '=', 'datakaryawan.Kode_Karyawan')
            ->where('datakaryawan.Departement', $UserDepartement)
            ->whereIn('purchase_request.Status_PR', ['DiSetujui', 'Pending', 'DiProses', 'Selesai', 'Ditolak']);

        // Filter by Status_PR
        if ($request->filled('Status_PR')) {
            $processedPRs->where('purchase_request.Status_PR', $request->Status_PR);
        }

        // Filter by Month
        if ($request->filled('month')) {
            $processedPRs->whereMonth('purchase_request.created_at', $request->month);
        }

        // Filter by Year
        if ($request->filled('year')) {
            $processedPRs->whereYear('purchase_request.created_at', $request->year);
        }

        // Paginate processed PRs as well if needed
        $processedPRs = $processedPRs->paginate(10);

        return view('Karyawan.PRPage', compact('pendingPR', 'processedPRs'));
    }



    public function FormPRPage(Request $request){
        $master_barang = MasterBarang::all();
        $karyawan = Auth::user();
        $kategori = Kategori::all();

        return view('Karyawan.FormPR', compact('master_barang','karyawan','kategori'));
    }

    public function generateKodePR()
    {
        $month = Carbon::now()->format('m');
        $year = Carbon::now()->format('Y');
    
        $romanMonths = [
            '01' => 'I', '02' => 'II', '03' => 'III', '04' => 'IV', '05' => 'V',
            '06' => 'VI', '07' => 'VII', '08' => 'VIII', '09' => 'IX',
            '10' => 'X', '11' => 'XI', '12' => 'XII'
        ];
        $monthRoman = $romanMonths[$month];
    
        $latestPRCount = PurchaseRequest::whereYear('Tanggal_Dibuat', $year)
            ->whereMonth('Tanggal_Dibuat', $month)
            ->count() + 1;
    
        $formattedPRNumber = str_pad($latestPRCount, 3, '0', STR_PAD_LEFT);
    
        return "PR-{$formattedPRNumber}-{$monthRoman}-{$year}";
    }

    public function generateKodeItem()
    {
        $prefix = 'Item-';
        $year = Carbon::now()->year; 
        $increment = 1;

        $kodeItem = $prefix . $year . '-' . str_pad($increment, 4, '0', STR_PAD_LEFT);

        while (PurchaseRequestDetail::where('Kode_Item_PR', $kodeItem)->exists()) {
            $increment++; 
            $kodeItem = $prefix . $year . '-' . str_pad($increment, 4, '0', STR_PAD_LEFT);
        }

        return $kodeItem; 
    }

    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }
    
    public function PRSave(Request $request)
    {
        $request->validate([
            'Tanggal_Diperlukan' => 'required|date|after_or_equal:today',
            'Tujuan_PR' => 'required|string',
            'item_name.*' => 'required|string',
            'qty.*' => 'required|integer|min:1',
            'satuan.*' => 'required|string',
            'description.*' => 'required|string',
        ], [
            'Tanggal_Diperlukan.required' => 'Tanggal Diperlukan harus diisi, tidak boleh kosong.',
            'Tanggal_Diperlukan.date' => 'Tanggal Diperlukan harus berupa tanggal yang valid.',
            'Tanggal_Diperlukan.after_or_equal' => 'Tanggal Diperlukan harus lebih dari atau sama dengan hari ini.',
            'Tujuan_PR.required' => 'Tujuan PR harus diisi, tidak boleh kosong.',
            'item_name.*.required' => 'Nama item harus diisi, tidak boleh kosong.',
            'qty.*.required' => 'Jumlah item harus diisi, tidak boleh kosong.',
            'qty.*.integer' => 'Jumlah item harus berupa angka bulat.',
            'qty.*.min' => 'Jumlah item harus lebih besar atau sama dengan 1.',
            'satuan.*.required' => 'Satuan harus diisi, tidak boleh kosong.',
        ]);

        try {
            $kodePR = $this->generateKodePR();

            $purchaseRequest = PurchaseRequest::create([
                'Kode_PR' => $kodePR,
                'Kode_Karyawan' => Auth::user()->Kode_Karyawan,
                'Tanggal_Dibuat' => now(),
                'Tanggal_Diperlukan' => $request->Tanggal_Diperlukan,
                'Project_Name' => $request->Company,
                'Alamat_Perusahan' => $request->Alamat,
                'Tujuan_PR' => $request->Tujuan_PR,
                'Status_PR' => 'Menunggu Approval',
            ]);

            foreach ($request->item_name as $index => $itemName) {
                $barang = MasterBarang::where('Nama_Barang', $itemName)->first();

                PurchaseRequestDetail::create([
                    'Kode_Item_PR' => $this->generateKodeItem(),
                    'Kode_PR' => $kodePR,
                    'Kode_Barang' => $barang ? $barang->Kode_Barang : null,
                    'Deskripsi_Barang' => $request->description[$index] ?? '',
                    'Jumlah_Barang' => $request->qty[$index],
                    'Satuan' => $request->satuan[$index],
                ]);
            }

            // Buat pesan WhatsApp untuk PR
                $message = "📢 *Notifikasi Purchase Request Baru* 📢\n\n"
                . "🆔 *Kode PR:* $kodePR\n"
                . "📌 *Tujuan PR:* $request->Tujuan_PR\n"
                . "⏳ *Status:* Menunggu Approval\n\n"
                . "🔗 *Detail PR:* " . url("/Admin/PR/$kodePR") . "\n\n"
                . "Terima kasih.";

            // Kirim WhatsApp Notification
            $whatsappService = new WhatsAppService();
            $whatsappService->sendMessage(env('ADMIN_WHATSAPP_NUMBER'), $message);

            return redirect()->route('Karyawan.PRPage')->with('success', 'Purchase Request berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan Purchase Request.', [
                'error' => $e->getMessage(),
                'request_data' => $request->all(),
            ]);

            return redirect()->route('Karyawan.PRPage')->with('error', 'Gagal menyimpan Purchase Request. Pesan error: ' . $e->getMessage());
        }
    }


    // Mengarahkan dan menampilkan Halaman Detail PR
    public function DetailPR($Kode_PR){
        // Ambil data PR berdasarkan Kode_PR
        $pr = PurchaseRequest::where('Kode_PR', $Kode_PR)->first();

        // Ambil item details berdasarkan PR Code
        $items = PurchaseRequestDetail::where('Kode_PR', $Kode_PR)->get();

        // Return ke view
        return view('Karyawan.DetailPR', compact('pr', 'items'));
    }

    public function exportToPDF($id)
    {
        // Ambil data PR berdasarkan ID
        $pr = PurchaseRequest::with('dataKaryawan')->where('Kode_PR', $id)->firstOrFail();

        // Load view untuk PDF dan kirim data PR
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('PDF.PRPdf', compact('pr'));

        // Mengembalikan file PDF untuk di-download
        return $pdf->download('Purchase_Request_' . $pr->Kode_PR . '.pdf');
    }

    // Profile
    public function ProfilePage(){
        return view('Karyawan.ProfilePage');
    }

    public function updateProfileKaryawan(Request $request)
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


    public function confirmReceived($kodePR)
    {
        $pr = PurchaseRequest::where('Kode_PR', $kodePR)->firstOrFail();
        $po = PurchaseOrder::where('Kode_PR', $kodePR)->first();

        if ($po) {
            $po->DiTerima_Oleh = Auth::user()->Nama_Karyawan; 
            $po->save();

            $pr->Status_PR = 'Selesai';
            $pr->save();
        }

        return redirect()->back()->with('success', 'Barang berhasil dikonfirmasi sebagai diterima.');
    }
}
