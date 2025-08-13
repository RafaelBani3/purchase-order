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
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('Admin.dashboard') }}">
                            <i class="mdi mdi-view-dashboard menu-icon"></i>

                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                
                    {{-- Purchase Order Button --}}
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('Admin.POPage') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/shopping-cart.svg') }}" width="20px" height="20px">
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
                    <h2>RFQ FROM VENDOR</h2>
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Purchase Request</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">RFQ Process</li>
                        </ol>
                    </nav>

                    <!-- BACK BUTTON -->
                    <a href="{{ route('Admin.DetailPR', ['id' => $rfq->Kode_PR]) }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    
                    
                        <!-- CARD FOR RFQ RESULTS -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-success text-white fw-bold">
                                <h5 class="mt-3">RFQ FROM VENDOR</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th class="text-center">ID RFQ Vendor</th>
                                                <th class="text-center">Vendor Name</th>
                                                {{-- <th class="text-center">VAT (%)</th> --}}
                                                <th class="text-center">Shipping Cost</th>
                                                <th class="text-center">Discount (%)</th>
                                                <th class="text-center">Total Harga</th>
                                                <th class="text-center">Status</th>

                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($rfqVendors->count() == 0)
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">BELUM ADA PENAWARAN</td>
                                                </tr>
                                            @else
                                                @foreach($rfqVendors as $index => $rfqVendor)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                                                    <input type="hidden" name="Kode_PR" value="{{ $rfqVendor->Kode_PR }}">
                                                    <input type="hidden" name="Kode_Vendor" value="{{ $rfqVendor->Kode_Vendor }}">
                        
                                                    <td class="text-center text-primary" name="Kode_RFQ_Vendor">{{ $rfqVendor->Kode_RFQ_Vendor }}</td>
                                                    <td class="text-center">{{ $rfqVendor->vendor->Nama_Vendor ?? 'No Vendor' }}</td>
                                                    {{-- <td class="text-center">{{ number_format($rfqVendor->VAT, 2) }}</td> --}}
                                                    <td class="text-end">Rp {{ number_format($rfqVendor->Shipping_Cost, 2) }}</td>
                                                    <td class="text-center">{{ number_format($rfqVendor->Discount_Percentage, 2) }}</td>
                                                    <td class="text-end">Rp {{ number_format($rfqVendor->rfqVendorDetails->sum('Total_Harga'), 2) }}</td>
                                                    <td class="text-center">
                                                        @if($rfqVendor->Status_RFQ_Vendor == 'Pending')
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                        @elseif($rfqVendor->Status_RFQ_Vendor == 'Accepted')
                                                            <span class="badge bg-success">Accepted</span>
                                                        @elseif($rfqVendor->Status_RFQ_Vendor == 'Rejected')
                                                            <span class="badge bg-danger">Rejected</span>
                                                        @elseif($rfqVendor->Status_RFQ_Vendor == 'Negotiating')
                                                            <span class="badge bg-info text-white">Negotiating</span>
                                                        @elseif($rfqVendor->Status_RFQ_Vendor == 'Completed')
                                                            <span class="badge bg-primary">Completed</span>
                                                        @else
                                                            <span class="badge bg-secondary">Unknown</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group">
                                                            <a href="{{ route('Admin.RFQVendorDetails', ['Kode_RFQ_Vendor' => $rfqVendor->Kode_RFQ_Vendor]) }}" 
                                                               class="btn btn-sm btn-primary text-white">
                                                                Details
                                                            </a>
                                                        </div>
                                                        
                                                        {{-- <div class="btn-group">
                                                            <!-- Tombol Details -->
                                                            <button class="btn btn-sm btn-primary text-white"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#detailsModal{{ $rfqVendor->Kode_RFQ_Vendor }}"
                                                                onclick="console.log('Modal ID: #detailsModal{{ $rfqVendor->Kode_RFQ_Vendor }}')">
                                                                Details
                                                            </button>
                                                        </div>
                                                        
                                                        <div class="btn-group">
                                                            @if($rfqVendor->Status_RFQ_Vendor == 'Negotiating' || $rfqVendor->Status_RFQ_Vendor == 'Pending')
                                                                <!-- Tombol Ajukan Penawaran -->
                                                                <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" 
                                                                data-bs-target="#negotiationModal{{ $rfqVendor->Kode_RFQ_Vendor }}{{ $loop->index }}"
                                                                >
                                                                    Ajukan Penawaran
                                                                </button>
                                                            @endif
                                                        </div> --}}
                                                    
                                                        <div class="btn-group">
                                                            @if($rfqVendor->Status_RFQ_Vendor == 'Accepted')
                                                                <!-- Tombol Create PO -->
                                                                <a href="{{ route('Admin.CreatePO', [
                                                                    'Kode_PR' => $rfqVendor->Kode_PR ?? '',
                                                                    'Kode_RFQ' => $rfqVendor->Kode_RFQ ?? '',
                                                                    'Kode_Vendor' => $rfqVendor->Kode_Vendor ?? ''
                                                                ]) }}" class="btn btn-sm btn-success text-white">
                                                                    Create PO
                                                                </a>
                                                            @endif
                                                            
                                                        </div> 
                                                    </td>
                                                    
                                                </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- <!-- CARD FOR RFQ NEGOTIATIONS -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning text-white fw-bold">
                                <h5 class="mt-3">RFQ NEGOTIATIONS</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th class="text-center">ID RFQ Negotiation</th>
                                                <th class="text-center">Vendor Name</th>
                                                <th class="text-center">Admin Price Offer</th>
                                                <th class="text-center">Vendor Price Offer</th>
                                                <th class="text-center">Shipping Cost</th>
                                                <th class="text-center">Discount (%)</th>
                                                <th class="text-center">Created By</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody> 
                                            @if ($rfqVendors->count() == 0)
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted">BELUM ADA PENAWARAN</td>
                                                </tr>
                                            @else
                                                @foreach($rfqNegotiations as $index => $negotiation)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center text-primary">{{ $negotiation->Kode_RFQ_Negotiation }}</td>
                                                    <td class="text-center">{{ $negotiation->vendor->Nama_Vendor ?? 'No Vendor' }}</td>
                                                    <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Admin, 2) }}</td>
                                                    <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Vendor, 2) }}</td>
                                                    <td class="text-end">Rp {{ number_format($negotiation->Shipping_Cost, 2) }}</td>
                                                    <td class="text-center">{{ number_format($negotiation->Discount, 2) }}</td>
                                                    <td class="text-center">
                                                        @if($negotiation->Role == 'Admin')
                                                            <span class="badge bg-primary">{{ $negotiation->Role }}</span>
                                                        @elseif($negotiation->Role == 'Vendor')
                                                            <span class="badge bg-success">{{ $negotiation->Role }}</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ $negotiation->Role }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge {{ $negotiation->Status == 'Negotiation Ongoing' ? 'bg-info' : ($negotiation->Status == 'Finalized' ? 'bg-success' : 'bg-danger') }}">
                                                            {{ $negotiation->Status }}
                                                        </span>
                                                    </td>
                                                    
                                                </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> --}}
                        <!-- CARD FOR RFQ NEGOTIATIONS -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning text-white fw-bold">
                                <h5 class="mt-3">RFQ NEGOTIATIONS</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th class="text-center">ID RFQ Negotiation</th>
                                                <th class="text-center">Vendor Name</th>
                                                <th class="text-center">Admin Price Offer</th>
                                                <th class="text-center">Vendor Price Offer</th>
                                                <th class="text-center">Shipping Cost</th>
                                                <th class="text-center">Discount (%)</th>
                                                <th class="text-center">Created By</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody> 
                                            @if ($rfqVendors->count() == 0)
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted">BELUM ADA PENAWARAN</td>
                                                </tr>
                                            @else
                                                @foreach($rfqNegotiations as $index => $negotiation)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center text-primary">{{ $negotiation->Kode_RFQ_Negotiation }}</td>
                                                    <td class="text-center">{{ $negotiation->vendor->Nama_Vendor ?? 'No Vendor' }}</td>
                                                    <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Admin, 2) }}</td>
                                                    <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Vendor, 2) }}</td>
                                                    <td class="text-end">Rp {{ number_format($negotiation->Shipping_Cost, 2) }}</td>
                                                    <td class="text-center">{{ number_format($negotiation->Discount, 2) }}</td>
                                                    <td class="text-center">
                                                        @if($negotiation->Role == 'Admin')
                                                            <span class="badge bg-primary">{{ $negotiation->Role }}</span>
                                                        @elseif($negotiation->Role == 'Vendor')
                                                            <span class="badge bg-success">{{ $negotiation->Role }}</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ $negotiation->Role }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge {{ $negotiation->Status == 'Negotiation Ongoing' ? 'bg-info' : ($negotiation->Status == 'Finalized' ? 'bg-success' : 'bg-danger') }}">
                                                            {{ $negotiation->Status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
    
                        {{-- Custom Pagination --}}
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div>
                                Showing <span id="showingFrom">{{ $rfqNegotiations->firstItem() }}</span> to 
                                <span id="showingTo">{{ $rfqNegotiations->lastItem() }}</span> of 
                                <span id="totalEntries">{{ $rfqNegotiations->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <!-- Previous Button -->
                                    <li class="page-item @if($rfqNegotiations->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $rfqNegotiations->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <!-- Page Numbers -->
                                    @foreach ($rfqNegotiations->getUrlRange(1, $rfqNegotiations->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $rfqNegotiations->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                    <!-- Next Button -->
                                    <li class="page-item @if(!$rfqNegotiations->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $rfqNegotiations->nextPageUrl() }}" aria-label="Next">
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </div>


    <!-- Modal untuk menampilkan Detail Barang -->
    @foreach($rfqVendors as $rfqVendor)
    <div class="modal fade" id="detailsModal{{ $rfqVendor->Kode_RFQ_Vendor }}" tabindex="-1" aria-labelledby="detailsModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}">RFQ Vendor Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped table-bordered">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th>Item Name</th>
                                <th>Brand</th>
                                <th>Specification</th>
                                <th>Warranty</th>
                                <th>Quantity</th>
                                <th>Price Per Unit</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                                <input type="text" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                                <input type="text" name="Kode_PR" value="{{ $rfqVendor->Kode_PR }}">
                                <input type="text" name="Kode_Vendor" value="{{ $rfqVendor->Kode_Vendor }}">

                            @php
                                $subtotal = 0;
                                $discountPercentage = $rfqVendor->Discount_Percentage; // Ambil nilai diskon dari database
                                $shippingCost = $rfqVendor->Shipping_Cost; // Ambil biaya pengiriman dari database
                            @endphp
                            @foreach($rfqVendor->rfqVendorDetails as $detail)
                            @php
                                $totalPrice = $detail->Jumlah_Barang * $detail->Harga_Barang;
                                $subtotal += $totalPrice;
                            @endphp
                            <tr>
                                <input type="text" name="Kode_RFQ_Vendor_details" value="{{ $detail->Kode_RFQ_Vendor_details }}">

                                <td>{{ $detail->Nama_Barang }}</td>
                                <td>{{ $detail->Brand }}</td>
                                <td>{{ $detail->catatan_barang }}</td>
                                <td>{{ $detail->Garansi }}</td>
                                <td class="text-center">{{ $detail->Jumlah_Barang }}</td>
                                <td class="text-end">Rp {{ number_format($detail->Harga_Barang, 2) }}</td>
                                <td class="text-end">Rp {{ number_format($totalPrice, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            @php
                                // Hitung Discount Amount
                                $discountAmount = $subtotal * ($discountPercentage / 100);
                                // Hitung Subtotal setelah Diskon
                                $subtotalAfterDiscount = $subtotal - $discountAmount;
                                // Hitung VAT Amount (12%)
                                $vatAmount = $subtotalAfterDiscount * 0.12;
                                // Hitung Total sebelum Shipping Cost
                                $totalBeforeShipping = $subtotalAfterDiscount + $vatAmount;
                                // Hitung Grand Total (dengan Shipping Cost)
                                $grandTotal = $totalBeforeShipping + $shippingCost;
                            @endphp
                            <tr class="table-secondary">
                                <th colspan="6" class="text-end">Subtotal</th>
                                <th class="text-end">Rp {{ number_format($subtotal, 2) }}</th>
                            </tr>
                            <tr class="table-secondary">
                                <th colspan="6" class="text-end">Discount ({{ $discountPercentage }}%)</th>
                                <th class="text-end">Rp {{ number_format($discountAmount, 2) }}</th>
                            </tr>
                            <tr class="table-secondary">
                                <th colspan="6" class="text-end">Subtotal After Discount</th>
                                <th class="text-end">Rp {{ number_format($subtotalAfterDiscount, 2) }}</th>
                            </tr>
                            <tr class="table-secondary">
                                <th colspan="6" class="text-end">VAT (12%)</th>
                                <th class="text-end">Rp {{ number_format($vatAmount, 2) }}</th>
                            </tr>
                            <tr class="table-secondary">
                                <th colspan="6" class="text-end">Shipping Cost</th>
                                <th class="text-end">Rp {{ number_format($shippingCost, 2) }}</th>
                            </tr>
                            <tr class="table-secondary">
                                <th colspan="6" class="text-end">Grand Total</th>
                                <th class="text-end">Rp {{ number_format($grandTotal, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                    {{-- {{ route('accept.rfq.vendor') }} --}}
                    <form action="" method="POST">
                        @csrf
                        <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                        <button type="submit" class="btn btn-success">Accept</button>
                    </form>

                    <button type="button" class="btn btn-danger" onclick="rejectNegotiation('{{ $rfqVendor->Kode_RFQ_Vendor }}')">Reject</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
        
    {{-- MODAL UNTUK NEGOSIASI --}}
    {{-- @foreach ($rfqVendors as $rfqVendor)
        <div class="modal fade" id="negotiationModal{{ $rfqVendor->Kode_RFQ_Vendor }}" tabindex="-1" aria-labelledby="negotiationModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="negotiationModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}">Ajukan Negosiasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{ route('Admin.SubmitNegotiations') }}">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                            <input type="hidden" name="Kode_Vendor" value="{{ $rfqVendor->Kode_Vendor }}">
                            <input type="hidden" name="Kode_RFQ" value="{{ $rfqVendor->Kode_RFQ }}">
                            <input type="hidden" name="Kode_PR" value="{{ $rfqVendor->Kode_PR }}">
                        
                            <!-- Tabel Barang -->
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Catatan Barang</th>
                                        <th>Harga Barang</th>
                                        <th>Harga Tawar Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($rfqVendor->rfqVendorDetails->isEmpty())
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Tidak ada Penawaran</td>
                                        </tr>
                                    @else
                                        @foreach ($rfqVendor->rfqVendorDetails as $detail)
                                            <tr>
                                                <td>{{ $detail->Nama_Barang }}</td>
                                                <td>{{ $detail->catatan_barang }}</td>
                                                <td>Rp {{ number_format($detail->Harga_Barang, 2) }}</td>
                                                <td>
                                                    <!-- Harga Tawar Admin per Barang -->
                                                    <input type="number" name="Harga_Tawar_Admin[{{ $detail->Kode_RFQ_Vendor_details }}]" class="form-control" step="0.01" required>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            
                             <!-- Shipping Cost -->
                            <div class="mb-3">
                                <label for="Shipping_Cost" class="form-label">Shipping Cost dari Vendor</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" value="Rp {{ number_format($rfqVendor->Shipping_Cost, 2) }}" readonly>
                                </div>
                                <label for="Shipping_Cost_Admin" class="form-label mt-2">Shipping Cost Admin</label>
                                <input type="number" name="Shipping_Cost" step="0.01" class="form-control" placeholder="Masukkan Shipping Cost Admin">
                            </div>

                            <!-- Discount -->
                            <div class="mb-3">
                                <label for="Discount_Vendor" class="form-label">Discount (%) dari Vendor</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" value="{{ number_format($rfqVendor->Discount_Percentage, 2) }}%" readonly>
                                </div>
                                <label for="Discount_Admin" class="form-label mt-2">Discount (%) Admin</label>
                                <input type="number" name="Discount" step="0.01" class="form-control" placeholder="Masukkan Discount Admin">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach --}}

        {{-- MODAL UNTUK NEGOSIASI --}}
        @foreach ($rfqVendors as $rfqVendor)
        {{ $rfqVendor->Kode_RFQ_Vendor }}
        <div class="modal fade" id="negotiationModal{{ $rfqVendor->Kode_RFQ_Vendor }}{{ $loop->index }}"
            tabindex="-1" aria-labelledby="negotiationModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="negotiationModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}">Ajukan Negosiasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{ route('Admin.SubmitNegotiations') }}">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                            <input type="hidden" name="Kode_Vendor" value="{{ $rfqVendor->Kode_Vendor }}">
                            <input type="hidden" name="Kode_RFQ" value="{{ $rfqVendor->Kode_RFQ }}">
                            <input type="hidden" name="Kode_PR" value="{{ $rfqVendor->Kode_PR }}">
                        
                            <!-- Tabel Barang -->
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Catatan Barang</th>
                                        <th>Harga Barang</th>
                                        <th>Harga Tawar Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($rfqVendor->rfqVendorDetails->isEmpty())
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Tidak ada Penawaran</td>
                                        </tr>
                                    @else
                                        @foreach ($rfqVendor->rfqVendorDetails as $detail)
                                            <tr>
                                                
                                                <input type="hidden" name="Kode_RFQ_Vendor_details[{{ $detail->Kode_RFQ_Vendor_details }}]" value="{{ $detail->Kode_RFQ_Vendor_details }}">
                                                                                    
                                                <td>{{ $detail->Nama_Barang }}</td>
                                                <td>{{ $detail->catatan_barang }}</td>
                                                <td>Rp {{ number_format($detail->Harga_Barang, 2) }}</td>
                                                <td>
                                                    <input 
                                                        type="text" 
                                                        name="Harga_Tawar_Admin[{{ $detail->Kode_RFQ_Vendor_details }}]"
                                                        class="form-control format-currency" 
                                                        placeholder="Masukkan Harga Tawar Admin" 
                                                        oninput="validateCurrencyInput(this)" 
                                                        onblur="formatToCurrency(this)" 
                                                        step="0.01" 
                                                        required>
                                                        {{-- <input type="number" name="Harga_Tawar_Admin[{{ $detail->Kode_RFQ_Vendor_details }}]" class="form-control" step="0.01" required> --}}

                                                
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            
                            <hr>
                            
                            <div class="row">
                                <!-- Shipping Cost -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="Shipping_Cost" class="form-label">Shipping Cost dari Vendor</label>
                                        <input 
                                            type="text" 
                                            class="form-control" 
                                            value="Rp {{ number_format($rfqVendor->Shipping_Cost, 2) }}" 
                                            readonly>
                                    </div>
                                </div>
                                <!-- Shipping Cost Admin -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="Shipping_Cost_Admin" class="form-label">Shipping Cost Admin</label>
                                        <input 
                                            type="text" 
                                            name="Shipping_Cost" 
                                            class="form-control format-currency" 
                                            placeholder="Masukkan Shipping Cost Admin" 
                                            oninput="validateCurrencyInput(this)" 
                                            onblur="formatToCurrency(this)">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <!-- Discount -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="Discount_Vendor" class="form-label">Discount (%) dari Vendor</label>
                                        <input 
                                            type="text" 
                                            class="form-control" 
                                            value="{{ number_format($rfqVendor->Discount_Percentage, 2) }}%" 
                                            readonly>
                                    </div>
                                </div>
                                <!-- Discount Admin -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="Discount_Admin" class="form-label">Discount (%) Admin</label>
                                        <input 
                                            type="text" 
                                            name="Discount" 
                                            class="form-control format-currency" 
                                            placeholder="Masukkan Discount Admin" 
                                            oninput="validateCurrencyInput(this)" 
                                            onblur="formatToCurrency(this)">
                                    </div>
                                </div>
                            </div>
                            

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach


<!-- Accept Modal -->
{{-- <div class="modal fade" id="acceptModal{{ $rfqVendor->Kode_RFQ_Vendor }}" tabindex="-1" aria-labelledby="acceptModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}" aria-hidden="true">
    
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="acceptModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}">Accept RFQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- {{ route('rfqVendor.accept', $rfqVendor->Kode_RFQ_Vendor) }} --}}
            {{-- <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    Are you sure you want to accept this RFQ Vendor?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Accept</button>
                </div>
            </form>
        </div>
    </div>
</div>  --}}


<!-- Reject Modal -->
{{-- <div class="modal fade" id="rejectModal{{ $rfqVendor->Kode_RFQ_Vendor }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}">Reject RFQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- {{ route('rfqVendor.reject', $rfqVendor->Kode_RFQ_Vendor) }} --}}
            {{-- <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    Are you sure you want to reject this RFQ Vendor?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div> --}} 

{{-- @foreach($rfqVendors as $rfqVendor)
<!-- Modal Negosiasi -->
<div class="modal fade" id="acceptModal{{ $rfqVendor->Kode_RFQ_Vendor }}" tabindex="-1" aria-labelledby="acceptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="acceptModalLabel">Negosiasi Harga RFQ Vendor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                    <div class="mb-3">
                        <label for="Harga_Barang" class="form-label">Harga Barang Baru</label>
                        <input type="number" name="Harga_Barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="Discount" class="form-label">Diskon (%)</label>
                        <input type="number" name="Discount" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="Shipping_Cost" class="form-label">Biaya Pengiriman</label>
                        <input type="number" name="Shipping_Cost" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="Spesifikasi" class="form-label">Spesifikasi Barang</label>
                        <textarea name="Spesifikasi" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach --}}
    
    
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



    <script src="{{ asset('Asset/vendors/js/vendor.bundle.base.js') }}"></script>
    
    <script src="{{ asset('Asset/vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('Asset/vendors/datatables.net/jquery.dataTables.js') }}"></script>

    <script src="assets/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
    <script src="assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js"></script>
    <script src="assets/js/dataTables.select.min.js"></script>
 
    <script src="{{ asset('Asset/js/off-canvas.js') }}"></script>
    <script src="{{ asset('Asset/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('Asset/js/template.js') }}"></script>
    <script src="{{ asset('Asset/js/todolist.js') }}"></script>
    <script src="{{ asset('Asset/js/settings.js') }}"></script>

    <script src="{{ asset('Asset/js/jquery.cookie.js') }}"></script>
    <script src="{{ asset('Asset/js/dashboard.js') }}"></script>
   <script src="assets/js/Chart.roundedBarCharts.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-3N6Lp8djl0UBG4Zc1Z9B43kbgD1fF2Fjix2eNk77/jXtBN61HCRlE5UcPeeoAjwI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

  </body>
</html>