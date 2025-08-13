<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\UserMiddleware;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Log;

Route::get('/', function () {
    return redirect()->route('Login.page');
});

// Login Routes
Route::get('/Login', [AuthController::class, 'LoginPage'])->name('Login.page');
Route::post('/Login', [AuthController::class, 'LoginPost'])->name('Login.post');


// Logout
Route::post('/Logout', [AuthController::class, 'logout'])->name('logout');

// PORTAL VENDOR
// Login Routes
Route::get('/Login/PortalVendor', [AuthController::class, 'LoginVendorPage'])->name('Login.VendorPage');
Route::post('/Login/PortalVendor', [AuthController::class, 'LoginVendor'])->name('Login.Vendor');


// Logout Vendor
Route::post('/Logoutvendor', [AuthController::class, 'LogoutVendor'])->name('LogoutVendor');


// PORTAL PROCUREMENT - KARYAWAN
Route::group(['middleware' => UserMiddleware::class.':Employee'], function () {

    // Mengarahkan dan Menampilkan Dashboard Karyawan
    Route::get('/Karyawan/Dashboard', [KaryawanController::class, 'DashboardKaryawanPage'])->name('Karyawan.dashboard');

    // Mengarahkan dan Menampilkan Halaman Purchase Request data
    Route::get('/Karyawan/Purchase-Request', [KaryawanController::class, 'PRPage'])->name('Karyawan.PRPage');

    // Mengarahkan Ke Halaman Form PR
    Route::get('/Karyawan/Purchase-Request/Create-PR', [KaryawanController::class, 'FormPRPage'])->name('Karyawan.FormPR');

    // Menyimpan data Purchase Request kedalam database
    Route::post('/Karyawan/Purchase-Request/Save', [KaryawanController::class, 'PRSave'])->name('Karyawan.PRSave');
    
    // Mengarahkan dan Menampilkan Detail PR
    Route::get('/Karyawan/Purchase-Request/Detail/{id}', [KaryawanController::class, 'DetailPR'])->name('DetailPR');

    // Export Purchase Request ke PDF
    Route::get('/Karyawan/Purchase-Request/ExportPRPDF/{id}', [KaryawanController::class, 'exportToPDF'])->name('ExportPRPDF');

    // Mengarahkan ke ProfilePage
    Route::get('/Karyawan/ProfileSetting', [KaryawanController::class, 'ProfilePage'])->name('Karyawan.ProfilePage');

    Route::put('/Karyawan/Profile/update', [KaryawanController::class, 'updateProfileKaryawan'])->name('updateProfileKaryawan');

    Route::post('/Karyawan/PurchaseRequest/ConfirmReceived/{kodePR}', [KaryawanController::class, 'confirmReceived'])->name('PR.confirmReceived');


});

// PORTAL PROCUREMENT - MANAGER
Route::group(['middleware' => UserMiddleware::class.':Manager'], function () {

    // Mengarahkan dan Menampilkan Dashboard Manager
    Route::get('/Manager/Dashboard', [ManagerController::class, 'DashboardManagerPage'])->name('Manager.dashboard');

    // Mengarahkan dan Menampilkan Halaman PR Approval
    Route::get('/Manager/Purchase-Request/Approval', [ManagerController::class, 'PRApprovalPage'])->name('Manager.PRApprovalPage');

    // Mengarahkan dan Menampilkan Halaman Detail PR Approval
    Route::get('/Manager/Purchase-Request/Approval/Detail/{id}', [ManagerController::class, 'DetailPRApprovalPage'])->name('Manager.DetailPRApproval');

    // Menyetujui Purchase Request
    Route::post('/Manager/Purchase-Request/{kodePR}/Approved', [ManagerController::class, 'PRapproved'])->name('Manager.PRApprove');

    // Menolak/Reject Purchase Request
    Route::post('/Manager/Purchase-Request/{kodePR}/Rejected', [ManagerController::class, 'PRReject'])->name('Manager.PRReject');

    // Mengarahkan Ke Halaman PO Approval
    Route::get('/Manager/Purchase-Orders/Approval', [ManagerController::class, 'POApprovalPage'])->name('Manager.POApprovalPage');

    // Mengarahkan dan Menampilkan Halaman Detail PO Approval
    Route::get('/Manager/Purchase-Orders/Approval/Detail/{id}', [ManagerController::class, 'DetailPOApprovalPage'])->name('Manager.DetailPOApproval');

    // Menyetujui Purchase Order
    Route::post('/Manager/Purchase-Orders/{kodePR}/Approved', [ManagerController::class, 'POapproved'])->name('Manager.POApprove');

    // Menolak/Reject Purchase Order
    Route::post('/Manager/Purchase-Orders/{kodePR}/Rejected', [ManagerController::class, 'POReject'])->name('Manager.POReject');

    // Mengarahkan dan menampilkan halaman RFQ Data
    Route::get('/Manager/RequestForQuotation', [ManagerController::class, 'RFQPage'])->name('Manager.RFQPage');

    Route::get('/Manager/Laporan-PurchaseOrder', [ManagerController::class, 'LaporanPO'])->name('Manager.LaporanPO');

    Route::get('/Manager/Search-Laporan-PO', [ManagerController::class, 'SearchDataLaporanPO'])->name('search.laporanpo');

    Route::get('/Manager/export-to-excel', [ManagerController::class, 'exportToExcel'])->name('exportPOExcel');

    // Mengarahkan ke halaman data karyawan
    Route::get('/Manager/Data-Karyawan', [ManagerController::class, 'KaryawanPage'])->name('Manager.DataKaryawan');

    // Simpan data karyawan
    Route::post('/Manager/DataKaryawan/Save', [ManagerController::class, 'saveKaryawan'])->name('Manager.saveKaryawan');

    // Edit data karyawan
    Route::get('Manager/DataKaryawan/{id}/Edit', [ManagerController::class, 'EditKaryawan'])->name('Manager.EditKaryawan');

    // Update Data Karyawan
    Route::put('Manager/DataKaryawan/{id}/Update', [ManagerController::class, 'UpdateKaryawan'])->name('Manager.UpdateKaryawan');

    // Mengarahkan ke ProfilePage
    Route::get('/Manager/ProfileSetting', [ManagerController::class, 'ProfilePage'])->name('Manager.ProfilePage');
    // Uupdate Profile Pagae
    Route::put('/Manager/Profile/update', [ManagerController::class, 'updateProfileManager'])->name('updateProfileManager');

    // Reset Password
    Route::post('/Manager/Reset-Password', [ManagerController::class, 'resetPasswordManager'])->name('resetPasswordManager');

    Route::get('/AssetsApproval', [ManagerController::class, 'ApprovalAsset'])->name('Manager.Asset');

    Route::post('/Manager/Asset/Approve/{kodeAsset}', [ManagerController::class, 'approveAsset'])->name('assets.approve');

    Route::post('/Manager/Asset/Reject/{kodeAsset}', [ManagerController::class, 'rejectAsset'])->name('assets.reject');

    // Membuka halaman vendor
    route::get('/Manager/VendorManagement',[ManagerController::class, 'VendorPage'])->name('Manager.VendorPage');

    // Menyimpan data Vendor baru
    Route::post('/Manager/VendorManagement/Save', [ManagerController::class, 'SaveVendor'])->name('Manager.SimpanVendor');

    // Membuka Details Vendor
    Route::get('/Manager/VendorManagement/Details/{code}', [ManagerController::class, 'DetailsVendor'])->name('Manager.VendorDetails');

    // Membuka Page Budget  
    Route::get('/Manager/Budget', [ManagerController::class, 'showBudgetForm'])->name('manager.showBudgetForm');
    
    // Menyimpan Budget
    Route::post('/Manager/Budget/Store', [ManagerController::class, 'SimpanBudget'])->name('Manager.SimpanBudget');

    Route::get('/detail-po-manager/{Kode_PO}', [ManagerController::class, 'showDetail'])->name('DetailPOManager');

    Route::get('/Manager/Export-PO-PDF', [ManagerController::class, 'exportPOPDF'])->name('exportPOPDF');

});



// PORTAL PROCUREMENT - Admin
Route::group(['middleware' => UserMiddleware::class.':Admin'], function () {

    // Mengarahkan dan Menampilkan Dashboard Admin
    Route::get('/Admin/Dashboard', [AdminController::class, 'DashboardAdminPage'])->name('Admin.dashboard');

    // Mengarahkan dan Menampilkan Purchasr Order Page
    Route::get('/Admin/Purchase-Order', [AdminController::class, 'POPage'])->name('Admin.POPage');

    // Mengarahkan dan Menampilkan Detail PR
    Route::get('/Admin/RequestForQuotation/Detail/{id}', [AdminController::class, 'DetailPR'])->name('Admin.DetailPR');

    // Mengarahkan dan Menampilkan RFQ For Purchase Request
    // Route::get('/Admin/RequestForQuotation/Form/{vendor}/{barang}', [AdminController::class, 'rfqForm'])->name('Admin.RFQForm');

    // Route::get('/rfq-form/{kodePR}/{kodeVendor}', [AdminController::class, 'rfqForm'])->name('Admin.RFQForm');

    // Menampilkan Data barang per kategori di detail PR
    Route::get('/rfq-form/{kodePR}/{kodeKategori}', [AdminController::class, 'rfqForm'])->name('Admin.RFQForm');


    // Menuju Halaman RFQ Form (Perusahaan -> Vendor)
    Route::get('/Admin/RequestForQuotation/create/{kodePR}', [AdminController::class, 'createRFQForm'])->name('Admin.CreateRFQ');

    // Menyimpan RFQ
    Route::post('/Admin/RequestForQuotation/Save-RFQ', [AdminController::class, 'saveRFQ'])->name('Admin.SaveRFQ');

    Route::get('/Admin/PurchaseOrder/CreatePO', [AdminController::class, 'CreatePO'])->name('Admin.CreatePO');

    Route::post('/Admin/PurchaseOrder/Store', [AdminController::class, 'POSave'])->name('Admin.POSave');

    // Mengarahkan dan menampilkan Detail RFQ
    Route::get('/Admin/Detail-RFQ/{id}', [AdminController::class, 'DetailRFQ'])->name('Admin.DetailRFQ');

    // Menampilkan Detail PO
    Route::get('/Admin/DetailPO/{id}', [AdminController::class, 'DetailPO'])->name('Admin.DetailPO');

    // Mengexport Data PO ke PDF
    Route::get('/Admin/DetailPO/ExportPDF/{kode_po}', [AdminController::class, 'exportPDF'])->name('Admin.ExportPDF');

    // Acc RFQ
    Route::post('/Admin/RFQ/Accept/{id}', [AdminController::class, 'acceptRFQ'])->name('rfq.accept');
    
    Route::post('/Admin/RFQ/Reject/{id}', [AdminController::class, 'rejectRFQ'])->name('rfq.reject');

    // Mengarahkan dan Menampilkan data Terima Barang dan complaint
    Route::get('/Admin/Receive-Goods', [AdminController::class, 'TerimaPOPage'])->name('Admin.TerimaBarang');

    Route::get('/Admin/Receive-Goods/Form/{kode_po}', [AdminController::class, 'FormTerimaBarang'])->name('Admin.FormTerimaBarang');

    // Menyimpan data 
    Route::post('/Admin/Receive-Goods/Form/Save', [AdminController::class, 'saveReceivedGoods'])->name('Admin.SimpanDataTerimaBarang');

    // Mengarahkan dan Menampilkan Data Asset
    Route::get('/Admin/DataAsset', [AdminController::class, 'DataAssetPage'])->name('Admin.DataAsset');

    // Menampilkan Detail Asset
    Route::get('Admin/DataAsset/Detail/{kodeAsset}', [AdminController::class, 'detailAsset'])->name('Admin.DetailAsset');

    Route::get('Admin/DataMaintenance}', [AdminController::class, 'MaintanancePage'])->name('Admin.Maintenance');

    Route::get('/Admin/Maintenance-Form/{kodeMaintenance}', [AdminController::class, 'FormMaintenance'])->name('Admin.MaintenanceForm');

    Route::post('/Admin/Maintenance-Form/Simpan', [AdminController::class, 'SimpanFormMaintenance'])->name('Admin.MaintenanceStore');

    // Mengupdate dan mengirimkan penawaran harga ke vendor
    Route::post('/Admin/Save-Penawaran', [AdminController::class, 'KirimPenawaran'])->name('Admin.KirimPenawaran');

    // Menampilkan Form Complain Barang
    Route::get('/Admin/TerimaBarang/ComplaintForm/{id}', [AdminController::class, 'showComplainForm'])->name('Admin.FormComplaint');

    // Simpan Data Form Complaint
    Route::post('Admin/TerimaBarang/ComplaintForm/Save/{id}', [AdminController::class, 'submitComplain'])->name('Admin.ComplaintSubmit');

    Route::get('Admin/Complaint/DetailComplaint/{Kode_Complaint}', [AdminController::class, 'DetailComplaint'])->name('Admin.DetailComplaint');

    // Halaman data barang dan kategori
    Route::get('Admin/DataBarangdanKategori/', [AdminController::class, 'DataBarangKategori'])->name('Admin.DataBarangKategori');

    // Simpan kategori
    Route::post('/Admin/Kategori/Save', [AdminController::class, 'SaveKategori'])->name('categories.store');

    // Simpan BARANG
    Route::post('/Admin/DataBarang/Save', [AdminController::class, 'SaveBarang'])->name('barang.store');

    // Halaman RFQ Vendor
    Route::get('/rfqvendor/{Kode_RFQ}', [AdminController::class, 'RFQVendor'])->name('Admin.RFQVendors');

    // Halaman Details RFQ Vendor
    Route::get('/Admin/RFQ-Vendor-Details/{Kode_RFQ_Vendor}', [AdminController::class, 'showRFQVendorDetails'])->name('Admin.RFQVendorDetails');

    Route::post('/Admin/Rfq/Negotiation/Submit', [AdminController::class, 'submitNegotiations'])->name('Admin.SubmitNegotiations');

    Route::post('/accept-rfq-vendor', [AdminController::class, 'acceptRfqVendor'])->name('Admin.acceptRfqVendor');

    // Mengarahkan ke ProfilePage
    Route::get('/Admin/ProfileSetting', [AdminController::class, 'ProfilePage'])->name('Admin.ProfilePage');
    // Update Data profile
    Route::put('/Admin/Profile/update', [AdminController::class, 'updateProfile'])->name('updateProfile');

    Route::post('/Admin/Reset-Password', [AdminController::class, 'resetPasswordAdmin'])->name('resetPasswordAdmin');

});     


// PORTAL PROCUREMENT - Vendor
    
Route::get('/Vendor/Dashboard', [VendorController::class, 'DashboardVendorPage'])->name('Vendor.Dashboard');

Route::get('/Vendor/Orders', [VendorController::class, 'OrdersVendorPage'])->name('Vendor.Orders');

Route::get('/Vendor/RequestForQuotation/Detail/{kodeRFQ}', [VendorController::class, 'DetailRFQVendor'])->name('Vendor.DetailRFQ');

Route::post('/Vendor/RequestForQuotation/Accept/{kodeRFQ}', [VendorController::class, 'accept'])->name('Vendor.RFQAccept');

Route::post('/Vendor/RequestForQuotation/Reject/{kode_rfq}', [VendorController::class, 'reject'])->name('Vendor.RFQReject');

Route::get('/Vendor/DetailPO/{kode_po}', [VendorController::class, 'DetailPO'])->name('Vendor.DetailPO');

Route::get('/Vendor/DetailPO/Cetak/{kode_po}', [VendorController::class, 'CetakInvoice'])->name('Vendor.CetakInvoice');

Route::post('/save-penawaran', [VendorController::class, 'savePenawaran'])->name('save.penawaran');

Route::get('/Vendor/RequestForQuotation/check-values/{Kode_RFQ}', [VendorController::class, 'checkRFQValues'])->name('Vendor.CheckRFQValues');

Route::get('/Vendor/Complaint-Page/', [VendorController::class, 'ComplaintPage'])->name('Vendor.Complaint');

Route::get('Vendor/Complaint/DetailComplaint/{Kode_Complaint}', [VendorController::class, 'DetailComplaint'])->name('Vendor.DetailComplaint');

Route::post('/Vendor/AcceptComplaint/{kode_po}', [VendorController::class, 'acceptComplaint'])->name('Admin.AcceptComplaint');

Route::post('/Vendor/RejectComplaint/{kode_po}', [VendorController::class, 'rejectComplaint'])->name('Admin.RejectComplaint');

Route::post('/Vendor/RFQ/submit-offer', [VendorController::class, 'submitOffer'])->name('vendor.submitOffer');

// KIRIM NEGOSIASI
Route::post('/Vendor/RFQ/Negotiation/Submit', [VendorController::class, 'KirimNegosiasi'])->name('Vendor.KirimNegosiasi');

Route::get('/Vendor/SuratJalan/{kode_po}', [VendorController::class, 'cetakSuratJalan'])->name('Vendor.GenerateSuratJalan');
