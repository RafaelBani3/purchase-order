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
        vertical-align: middle;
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
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('Admin.Maintenance') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/settings-2.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Maintenance Asset</span>
                        </a>
                    </li>

                </ul>
            </nav>

            <div class="main-panel">
                <div class="content-wrapper">
                    <h2>Maintenance Form</h2>
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Maintenance</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Maintenance Form</li>
                        </ol>
                    </nav>

                    <!-- BACK BUTTON -->
                    <a href="{{ route('Admin.Maintenance') }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>

                        {{-- <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                @foreach ($assets as $asset)
                                <form method="POST" action="{{ route('Admin.MaintenanceStore', ['kodeMaintenance' => $maintenance->Kode_Maintenance]) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <!-- Kode Maintenance -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Kode_Maintenance" class="font-weight-bold">Kode Maintenance</label>
                                            <input type="text" class="form-control" id="Kode_Maintenance" name="Kode_Maintenance" value="{{ $asset->Kode_Maintenance }}" readonly>
                                        </div>
                    
                                        <!-- Kode Asset -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Kode_Asset" class="font-weight-bold">Kode Asset</label>
                                            <input type="text" class="form-control" id="Kode_Asset" name="Kode_Asset" value="{{ $asset->Kode_Asset }}" readonly>
                                        </div>
                    
                                        <!-- Tanggal Maintenance -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Tanggal_Maintenance" class="font-weight-bold">Tanggal Maintenance</label>
                                            <input type="datetime-local" class="form-control" id="Tanggal_Maintenance" name="Tanggal_Maintenance" value="{{ now()->format('Y-m-d\\TH:i') }}" readonly>
                                        </div>
                    
                                        <!-- Maintenance By -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Maintenance_By" class="font-weight-bold">Maintenance By</label>
                                            <input type="text" class="form-control" id="Maintenance_By" name="Maintenance_By" value="{{ Auth::user()->Nama_Karyawan }}" required readonly>
                                        </div>
                    
                                        <!-- Status Asset -->
                                        @php
                                        $latestMaintenance = $asset->maintenanceHistory()->latest()->first();
                                        $statusAsset = $latestMaintenance ? $latestMaintenance->Status_Asset : $asset->Status_Asset;
                                    @endphp

                                    <div class="col-md-6 mb-3">
                                        <label for="Status_Asset" class="font-weight-bold">Status Asset</label>
                                        <select class="form-control" id="Status_Asset" name="Status_Asset">
                                            <option value="" disabled {{ is_null($statusAsset) ? 'selected' : '' }}>Pilih Status Asset</option>
                                            <option value="Berfungsi Baik" {{ $statusAsset == 'Berfungsi Baik' ? 'selected' : '' }}>Berfungsi Baik</option>
                                            <option value="Rusak" {{ $statusAsset == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                            <option value="Hilang" {{ $statusAsset == 'Hilang' ? 'selected' : '' }}>Hilang</option>
                                            <option value="Dihancurkan" {{ $statusAsset == 'Dihancurkan' ? 'selected' : '' }}>Dihancurkan</option>
                                        </select>
                                    </div>
                    
                                        <!-- Catatan -->
                                        <div id="catatanField" class="col-md-12 mb-3" style="display: none;">
                                            <label for="Catatan" class="font-weight-bold">Catatan</label>
                                            <textarea class="form-control" id="Catatan" name="Catatan" rows="4">{{ old('Catatan', $asset->Catatan) }}</textarea>
                                        </div>
                    
                                        <!-- Approval By (Auto-filled by Manager if Dihancurkan) -->
                                        <div id="approvalByField" class="col-md-6 mb-3" style="display: none;">
                                            <label for="Approval_By" class="font-weight-bold">Approval By (Jika Dihancurkan)</label>
                                            <input type="text" class="form-control" id="Approval_By" name="Approval_By" value="{{ $asset->Approval_By }}" readonly>
                                        </div>
                    
                                        <!-- Status Approval -->
                                        <div id="statusApprovalField" class="col-md-6 mb-3" style="display: none;">
                                            <label for="Status_Approval" class="font-weight-bold">Status Approval</label>
                                            <input type="text" class="form-control" id="Status_Approval" name="Status_Approval" value="{{ $asset->Status_Approval }}" readonly>
                                        </div>
                    
                                        <!-- Bukti Maintenance -->
                                        <div id="buktiField" class="col-md-6 mb-3">
                                            <label for="Bukti_Maintenance" class="font-weight-bold">Bukti Maintenance</label>
                                            <input type="file" class="form-control" id="Bukti_Maintenance" name="Bukti_Maintenance[]" multiple>
                                            <small class="form-text text-muted">Anda dapat memilih beberapa file sekaligus.</small>
                                        </div>
                    
                                        <!-- Durasi Maintenance -->
                                        <div id="durasiField" class="col-md-6 mb-3">
                                            <label for="Durasi_Maintenance" class="font-weight-bold">Durasi Maintenance (Jam)</label>
                                            <input type="number" class="form-control" id="Durasi_Maintenance" name="Durasi_Maintenance" min="0" placeholder="Masukkan Durasi (jam)">
                                        </div>
                    
                                        <!-- Submit Button -->
                                        <div class="col-md-12 text-end mt-4">
                                            <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                                        </div>
                                    </div>
                                </form>
                                @endforeach
                            </div>
                        </div> --}}
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <form method="POST" action="{{ route('Admin.MaintenanceStore', ['kodeMaintenance' => $maintenance->Kode_Maintenance]) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <!-- Kode Maintenance -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Kode_Maintenance" class="font-weight-bold">Kode Maintenance</label>
                                            <input type="text" class="form-control" id="Kode_Maintenance" name="Kode_Maintenance" value="{{ $maintenance->Kode_Maintenance }}" readonly>
                                        </div>
                        
                                        <!-- Kode Asset -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Kode_Asset" class="font-weight-bold">Kode Asset</label>
                                            <input type="text" class="form-control" id="Kode_Asset" name="Kode_Asset" value="{{ $asset->Kode_Asset }}" readonly>
                                        </div>
                        
                                        <!-- Tanggal Maintenance -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Tanggal_Maintenance" class="font-weight-bold">Tanggal Maintenance</label>
                                            <input type="datetime-local" class="form-control" id="Tanggal_Maintenance" name="Tanggal_Maintenance" value="{{ now()->format('Y-m-d\\TH:i') }}" readonly>
                                        </div>
                        
                                        <!-- Maintenance By -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Maintenance_By" class="font-weight-bold">Maintenance By</label>
                                            <input type="text" class="form-control" id="Maintenance_By" name="Maintenance_By" value="{{ Auth::user()->Nama_Karyawan }}" required readonly>
                                        </div>
                        
                                        <!-- Status Asset -->
                                        <div class="col-md-6 mb-3">
                                            <label for="Status_Asset" class="font-weight-bold">Status Asset</label>
                                            <select class="form-control" id="Status_Asset" name="Status_Asset">
                                                <option value="" disabled {{ is_null($statusAsset) ? 'selected' : '' }}>Pilih Status Asset</option>
                                                <option value="Berfungsi Baik" {{ $statusAsset == 'Berfungsi Baik' ? 'selected' : '' }}>Berfungsi Baik</option>
                                                <option value="Rusak" {{ $statusAsset == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                                <option value="Hilang" {{ $statusAsset == 'Hilang' ? 'selected' : '' }}>Hilang</option>
                                                <option value="Dihancurkan" {{ $statusAsset == 'Dihancurkan' ? 'selected' : '' }}>Dihancurkan</option>
                                            </select>
                                        </div>


                        
                                        <!-- Catatan -->
                                        <div id="catatanField" class="col-md-12 mb-3" style="display: none;">
                                            <label for="Catatan" class="font-weight-bold">Catatan</label>
                                            <textarea class="form-control" id="Catatan" name="Catatan" rows="4"></textarea>
                                        </div>
                        
                                        @php
                                            $history = $maintenance->maintenanceHistory->where('Kode_Asset', $maintenance->Kode_Asset)->first();
                                        @endphp
                                        
                                        <!-- Approval By -->
                                        <div id="approvalByField" class="col-md-6 mb-3" style="display: none;">
                                            <label for="Approval_By" class="font-weight-bold">Approval By (Jika Dihancurkan)</label>
                                            <input type="text" class="form-control" id="Approval_By" name="Approval_By"
                                            value="{{ $history->Approval_By ?? '-' }}" readonly>
                                        </div>
                                        
                                        <!-- Status Approval -->
                                        <div id="statusApprovalField" class="col-md-6 mb-3" style="display: none;">
                                            <label for="Status_Approval" class="font-weight-bold">Status Approval</label>
                                            <input type="text" class="form-control" id="Status_Approval" name="Status_Approval"
                                                value="{{ $history->Status_Approval ?? '-' }}" readonly>
                                        </div>
                        
                                        <!-- Bukti Maintenance -->
                                        <div id="buktiField" class="col-md-6 mb-3">
                                            <label for="Bukti_Maintenance" class="font-weight-bold">Bukti Maintenance</label>
                                            <input type="file" class="form-control" id="Bukti_Maintenance" name="Bukti_Maintenance[]" multiple>
                                            <small class="form-text text-muted">Anda dapat memilih beberapa file sekaligus.</small>
                                        </div>
                        
                                        <!-- Durasi Maintenance -->
                                        <div id="durasiField" class="col-md-6 mb-3">
                                            <label for="Durasi_Maintenance" class="font-weight-bold">Durasi Maintenance (Jam)</label>
                                            <input type="number" class="form-control" id="Durasi_Maintenance" name="Durasi_Maintenance" min="0" placeholder="Masukkan Durasi (jam)">
                                        </div>
                        
                                        <!-- Submit Button -->
                                        <div class="col-md-12 text-end mt-4">
                                            <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        
                    </div>
                </div>
            </div>
        </div>

        <script>
            function toggleFields() {
                const statusAsset = document.getElementById('Status_Asset').value;
        
                const catatanField = document.getElementById('catatanField');
                const approvalByField = document.getElementById('approvalByField');
                const statusApprovalField = document.getElementById('statusApprovalField');
                const buktiField = document.getElementById('buktiField');
                const durasiField = document.getElementById('durasiField');
                const statusApproval = document.getElementById('Status_Approval').value;
        
                // Default: Sembunyikan semua field
                catatanField.style.display = 'none';
                approvalByField.style.display = 'none';
                statusApprovalField.style.display = 'none';
                buktiField.style.display = 'none';
                durasiField.style.display = 'none';
        
                // Jika Status_Asset = 'Berfungsi Baik', hanya tampilkan Bukti Maintenance
                if (statusAsset === 'Berfungsi Baik') {
                    buktiField.style.display = 'block';
                    catatanField.style.display = 'block';

                }
        
                // Jika Status_Asset = 'Rusak', tampilkan Catatan, Bukti Maintenance, dan Durasi Maintenance
                if (statusAsset === 'Rusak') {
                    catatanField.style.display = 'block';
                    buktiField.style.display = 'block';
                    durasiField.style.display = 'block';
                }
        
                // Jika Status_Asset = 'Hilang'
                if (statusAsset === 'Hilang') {
                    catatanField.style.display = 'block';
                    approvalByField.style.display = 'block';
                    statusApprovalField.style.display = 'block';
                    durasiField.style.display = 'block';
                    document.getElementById('Approval_By').readOnly = true;
                    document.getElementById('Status_Approval').readOnly = true;
                }
        
                // Jika Status_Asset = 'Dihancurkan'
                if (statusAsset === 'Dihancurkan') {
                    catatanField.style.display = 'block';
                    approvalByField.style.display = 'block';
                    statusApprovalField.style.display = 'block';
                    durasiField.style.display = 'block';
        
                    document.getElementById('Approval_By').readOnly = true;
                    document.getElementById('Status_Approval').readOnly = true;
        
                    // Bukti Maintenance hanya tampil jika sudah disetujui
                    if (statusApproval === 'Disetujui') {
                        buktiField.style.display = 'block';
                    } else {
                        buktiField.style.display = 'none';
                    }
                }
            }
        
            // Jalankan fungsi saat halaman dimuat
            document.addEventListener('DOMContentLoaded', function () {
                toggleFields();
            });
        
            // Jalankan saat dropdown Status Asset berubah
            document.getElementById('Status_Asset').addEventListener('change', toggleFields);
        </script>
        
        

        {{-- <script>
            function toggleFields() {
                const statusAsset = document.getElementById('Status_Asset').value;
        
                const catatanField = document.getElementById('catatanField');
                const approvalByField = document.getElementById('approvalByField');
                const statusApprovalField = document.getElementById('statusApprovalField');
                const buktiField = document.getElementById('buktiField');
                const durasiField = document.getElementById('durasiField');
        
                // Default: Sembunyikan semua field
                catatanField.style.display = 'none';
                approvalByField.style.display = 'none';
                statusApprovalField.style.display = 'none';
                buktiField.style.display = 'none';
                durasiField.style.display = 'none';
        
                // Jika Status_Asset = 'Berfungsi Baik', hanya tampilkan Bukti Maintenance
                if (statusAsset === 'Berfungsi Baik') {
                    buktiField.style.display = 'block';
                }
        
                // Jika Status_Asset = 'Rusak', tampilkan Catatan, Bukti Maintenance, dan Durasi Maintenance
                if (statusAsset === 'Rusak') {
                    catatanField.style.display = 'block';
                    buktiField.style.display = 'block';
                    durasiField.style.display = 'block';
                }
        
                // Jika Status_Asset = 'Hilang' atau 'Dihancurkan', tampilkan Catatan, Approval By, Status Approval, dan Durasi Maintenance
                if (statusAsset === 'Hilang' || statusAsset === 'Dihancurkan') {
                    catatanField.style.display = 'block';
                    approvalByField.style.display = 'block';
                    statusApprovalField.style.display = 'block';
                    durasiField.style.display = 'block';
        
                    // Set the Approval By and Status Approval fields to readonly
                    document.getElementById('Approval_By').readOnly = true;
                    document.getElementById('Status_Approval').readOnly = true;
                }
            }
        
            // Jalankan fungsi saat halaman dimuat
            document.addEventListener('DOMContentLoaded', function () {
                toggleFields();
            });
        
            // Jalankan saat dropdown Status Asset berubah
            document.getElementById('Status_Asset').addEventListener('change', toggleFields);
        </script>
         --}}

                      
   
    {{-- <script>
        function toggleFields() {
    const statusAsset = document.getElementById('Status_Asset').value;

    const catatanField = document.getElementById('catatanField');
    const approvalByField = document.getElementById('approvalByField');
    const statusApprovalField = document.getElementById('statusApprovalField');
    const buktiField = document.getElementById('buktiField');
    const durasiField = document.getElementById('durasiField');

    // Default: Sembunyikan semua field
    catatanField.style.display = 'none';
    approvalByField.style.display = 'none';
    statusApprovalField.style.display = 'none';
    buktiField.style.display = 'none';
    durasiField.style.display = 'none';

    // Jika Status_Asset = 'Berfungsi Baik', hanya tampilkan Bukti Maintenance
    if (statusAsset === 'Berfungsi Baik') {
        buktiField.style.display = 'block';
    }

    // Jika Status_Asset = 'Rusak', tampilkan Catatan, Bukti Maintenance, dan Durasi Maintenance
    if (statusAsset === 'Rusak') {
        catatanField.style.display = 'block';
        buktiField.style.display = 'block';
        durasiField.style.display = 'block';
    }

    // Jika Status_Asset = 'Hilang' atau 'Dihancurkan', tampilkan Catatan, Approval By, Status Approval, dan Durasi Maintenance
    if (statusAsset === 'Hilang' || statusAsset === 'Dihancurkan') {
        catatanField.style.display = 'block';
        approvalByField.style.display = 'block';
        statusApprovalField.style.display = 'block';
        durasiField.style.display = 'block';

        // Set the Approval By and Status Approval fields to readonly
        document.getElementById('Approval_By').readOnly = true;
        document.getElementById('Status_Approval').readOnly = true;
    }
}

// Jalankan fungsi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function () {
    toggleFields();
});

// Jalankan saat dropdown Status Asset berubah
document.getElementById('Status_Asset').addEventListener('change', toggleFields);

    </script> --}}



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
                    window.location.href = '{{ route("Admin.AdminDetailPR") }}'; // Redirect after confirmation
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

    <script>
        document.getElementById('po-form').addEventListener('submit', function (e) {
            e.preventDefault(); // Mencegah reload halaman
    
            const form = e.target;
            const formData = new FormData(form);
    
            fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.redirect_url) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'Lihat Detail',
                    }).then(result => {
                        if (result.isConfirmed) {
                            window.location.href = data.redirect_url;
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Terjadi kesalahan.',
                        icon: 'error',
                        confirmButtonText: 'OK',
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat mengirim data.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                });
                console.error(error);
            });
        });
    </script>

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