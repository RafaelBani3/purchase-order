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
        border-bottom: 2px solid #a36969;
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
        vertical-align: middle;
    }

    /* Badge styling for status */
    .badge {
        font-size: 0.8rem;
        padding: 5px 10px;
    }

    .input-group-text-custom {
        background-color: #6a5acd; /* Warna ungu/biru gelap */
        color: white;
        border: none;
    }
    .form-label strong {
        font-size: 0.9rem;
    }

    .custom-spacing{
        line-height: 1.6;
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
                    <li class="nav-item">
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
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2>Create Purchase Order (PO) Form for Purchase Request</h2>
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Purchase Request</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">PO Process</li>
                        </ol>
                    </nav>
                    
                    <a href="{{ route('Admin.TerimaBarang') }}" class="btn btn-primary" style="margin-top: 10px">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                
                    <div class="card mt-4">
                        <div class="card-header py-3">
                            <h4 class="font-weight-bold text-primary">Receive Goods Form</h4>
        
                        </div>
                        <div class="card-body">
                            <form action="{{ route('Admin.SimpanDataTerimaBarang') }}" id="receiveGoodsForm" enctype="multipart/form-data" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>Purchase Order Details</h4>
                                        <hr>
                                    </div>
                                </div>
    
                                <div class="row">
                                    <!-- Left Column -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Kode_PR" class="form-label"><strong>Purchase Request Code:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">📜</span>
                                                <input type="text" class="form-control form-control-sm" id="Kode_PR" name="Kode_PR" value="{{ $purchaseOrders->Kode_PR }}" readonly>
                                            </div>
                                        </div>
                                
                                        <div class="mb-3">
                                            <label for="Kode_PO" class="form-label"><strong>Purchase Order Code:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">🔢</span>
                                                <input type="text" class="form-control form-control-sm" id="Kode_PO" name="Kode_PO" value="{{ $purchaseOrders->Kode_PO }}" readonly>
                                            </div>
                                        </div>
                                
                                        <div class="mb-3">
                                            <label for="Project_Name" class="form-label"><strong>Project Name:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">🏗️</span>
                                                <input type="text" class="form-control form-control-sm" id="Project_Name" name="Project_Name" value="{{ $purchaseOrders->Project_Name }}" readonly>
                                            </div>
                                        </div>
                                
                                        <div class="mb-3">
                                            <label for="Alamat_Perusahaan" class="form-label"><strong>Company Address:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">📍</span>
                                                <textarea class="form-control form-control-sm custom-spacing" id="Alamat_Perusahaan" name="Alamat_Perusahaan" rows="5" readonly>{{ $purchaseOrders->Alamat_Perusahaan }}</textarea>
                                            </div>
                                        </div>

                                        <h3 class="mt-4">Vendor</h3>
                                        <div class="mb-3">
                                            <label for="Nama_Vendor" class="form-label"><strong>Vendor Name:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">🏢</span>
                                                <input type="text" class="form-control form-control-sm" id="Nama_Vendor" name="Nama_Vendor" value="{{ $purchaseOrders->vendor->Nama_Vendor }}" readonly>
                                                <input type="hidden" class="form-control form-control-sm" id="Kode_Vendor" name="Kode_Vendor" value="{{ $purchaseOrders->vendor->Kode_Vendor }}" readonly>
                                            </div>
                                        </div>
                                
                                        <div class="mb-3">
                                            <label for="Alamat_Vendor" class="form-label"><strong>Vendor Address:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">📦</span>
                                                <textarea class="form-control form-control-sm" id="Alamat_Vendor" name="Alamat_Vendor" rows="2" readonly>{{ $purchaseOrders->vendor->Alamat_Vendor }}</textarea>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="PIC_Vendor" class="form-label"><strong>PIC Vendor:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">📦</span>
                                                <textarea class="form-control form-control-sm" id="PIC_Vendor" name="PIC_Vendor" rows="2" readonly>{{ $purchaseOrders->vendor->PIC_Vendor }}</textarea>
                                            </div>
                                        </div>
                                        
                                    </div>
                                
                                    <!-- Right Column -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Tanggal_PO_Dibuat" class="form-label"><strong>Purchase Order Date:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">📅</span>
                                                <input type="datetime-local" class="form-control form-control-sm" id="Tanggal_PO_Dibuat" name="Tanggal_PO_Dibuat" value="{{ \Carbon\Carbon::parse($purchaseOrders->Tanggal_PO_Dibuat)->format('Y-m-d\TH:i') }}" readonly>
                                            </div>
                                        </div>
                                
                                        <div class="mb-3">
                                            <label for="No_Invoice" class="form-label"><strong>Invoice Number:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">🧾</span>
                                                <input type="text" class="form-control form-control-sm @error('No_Invoice') is-invalid @enderror" id="No_Invoice" name="No_Invoice" value="{{ old('No_Invoice') }}" required>
                                                @error('No_Invoice')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                               
                                        <div class="mb-3">
                                            <label for="Tanggal_Barang_Diterima" class="form-label"><strong>Goods Received Date:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">⏳</span>
                                                <input type="datetime-local" class="form-control form-control-sm @error('Tanggal_Barang_Diterima') is-invalid @enderror" id="Tanggal_Barang_Diterima" name="Tanggal_Barang_Diterima" value="{{ old('Tanggal_Barang_Diterima', \Carbon\Carbon::now()->format('Y-m-d\TH:i')) }}" min="{{ \Carbon\Carbon::parse($purchaseOrders->Tanggal_PO_Dibuat)->format('Y-m-d\TH:i') }}" required>
                                                @error('Tanggal_Barang_Diterima')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div> 
                                
                                        <div class="mb-3">
                                            <label for="DiTerima_Oleh" class="form-label"><strong>Received By:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">👤</span>
                                                <input type="text" class="form-control form-control-sm" id="DiTerima_Oleh" name="DiTerima_Oleh" value="{{ Auth::user()->Nama_Karyawan }}" readonly>
                                            </div>
                                        </div>
                                
                                        <div class="mb-3">
                                            <label for="Departement" class="form-label"><strong>Department:</strong></label>
                                            <div class="input-group">
                                                <span class="input-group-text input-group-text-custom">🏢</span>
                                                <input type="text" class="form-control form-control-sm" id="Departement" name="Departement" value="{{ $purchaseOrders->Departement }}" readonly>
                                                <input type="hidden" class="form-control form-control-sm" id="Kode_Karyawan" name="Kode_Karyawan" value="{{ $purchaseOrders->Kode_Karyawan }}" readonly>
                                            </div>
                                        </div>

                                   
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3">Item Details</h5>
                                        <table class="table table-striped table-bordered text-center" id="itemTable">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>Item Name</th>
                                                    <th>Description</th>
                                                    <th>Quantity Ordered</th>
                                                    {{-- <th>Maintenance Time (months)</th> 
                                                    <th>Maintenance Time (minutes)</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody id="itemContainer">
                                                @if($purchaseOrderDetails && $purchaseOrderDetails->count() > 0)
                                                    @foreach ($purchaseOrderDetails as $detail)
                                                        <tr>
                                                            <td>
                                                                <input type="text" class="form-control" name="items[{{ $loop->index }}][Nama_Barang]" 
                                                                       value="{{ $detail->Nama_Barang }}" readonly>
                                                                <input type="hidden" name="items[{{ $loop->index }}][kode_barang]" 
                                                                       class="form-control mt-2" style="width: 100%;" 
                                                                       value="{{ $detail->masterBarang->Kode_Barang }}" readonly>
                                                            </td>
                                                            <td>
                                                                <textarea class="form-control" name="items[{{ $loop->index }}][Deskripsi_Barang]" readonly>{{ $detail->Deskripsi_Barang }}</textarea>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control" name="items[{{ $loop->index }}][Jumlah_Barang]" 
                                                                       value="{{ $detail->Jumlah_Barang }}" readonly>
                                                            </td>
                                                            {{-- <td>
                                                                <input type="number" class="form-control" name="items[{{ $loop->index }}][maintenance_months]" 
                                                                       value="0" min="0" placeholder="Enter months">
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control" name="items[{{ $loop->index }}][waktu_maintenance]" 
                                                                       value="0" min="0" readonly> 
                                                            </td> --}}
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted">No items found.</td> <!-- Update colspan menjadi 5 karena ada kolom baru -->
                                                    </tr>
                                                @endif
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2" class="text-end font-weight-bold">Grand Total:</td>
                                                    {{-- <td colspan="4" class="text-end font-weight-bold">Grand Total:</td> --}}
                                                    <td>
                                                        <input type="text" class="form-control text-end font-weight-bold" 
                                                               id="Grand_Total" name="Grand_Total" 
                                                               value="Rp {{ number_format($purchaseOrders->Grand_Total, 0, ',', '.') }}" 
                                                               readonly>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        
                                
                                        {{-- <!-- Bukti Invoice -->
                                        <div class="form-group mt-3">
                                            <label for="Bukti_Invoice" class="font-weight-bold">Upload Bukti Invoice</label>
                                            <input type="file" class="form-control @error('Bukti_Invoice') is-invalid @enderror" 
                                                   id="Bukti_Invoice" name="Bukti_Invoice[]" 
                                                   accept=".jpeg,.png,.jpg,.gif,.svg,.pdf,.docx,.mp4,.mov,.avi,.mkv" multiple required>
                                            @error('Bukti_Invoice')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Maksimal ukuran file 500MB. Format diperbolehkan: jpeg, png, jpg, gif, svg, pdf, docx, mp4, mov, avi, mkv.
                                            </small>
                                        </div> --}}
                                        <!-- Bukti Invoice -->
                                    <div class="form-group mt-3">
                                        <label for="Bukti_Invoice" class="font-weight-bold">Upload Bukti Invoice</label>
                                        <input type="file" class="form-control @error('Bukti_Invoice') is-invalid @enderror" 
                                            id="Bukti_Invoice" name="Bukti_Invoice[]" 
                                            accept=".jpeg,.png,.jpg,.gif,.svg,.pdf,.docx,.mp4,.mov,.avi,.mkv" 
                                            multiple required onchange="previewFiles(event)">
                                        @error('Bukti_Invoice')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Maksimal ukuran file 500MB. Format diperbolehkan: jpeg, png, jpg, gif, svg, pdf, docx, mp4, mov, avi, mkv.
                                        </small>
                                    </div>

                                    <!-- Tempat Preview File -->
                                    <div id="previewContainer" class="mt-3"></div>

                                    <!-- Modal Preview -->
                                    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="previewModalLabel">Preview File</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <div id="modalPreviewContent"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    </div>
                                </div>
                                
                                <button type="button" class="btn btn-primary" style="float:right" id="submitBtn">Submit Received Goods</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>

            <!-- Modal Confirmation -->
            <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmationModalLabel">Goods Receipt Confirmation</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to confirm the receipt of the goods? This action cannot be undone.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="confirmSubmitBtn">Yes, Save Goods Data</button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function previewFiles(event) {
                    let files = event.target.files;
                    let previewContainer = document.getElementById('previewContainer');
                    previewContainer.innerHTML = ''; // Bersihkan preview sebelum menampilkan yang baru
            
                    Array.from(files).forEach(file => {
                        let fileURL = URL.createObjectURL(file);
                        let fileType = file.type;
                        let previewElement;
            
                        if (fileType.startsWith('image/')) {
                            // Preview Gambar
                            previewElement = `<img src="${fileURL}" class="img-thumbnail m-2" style="max-width: 150px; cursor: pointer;" onclick="openPreviewModal('${fileURL}', 'image')">`;
                        } else if (fileType === 'application/pdf') {
                            // Preview PDF
                            previewElement = `<button class="btn btn-danger m-2" onclick="openPreviewModal('${fileURL}', 'pdf')">📄 Lihat PDF</button>`;
                        } else if (fileType.startsWith('video/')) {
                            // Preview Video
                            previewElement = `<button class="btn btn-warning m-2" onclick="openPreviewModal('${fileURL}', 'video')">🎥 Lihat Video</button>`;
                        } else {
                            // File lainnya (DOCX, dll.)
                            previewElement = `<button class="btn btn-secondary m-2" onclick="openPreviewModal('${fileURL}', 'other')">📎 Lihat File</button>`;
                        }
            
                        previewContainer.innerHTML += previewElement;
                    });
                }
            
                function openPreviewModal(fileURL, fileType) {
                    let modalContent = document.getElementById('modalPreviewContent');
            
                    if (fileType === 'image') {
                        modalContent.innerHTML = `<img src="${fileURL}" class="img-fluid">`;
                    } else if (fileType === 'pdf') {
                        modalContent.innerHTML = `<iframe src="${fileURL}" width="100%" height="500px"></iframe>`;
                    } else if (fileType === 'video') {
                        modalContent.innerHTML = `<video controls width="100%"><source src="${fileURL}" type="video/mp4">Your browser does not support the video tag.</video>`;
                    } else {
                        modalContent.innerHTML = `<p><a href="${fileURL}" target="_blank">Klik di sini untuk melihat file</a></p>`;
                    }
            
                    $('#previewModal').modal('show'); // Tampilkan modal
                }
            </script>

        <script>
            // Handle submit button click
            document.getElementById('submitBtn').addEventListener('click', function() {
                // Show the confirmation modal
                var confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
                confirmationModal.show();
            });
        
            // Handle confirmation click
            document.getElementById('confirmSubmitBtn').addEventListener('click', function() {
                // Submit the form after confirmation
                document.getElementById('receiveGoodsForm').submit();
            });
        </script>

        <script>
            document.querySelectorAll('input[name*="maintenance_months"]').forEach(function(input) {
                input.addEventListener('input', function() {
                    let months = parseFloat(input.value) || 0; // Ambil input bulan dan set ke 0 jika kosong
                    let minutes = months * 30 * 24 * 60; // Mengonversi bulan ke menit (30 hari per bulan)
                    
                    // Temukan input waktu maintenance yang sesuai dan set nilai menitnya
                    let row = input.closest('tr');
                    let minuteInput = row.querySelector('input[name*="waktu_maintenance"]');
                    minuteInput.value = minutes; // Set nilai menit
                });
            });
        </script>

        <script>
            @if(session('success'))
                Swal.fire({
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif
        
            @if($errors->any())
                Swal.fire({
                    title: 'Error!',
                    text: "{{ $errors->first() }}",
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            @endif
        </script>
        
        @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                showConfirmButton: true,
                confirmButtonText: 'OK',
                timer: 3000
            });
        </script>
    @endif
    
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

    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("Admin.AdminDetailPR") }}'; 
                }
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                title: 'Error!',
                text: "{{ $errors->first() }}",
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>
    @endif



    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('Asset/vendors/js/vendor.bundle.base.js') }}"></>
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