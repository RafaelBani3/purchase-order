<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>PCI Procurement</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('Asset/vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('Asset/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('Asset/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('Asset/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Asset/vendors/mdi/css/materialdesignicons.min.css') }}">

    <!-- Plugin css for this page -->
    <!-- <link rel="stylesheet" href="assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css"> -->
    <link rel="stylesheet" href="{{ asset('Asset/vendors/datatables.net-bs5/dataTables.bootstrap5.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('Asset/js/select.dataTables.min.css') }}">
    <!-- End plugin css for this page -->

    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('Asset/css/style.css') }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('Asset/images/favicon.png') }}">
    
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-STfmY9vFcN9x17pX5O0AuOIpMbAwBv6CEtSK7O/IK76oxzRn3RuEX4Kf6r37XIx6" crossorigin="anonymous">

    {{-- CSS POP UP --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

    /* Breadcrumbs */
    .breadcrumb {
        background-color: #4B49AC;  /* Subtle light background */
        padding: 10px 15px;
        border-radius: 5px;
    }

    .breadcrumb a {
        color: #ffffff; /* Blue color for links */
        text-decoration: none;
    }

    .breadcrumb a:hover {
        color: #ffffff;
        text-decoration: underline;
    }

    .breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        content: '>';
        color: #ffffff;
    }

    .breadcrumb-item active{
        color: #ffffff;
    }

    /* Styling for the card container */
    .card {
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: none;
        }

    /* Header styling with bottom border */
    .card-header {
        border-bottom: 2px solid #ddd;
        padding-bottom: 1rem;
    }

    /* Pagination styling with top border for separation */
    .card-footer {
        border-top: 2px solid #ddd;
        padding-top: 1rem;
    }

    /* Table header styling */
    .table thead th {
        background-color: #f8f9fa;
        font-weight: bold;
        font-size: 0.9rem;
        padding: 12px;
    }

    /* Row hover effect for a clear highlight */
    .table tbody tr:hover {
        background-color: #f1f1f1;
        cursor: pointer;
    }

    /* Styling for table cells */
    .table td {
        padding: 12px;
        max-width: 90px;
        vertical-align: middle;
        word-wrap: break-word; /* Agar teks membungkus otomatis */
        white-space: pre-line; /* Agar mendukung pemisahan berdasarkan newline (\n) */
    }

    /* Badge styling for status */
    .badge {
        font-size: 0.8rem;
        padding: 5px 10px;
    }

    </style>
</head>
<body>
        <div class="container-scroller">
            {{-- NAVBAR --}}
            <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
                <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
                    {{-- logo --}}
                    <a class="navbar-brand brand-logo me-5" href="index.html">
                        <img src="{{ asset('Asset/images/logo.svg') }}" class="me-2" alt="logo" />
                    </a>
                    {{-- Mini Logo --}}
                    <a class="navbar-brand brand-logo-mini" href="index.html">
                        <img src="{{ asset('Asset/images/logo-mini.svg') }}" class="me-2" alt="logo" />
                    </a>
                </div>

                <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
                    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                        <span class="icon-menu"></span>
                    </button>

                    <ul class="navbar-nav navbar-nav-right">
                        <li class="nav-item dropdown">
                        <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
                            <i class="icon-bell mx-0"></i>
                            <span class="count"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
                            <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
                            
                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-success">
                                    <i class="ti-info-alt mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-normal">Application Error</h6>
                                    <p class="font-weight-light small-text mb-0 text-muted"> Just now </p>
                                </div>
                            </a>

                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-warning">
                                    <i class="ti-settings mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-normal">Settings</h6>
                                    <p class="font-weight-light small-text mb-0 text-muted"> Private message </p>
                                </div>
                            </a>

                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-info">
                                    <i class="ti-user mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-normal">New user registration</h6>
                                    <p class="font-weight-light small-text mb-0 text-muted"> 2 days ago </p>
                                </div>
                            </a>
                        </div>
                        </li>

                        <li class="nav-item nav-profile dropdown">
                            
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
                                <img src="{{ asset('Asset/images/faces/face28.jpg') }}" class="me-2" alt="logo" />

                            </a>

                            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                                <a class="dropdown-item" href="{{ route('Admin.ProfilePage') }}">
                                    <i class="ti-settings text-primary"></i> Settings 
                                </a>
                                <a class="dropdown-item">
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="ti-power-off text-primary"></i> Logout
                                    </a>
                                    
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>                        
                            </div>
                        </li>
                    </ul>
                    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
                        <span class="icon-menu"></span>
                    </button>
                </div>
            </nav>
            
            
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            {{-- SIDEBAR --}}
            <nav class="sidebar sidebar-offcanvas" id="sidebar">

                <ul class="nav">
                    {{-- Dashboard Button --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('Admin.dashboard') }}">
                            <i class="mdi mdi-view-dashboard menu-icon"></i>

                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                
                    {{-- Purchase Order Button --}}
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('Admin.POPage') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/shopping-cart-2.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Purchase Order</span>
                        </a>
                    </li>

                    {{-- Data Barang dan Kategori --}}
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('Admin.DataBarangKategori') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/box-archive.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Data Barang</br>& Kategori</span>
                        </a>
                    </li>

                    {{-- Terima Barang dan Complain Purchase Order Button --}}
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('Admin.TerimaBarang') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/box-archive-download.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Terima Barang</span>
                        </a>
                    </li>

                    {{-- Asset --}}
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('Admin.DataAsset') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/asset.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Asset Management</span>
                        </a>
                    </li>

                    {{-- Maintenance Asset --}}
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('Admin.Maintenance') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/settings-2.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Maintenance Asset</span>
                        </a>
                    </li>

                </ul>
            </nav>
             <!-- MAIN CONTENT -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2>Detail RFQ For Purchase Orders</h2>
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Detail RFQ</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Detail RFQ</li>
                        </ol>
                    </nav>
                
                    <!-- Back Button -->
                    <a href="{{ route('Admin.POPage') }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>

                    {{-- @if($rfq->Status_RFQ === 'Accepted')
                        <!-- Create PO Button -->
                        <div class="mb-4 text-white" style="float: right">
                            <a href="{{ route('Admin.CreatePO', ['Kode_PR' => $rfq->Kode_PR, 'Kode_RFQ' => $rfq->Kode_RFQ, 'Kode_Vendor' => $rfq->Kode_Vendor]) }}" class="btn btn-success text-white">
                                <i class="fas fa-plus"></i> Create PO
                            </a>
                        </div>
                    @endif --}}

                    @if($rfq->Status_RFQ === 'Pending')
                        <div style="float: right">
                            <button id="btnTerima" class="btn btn-success text-white">Terima</button>
                    
                            @if(
                                ($rfq->Harga_Barang > 0) && 
                                ($rfq->Total_Harga > 0) && 
                                ($rfq->Grand_Total > 0) && 
                                ($rfq->VAT > 0) && 
                                ($rfq->Discount > 0) && 
                                ($rfq->Shipping_Cost > 0)
                            )
                                <button id="btnTolak" class="btn btn-danger text-white">Tolak</button>
                            @endif
                        </div>
                    @endif
                    
                    <!-- RFQ Information -->
                    <div class="card">
                        <div class="card-header">
                            <h4 class="mt-3">RFQ Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="Kode_RFQ" class="form-label">Kode RFQ</label>
                                    <div class="input-group">
                                        <span class="input-group-text icon-bg">📋</span>
                                        <input type="text" id="Kode_RFQ" name="Kode_RFQ" class="form-control form-control-sm" 
                                               placeholder="Kode RFQ" value="{{ $rfq->Kode_RFQ }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="Tanggal_RFQ" class="form-label">Tanggal RFQ</label>
                                    <div class="input-group">
                                        <span class="input-group-text icon-bg">📅</span>
                                        <input type="text" id="Tanggal_RFQ" name="Tanggal_RFQ" class="form-control form-control-sm" 
                                               placeholder="Tanggal RFQ" value="{{ $rfq->purchaseRequest->Tanggal_Dibuat }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="Vendor" class="form-label">Vendor</label>
                                    <div class="input-group">
                                        <span class="input-group-text icon-bg">🏢</span>
                                        <input type="text" id="Vendor" name="Vendor" class="form-control form-control-sm" 
                                               placeholder="Vendor" value="{{ $rfq->vendor->Nama_Vendor }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="Status_RFQ" class="form-label">Status RFQ</label>
                                    <div class="input-group">
                                        <span class="input-group-text icon-bg">📋</span>
                                        <input type="text" id="Status_RFQ" name="Status_RFQ" class="form-control form-control-sm" 
                                               placeholder="Status RFQ" value="{{ $rfq->Status_RFQ }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="Term_Of_Payment" class="form-label">Term Of Payment</label>
                                    <div class="input-group">
                                        <span class="input-group-text icon-bg">💳</span>
                                        <input type="text" id="Term_Of_Payment" name="Term_Of_Payment" class="form-control form-control-sm" 
                                               placeholder="Term Of Payment" value="{{ $rfq->Term_Of_Payment }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="Shipping_Date" class="form-label">Shipping Date</label>
                                    <div class="input-group">
                                        <span class="input-group-text icon-bg">🚚</span>
                                        <input type="text" id="Shipping_Date" name="Shipping_Date" class="form-control form-control-sm" 
                                               placeholder="Shipping Date" value="{{ $rfq->Shipping_Date }}" readonly>
                                    </div>
                                </div>
                            </div>
                            

                        </div>
                    </div>
                
                    <!-- RFQ Items Table -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h4 class="mt-3">RFQ Items</h4>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Kode Barang</th>
                                        <th class="text-center">Nama Barang</th>
                                        <th class="text-center">Deskripsi Barang</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Harga Satuan</th>
                                        <th class="text-center">Total Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $subtotal = 0;
                                    @endphp
                            
                                    @foreach ($rfqDetails as $index => $item)
                                    @php
                                        $itemTotal = $item->Jumlah_Barang * $item->Harga_Barang;
                                        $subtotal += $itemTotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->Kode_Barang }}</td>
                                        <td>{{ $item->Nama_Barang }}</td>
                                        <td class="text-end">{{ $item->Deskripsi_Barang }}</td>
                                        <td class="text-center">{{ $item->Jumlah_Barang }} {{ $item->masterBarang->Satuan }}</td>
                                        <td class="text-end">Rp {{ number_format($item->Harga_Barang, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($itemTotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                            
                                    @php
                                        $discountAmount = ($subtotal * $rfq->Discount) / 100;
                                        $vat = (($subtotal - $discountAmount) * 12) / 100;

                                        $grandTotal = $subtotal - $discountAmount + $vat;
                                    @endphp
                            
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Subtotal:</strong></td>
                                        <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Discount ({{ $rfq->Discount }}%):</strong></td>
                                        <td class="text-end">Rp {{ number_format($discountAmount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>VAT (12%):</strong></td>
                                        <td class="text-end">Rp {{ number_format($vat, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Shipping Cost:</strong></td>
                                        <td class="text-end">Rp {{ number_format($rfq->Shipping_Cost, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Grand Total:</strong></td>
                                        <td class="text-end">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            @if($rfq->Status_RFQ === 'Pending')
                                <!-- Button -->
                                <div class="mt-4">
                                    <div style="float: right">
                                        <button id="btnTerima" class="btn text-white" style="background-color: #2c3e50" data-bs-toggle="modal" data-bs-target="#penawaranModal">
                                            Ajukan Penawaran
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                
                </div>
                
            </div>
        </div>


        <!-- Modal Mengajukan Penawaran -->
        <div class="modal fade modal-lg" id="penawaranModal" tabindex="-1" aria-labelledby="penawaranModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header" style="background-color: #2c3e50; color: white;">
                        <h5 class="modal-title" id="penawaranModalLabel">Form Penawaran Vendor</h5>
                        <button type="button" class="btn-close" style="color: white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- Modal Body -->
                    <div class="modal-body">
                        <!-- Tabel Barang -->
                        <div class="table-responsive mb-3">
                            <table class="table table-striped table-hover table-bordered align-middle">
                                <thead class="table">
                                    <tr>
                                        <th class="text-center align-middle" style="width: 5%;">#</th>
                                        <th class="text-center align-middle" style="width: 15%;">Kode Barang</th>
                                        <th class="text-center align-middle" style="width: 20%;">Nama Barang</th>
                                        <th class="text-center align-middle" style="width: 20%;">Deskripsi</th>
                                        <th class="text-center align-middle" style="width: 10%;">Jumlah</th>
                                        <th class="text-center align-middle" style="width: 15%;">Harga Per Unit</th>
                                        <th class="text-center align-middle" style="width: 15%;">Total Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rfq->details as $index => $detail)
                                        <tr>
                                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                                            <td class="text-center align-middle">{{ $detail->Kode_Barang }}</td>
                                            <td class="text-center align-middle">{{ $detail->Nama_Barang }}</td>
                                            <td class="align-middle">{{ $detail->Deskripsi_Barang }}</td>
                                            <td class="text-center align-middle">
                                                <input type="number" name="Jumlah_Barang[{{ $detail->Kode_Barang }}]" class="form-control jumlah_barang" 
                                                    value="{{ $detail->Jumlah_Barang }}" oninput="updateTotalHarga(this)" readonly>
                                            </td>
                                            <form id="penawaranForm" method="POST" action="{{ route('Admin.KirimPenawaran') }}">

                                            <!-- Ganti kolom harga dengan input -->
                                            <td class="text-end align-middle">
                                                <input type="text" name="Harga_Barang[{{ $detail->Kode_Barang }}]" class="form-control harga_barang" 
                                                    value="{{ number_format($detail->Harga_Barang, 0, ',', '.') }}" 
                                                    oninput="formatCurrency(this); updateTotalHarga(this)">
                                            </td>
                                            
                                            <td class="text-end align-middle">
                                                <input type="text" name="Total_Harga[{{ $detail->Kode_Barang }}]" class="form-control total_harga" 
                                                    readonly value="{{ number_format($detail->Total_Harga, 0, ',', '.') }}" readonly>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center align-middle">Tidak ada data detail barang.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                            <!-- Form Penawaran -->
                            @csrf
                            <div class="mb-3">
                                <label for="diskon" class="form-label">Diskon (%)</label>
                                <div class="input-group">
                                    <span class="input-group-text">%</span>
                                    <input type="number" id="Discount" name="Discount" class="form-control" placeholder="Masukkan Diskon" 
                                    value="{{ $rfq->Discount }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="shipping_cost" class="form-label">Shipping Cost</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="Shipping_Cost" name="Shipping_Cost" class="form-control" placeholder="Masukkan Shipping Cost" oninput="formatCurrency(this)" 
                                    value="{{ number_format($rfq->Shipping_Cost, 0, ',', '.') }}" required>
                                </div>
                            </div>

                            <!-- Add dynamic fields for Harga_Barang and Total_Harga -->
                        
                            <!-- Hidden Fields to hold RFQ details for submission -->
                            <input type="hidden" name="Kode_RFQ" value="{{ $rfq->Kode_RFQ }}">
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary" style="float: right;">Kirim Penawaran</button>
                        </form>
                    </div>
                    <!-- Modal Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Event listener untuk tombol "Terima"
                document.getElementById('btnTerima').addEventListener('click', function () {
                    // Ambil nilai data yang relevan
                    const hargaBarang = parseFloat('{{ $rfqDetails->first()->Harga_Barang ?? 0 }}');
                    const totalHarga = parseFloat('{{ $rfqDetails->first()->Total_Harga ?? 0 }}');
                    const vat = parseFloat('{{ $rfqDetails->first()->VAT ?? 0 }}');
                    const discount = parseFloat('{{ $rfq->Discount ?? 0 }}');
                    const shippingCost = parseFloat('{{ $rfq->Shipping_Cost ?? 0 }}');
        
                    // Cek jika salah satu nilai bernilai 0
                    if (hargaBarang === 0 || totalHarga === 0 || grandTotal === 0 || vat === 0 || discount === 0 || shippingCost === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'RFQ Belum Diterima Vendor',
                            text: 'Pastikan semua nilai Harga Barang, Total Harga, Grand Total, VAT, Discount, dan Shipping Cost telah diisi dengan benar.',
                        });
                        return; // Hentikan eksekusi lebih lanjut
                    }
        
                    // Lanjutkan proses jika semua nilai valid
                    Swal.fire({
                        icon: 'success',
                        title: 'RFQ Diterima',
                        text: 'RFQ telah berhasil diterima.',
                    }).then(() => {
                        // Tambahkan logika untuk proses pengiriman ke server jika diperlukan
                        // Contoh: Mengirim form atau request AJAX
                    });
                });
        
                // Event listener untuk tombol "Tolak" (jika diperlukan)
                const btnTolak = document.getElementById('btnTolak');
                if (btnTolak) {
                    btnTolak.addEventListener('click', function () {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Konfirmasi Penolakan',
                            text: 'Apakah Anda yakin ingin menolak RFQ ini?',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Tolak',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Logika untuk menolak RFQ
                                Swal.fire({
                                    icon: 'success',
                                    title: 'RFQ Ditolak',
                                    text: 'RFQ telah berhasil ditolak.',
                                });
                            }
                        });
                    });
                }
            });
        </script>
        
        <script>
        // Add dynamic fields for Harga_Barang and Total_Harga
        function addItem() {
            var hargaInput = document.createElement('input');
            hargaInput.setAttribute('type', 'number');
            hargaInput.setAttribute('name', 'Harga_Barang[barang3]');
            document.getElementById('Harga_Barang').appendChild(hargaInput);

            var totalInput = document.createElement('input');
            totalInput.setAttribute('type', 'number');
            totalInput.setAttribute('name', 'Total_Harga[barang3]');
            document.getElementById('Total_Harga').appendChild(totalInput);
        }

        // Function to format numbers as currency (with commas)
        function formatCurrency(input) {
            // Remove any non-numeric characters (except for the dot)
            let value = input.value.replace(/\D/g, '');
            
            // Format the number with commas
            value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            
            // Update the input field with formatted value
            input.value = value;
            
            // Ensure the number is properly converted back for calculation
            updateTotalHarga(input);
        }
        
        // Function to update the total price
        function updateTotalHarga(input) {
            // Get the row of the input element
            var row = input.closest('tr');
            
            // Get the quantity and price values, removing the formatting
            var jumlahBarang = parseFloat(row.querySelector('.jumlah_barang').value.replace(/\D/g, '')) || 0;
            var hargaBarang = parseFloat(row.querySelector('.harga_barang').value.replace(/\D/g, '')) || 0;
            
            // Calculate total price
            var totalHarga = jumlahBarang * hargaBarang;
            
            // Format total price as currency and update the field
            row.querySelector('.total_harga').value = totalHarga.toLocaleString('id-ID');
        }
        </script>

        <script>
            $(document).on('click', '.btn-create-po', function() {
                // Ambil data dari atribut data-* pada tombol yang diklik
                const vendorCode = $(this).data('vendor-code');
                const vendorName = $(this).data('vendor-name');
                const items = $(this).data('items'); // Objek array
        
                // Validasi data (untuk memastikan data tidak kosong atau undefined)
                if (!vendorCode || !vendorName || !items) {
                    console.error("Missing data: vendorCode, vendorName, or items is undefined.");
                    return;
                }
        
                // Log data untuk debug
                console.log("Vendor Code:", vendorCode);
                console.log("Vendor Name:", vendorName);
                console.log("Items:", items);
        
                // Bangun URL untuk menuju ke form PO
                const baseUrl = "{{ route('Admin.CreatePO') }}";
                const queryString = `?vendorCode=${encodeURIComponent(vendorCode)}&vendorName=${encodeURIComponent(vendorName)}&items=${encodeURIComponent(JSON.stringify(items))}`;
                const url = baseUrl + queryString;
        
                // Log URL yang dibangun
                console.log("Redirect URL:", url);
        
                // Navigasi ke URL
                window.location.href = url;
            });
        </script>
        

    <script>
        @if(session('hideVendorTable'))
            document.getElementById('vendor-table').style.display = 'none';
        @endif
    </script>

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Akses Ditolak!',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
    
    {{-- Jika ada pesan sukses, tampilkan SweetAlert --}}
    @if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000 // Pop-up akan hilang setelah 2 detik
        });
    </script>
    @endif

    <script>
        document.getElementById('btnTerima').addEventListener('click', function () {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to accept this RFQ?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Accept',
            }).then((result) => {
                if (result.isConfirmed) {
                    acceptRFQ();
                }
            });
        });
    
        document.getElementById('btnTolak').addEventListener('click', function () {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to reject this RFQ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Reject',
            }).then((result) => {
                if (result.isConfirmed) {
                    rejectRFQ();
                }
            });
        });
    
        function acceptRFQ() {
            fetch("{{ route('rfq.accept', $rfq->Kode_RFQ) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
            })
            .then((response) => response.json())
            .then((data) => {
                Swal.fire('Accepted!', data.message, 'success').then(() => {
                    location.reload(); // Reload the page to reflect status change
                });
            })
            .catch((error) => {
                Swal.fire('Error!', 'Something went wrong.', 'error');
            });
        }
    
        function rejectRFQ() {
            fetch("{{ route('rfq.reject', $rfq->Kode_RFQ) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
            })
            .then((response) => response.json())
            .then((data) => {
                Swal.fire('Rejected!', data.message, 'success').then(() => {
                    location.reload(); // Reload the page to reflect status change
                });
            })
            .catch((error) => {
                Swal.fire('Error!', 'Something went wrong.', 'error');
            });
        }
    </script>


    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('Asset/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ asset('Asset/vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('Asset/vendors/datatables.net/jquery.dataTables.js') }}"></script>

    <!-- <script src="assets/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script> -->
    <script src="assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js"></script>
    <script src="assets/js/dataTables.select.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('Asset/js/off-canvas.js') }}"></script>
    <script src="{{ asset('Asset/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('Asset/js/template.js') }}"></script>
    <script src="{{ asset('Asset/js/todolist.js') }}"></script>
    <script src="{{ asset('Asset/js/settings.js') }}"></script>

    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="{{ asset('Asset/js/jquery.cookie.js') }}"></script>
    <script src="{{ asset('Asset/js/dashboard.js') }}"></script>
    <!-- <script src="assets/js/Chart.roundedBarCharts.js"></script> -->
    <!-- End custom js for this page-->

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-3N6Lp8djl0UBG4Zc1Z9B43kbgD1fF2Fjix2eNk77/jXtBN61HCRlE5UcPeeoAjwI" crossorigin="anonymous"></script>

  </body>
</html>