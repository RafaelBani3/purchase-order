<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>PCI Procurement - Dashboard Admin</title>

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

    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    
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
                    <img src="../Asset/images/logo.svg" class="me-2" alt="logo" />
                </a>
                {{-- Mini Logo --}}
                <a class="navbar-brand brand-logo-mini" href="index.html">
                    <img src="../Asset/images/logo-mini.svg" alt="logo" />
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
                            <img src="../Asset/images/faces/face28.jpg" alt="profile" />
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

        {{-- CONTENT SECTION --}}
        <div class="main-panel">
            <div class="content-wrapper">
                
                <h2>Detail Purchase Request </h2>
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Purchase Orders</li>
                            </ol>
                        </nav>
                    </div>

                    {{-- Table PR "Semua data PR selain Menunggu Approval"--}}
                    <div class="card mt-5">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h4 class="font-weight-bold text-primary">Create RFQ For Purchase Requests</h4>
                        </div>

                        {{-- Show Entries and Search Filter --}}
                        <div class="row mt-3 px-4">
                            <div class="col-md-4">
                                <label>Show 
                                    <select id="entriesSelect" class="form-select form-select-sm d-inline-block ml-1 mr-1 mb-4" style="width: 60px;">
                                        <option value="5">5</option>
                                        <option value="20">20</option>
                                        <option value="50">50</option>
                                        <option value="70">70</option>
                                        <option value="100">100</option>
                                    </select> entries
                                </label>
                            </div>
                            
                            {{-- Search Bar --}}
                            <div class="col-md-8 text-end">
                                <label>
                                    Search: 
                                    <input type="text" id="searchInput" class="form-control form-control-sm d-inline-block" style="width: auto; height: 40px;">
                                </label>
                            </div>
                            
                        </div>

                        {{-- Table --}}
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush" id="purchaseRequestsTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center table-max-width" onclick="sortTable(2)" style="cursor: pointer;">PR Code</th>
                                        <th class="text-center" style="cursor: pointer;">Date Created</th>
                                        <th class="text-center" style="cursor: pointer;">Required Date</th>
                                        <th class="text-center">PR Purpose</th>
                                        <th class="text-center">PR Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($purchaseRequests as $pr)
                                        <tr>
                                            <td class="text-center pr-code">{{ $pr->Kode_PR }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($pr->created_at)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($pr->Tanggal_Diperlukan)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ $pr->Tujuan_PR }}</td>
                                            <td class="text-center">
                                                @php
                                                    $statusColor = [
                                                        'Menunggu Approval' => 'bg-warning',
                                                        'DiSetujui' => 'bg-success',
                                                        'Pending' => 'bg-warning',
                                                        'DiProses' => 'bg-primary',
                                                        'Terdapat Keluhan' => 'bg-secondary',
                                                        'Ditolak' => 'bg-danger',
                                                        'Selesai' => 'bg-info',
                                                    ];

                                                    $statusTranslation = [
                                                        'Menunggu Approval' => 'Pending Approval',
                                                        'DiSetujui' => 'Approved',
                                                        'Pending' => 'RFQ Process',
                                                        'DiProses' => 'In Process',
                                                        'Terdapat Keluhan' => 'Issue Reported',
                                                        'Ditolak' => 'Rejected',
                                                        'Selesai' => 'Completed',
                                                    ];
                                                @endphp
                                                <span class="badge {{ $statusColor[$pr->Status_PR] ?? 'bg-light' }} text-white fw-bold">
                                                    {{ $statusTranslation[$pr->Status_PR] ?? $pr->Status_PR }}
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <a href="{{ route('Admin.DetailPR', ['id' => $pr->Kode_PR]) }}" class="btn btn-info btn-sm text-white">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No Data Available</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div>
                                Showing <span id="showingFromRFQ">{{ $purchaseRequests->firstItem() }}</span> to 
                                <span id="showingToRFQ">{{ $purchaseRequests->lastItem() }}</span> of 
                                <span id="totalEntriesRFQ">{{ $purchaseRequests->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item @if($purchaseRequests->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $purchaseRequests->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    @foreach ($purchaseRequests->getUrlRange(1, $purchaseRequests->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $purchaseRequests->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                    <li class="page-item @if(!$purchaseRequests->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $purchaseRequests->nextPageUrl() }}" aria-label="Next">
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    {{-- END TABLE --}}


                    {{-- TABLE 2 --}}
                    <!-- CARD FOR RFQ RESULTS -->
                    <div class="card mt-5">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h4 class="font-weight-bold text-primary">RFQ Results</h4>
                            <div class="text-right">
                                {{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#filterModalRFQ">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button> --}}
                            </div>
                        </div>
                    
                        <div class="row mt-3 px-4">
                            <div class="col-md-4">
                                <label>Show 
                                    <select id="entriesSelectRFQ" class="form-select form-select-sm d-inline-block ml-1 mr-1 mb-4" style="width: 60px;">
                                        <option value="5">5</option>
                                        <option value="20">20</option>
                                        <option value="50">50</option>
                                        <option value="70">70</option>
                                        <option value="100">100</option>
                                    </select> entries
                                </label>
                            </div>
                            
                            <div class="col-md-8 text-end">
                                <label>
                                    Search: 
                                    <input type="text" id="searchInputRFQ" class="form-control form-control-sm d-inline-block" style="width: auto; height: 40px;">
                                </label>
                            </div>
                        </div>
                    
                        <div class="table-responsive pt-5">
                            <table class="table align-items-center table-flush" id="rfqResultsTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">RFQ ID</th>
                                        <th class="text-center">Date Sent</th>
                                        <th class="text-center">Details</th>
                                        <th class="text-center">RFQ Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if ($quotes->isEmpty())
                                        <tr id="noDataMessage">
                                            <td colspan="6" class="text-center text-muted">No Data Available</td>
                                        </tr>
                                    @else
                                        @foreach ($quotes as $index => $quote)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td class="text-center">{{ $quote->Kode_RFQ }}</td>
                                                <td class="text-center">{{ \Carbon\Carbon::parse($quote->date_sent)->format('d-m-Y') }}</td>
                                                <td>
                                                    <table class="table table-bordered">
                                                        <thead class="table-secondary">
                                                            <tr>
                                                                <th class="text-center">Nama Barang</th>
                                                                <th class="text-center">Jumlah Barang</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($quote->details as $detail)
                                                                <tr>
                                                                    <td>{{ $detail->masterBarang->Nama_Barang }}</td>
                                                                    <td class="text-center">{{ $detail->Jumlah_Barang }} {{ $detail->Satuan }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $status = $quote->Status_RFQ;
                                                        $badgeClass = match($status) {
                                                            'Pending' => 'bg-warning text-dark',
                                                            'Accepted' => 'bg-success',
                                                            'Rejected' => 'bg-danger',
                                                            'Negotiating' => 'bg-info text-white',
                                                            'Completed' => 'bg-primary',
                                                            'On Process' => 'bg-secondary',
                                                            default => 'bg-light text-dark',
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">
                                                        {{ $status }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('Admin.RFQVendors', ['Kode_RFQ' => $quote->Kode_RFQ]) }}" class="btn btn-info btn-sm text-white">
                                                        <i class="fas fa-eye"></i> View Quote
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div>
                                Showing <span id="showingFromRFQ">{{ $quotes->firstItem() }}</span> to 
                                <span id="showingToRFQ">{{ $quotes->lastItem() }}</span> of 
                                <span id="totalEntriesRFQ">{{ $quotes->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item @if($quotes->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $quotes->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    @foreach ($quotes->getUrlRange(1, $quotes->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $quotes->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                    <li class="page-item @if(!$quotes->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $quotes->nextPageUrl() }}" aria-label="Next">
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    
                    {{-- END TABLE 2 --}}


                    {{-- TABEL DATA PO YANG BERSTATUS SEMUANYA YANG SUDAH JADI PO --}}
                    <div class="card mt-5">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h4 class="font-weight-bold text-primary">Data Purchase Orders</h4>
                            <!-- Button untuk buka Modal/Pop-UP -->
                            <div class="text-right">
                            </div>
                        </div>

                        {{-- Show Entries and Search Filter --}}
                        <div class="row mt-3 px-4">
                            <div class="col-md-4">
                                <label>Show 
                                    <select id="entriesSelect" class="form-select form-select-sm d-inline-block ml-1 mr-1 mb-4" style="width: 60px;">
                                        <option value="5">5</option>
                                        <option value="20">20</option>
                                        <option value="50">50</option>
                                        <option value="70">70</option>
                                        <option value="100">100</option>
                                    </select> entries
                                </label>
                            </div>

                            {{-- Search Bar --}}
                            <div class="col-md-8 text-end p-2">
                                <label class="mr-5">
                                    Search: 
                                    <input type="text" id="searchInputPO" class="form-control form-control-sm d-inline-block" style="width: auto; height: 40px;">
                                </label>

                                <label>Filter by Status: 
                                    <select id="statusFilter" class="form-select form-select-sm">
                                        <option value="">All Status</option>
                                        <option value="Menunggu Approval">Menunggu Approval</option>
                                        <option value="DiSetujui">DiSetujui</option>
                                        <option value="DiProses">DiProses</option>
                                        <option value="Terdapat Keluhan">Terdapat Keluhan</option>
                                        <option value="Ditolak">Ditolak</option>
                                        <option value="Selesai">Selesai</option>
                                        <option value="Dalam Pengiriman">Dalam Pengiriman</option>
                                    </select>
                                </label>
                            </div>

                        </div>

                        {{-- Table --}}
                        <div class="table-responsive pt-5">
                            <table class="table align-items-center table-flush" id="purchaseOrdersTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center">PO Code</th>
                                        <th class="text-center">Date Created</th>
                                        <th class="text-center">Required Date</th>
                                        <th class="text-center">PO Purpose</th>
                                        <th class="text-center">PO Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                            
                                <tbody>
                                    @forelse ($purchaseOrders as $order)
                                        <tr>
                                            <td class="text-center">{{ $order->Kode_PO }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($order->Tanggal_Diperlukan)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ $order->Tujuan_PO }}</td>
                                            <td class="text-center">
                                                @php
                                                    $statusColor = [
                                                        'Menunggu Approval' => 'bg-warning',
                                                        'DiSetujui' => 'bg-success',
                                                        'DiProses' => 'bg-primary',
                                                        'Terdapat Keluhan' => 'bg-secondary',
                                                        'Ditolak' => 'bg-danger',
                                                        'Selesai' => 'bg-info',
                                                        'Dalam Pengiriman' => 'bg-success'
                                                    ];
                                                @endphp
                                                <span class="badge {{ $statusColor[$order->Status_PO] ?? 'bg-light' }} text-white fw-bold">
                                                    {{ $order->Status_PO }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('Admin.DetailPO', ['id' => $order->Kode_PO]) }}" class="btn btn-info btn-sm text-white">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No Data Available</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        {{-- Custom Pagination --}}
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div>
                                Showing <span id="showingFrom">{{ $purchaseOrders->firstItem() }}</span> to 
                                <span id="showingTo">{{ $purchaseOrders->lastItem() }}</span> of 
                                <span id="totalEntries">{{ $purchaseOrders->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <!-- Previous Button -->
                                    <li class="page-item @if($purchaseOrders->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $purchaseOrders->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>

                                    <!-- Page Numbers -->
                                    @foreach ($purchaseOrders->getUrlRange(1, $purchaseOrders->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $purchaseOrders->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach

                                    <!-- Next Button -->
                                    <li class="page-item @if(!$purchaseOrders->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $purchaseOrders->nextPageUrl() }}" aria-label="Next">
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

    {{-- Script Search PO Code dan Filter Status --}}
    <script>
        // Search PO Code
        document.getElementById("searchInputPO").addEventListener("keyup", function () {
            let searchValue = this.value.toLowerCase();
            let rows = document.querySelectorAll("#purchaseOrdersTable tbody tr");

            rows.forEach(row => {
                let poCodeCell = row.querySelector("td:nth-child(1)"); // Mencari PO Code pada kolom pertama
                if (poCodeCell) {
                    let poCode = poCodeCell.innerText.toLowerCase();
                    if (poCode.includes(searchValue)) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                }
            });
        });

        // Filter berdasarkan Status PO
        document.getElementById("statusFilter").addEventListener("change", function () {
            let selectedStatus = this.value.toLowerCase();
            let rows = document.querySelectorAll("#purchaseOrdersTable tbody tr");

        rows.forEach(row => {
            let statusCell = row.querySelector("td:nth-child(5)"); // Status ada di kolom ke-5
            if (statusCell) {
                let statusText = statusCell.innerText.toLowerCase();
                if (selectedStatus === "" || statusText.includes(selectedStatus)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        });
    });
</script>

    {{-- Script Filter Table 2 --}}
    <script>
        document.getElementById("applyFilter").addEventListener("click", function () {
            let statusFilter = document.getElementById("statusFilter").value.trim();  
            let monthFilter = document.getElementById("monthFilter").value.trim();    
            let yearFilter = document.getElementById("yearFilter").value.trim();      

            let rows = document.querySelectorAll("#rfqResultsTable tbody tr"); 
            let noDataMessage = document.getElementById("noDataMessage");

            let dataFound = false; 

            rows.forEach(row => {
                let statusElement = row.querySelector("td:nth-child(5) span"); 
                let dateSent = row.querySelector("td:nth-child(3)").innerText.trim();  

                if (!statusElement) return; 

                let status = statusElement.innerText.trim();  
                let [day, month, year] = dateSent.split("-"); 

                let statusMatch = (!statusFilter || status === statusFilter);
                let monthMatch = (!monthFilter || month === monthFilter);
                let yearMatch = (!yearFilter || year === yearFilter);

                if (statusMatch && monthMatch && yearMatch) {
                    row.style.display = ""; 
                    dataFound = true; 
                } else {
                    row.style.display = "none"; 
                }
            });

            // Jika tidak ada data, tampilkan pesan "No Data Available"
            if (!dataFound) {
                if (!noDataMessage) {
                    noDataMessage = document.createElement("tr");
                    noDataMessage.id = "noDataMessage";
                    noDataMessage.innerHTML = `<td colspan="6" class="text-center text-muted">No Data Available</td>`;
                    document.querySelector("#rfqResultsTable tbody").appendChild(noDataMessage);
                }
                noDataMessage.style.display = "";
            } else if (noDataMessage) {
                noDataMessage.style.display = "none";
            }
        });

    </script>
    
    {{-- Script Search Untuk Table 2 --}}
    <script>
        document.getElementById("searchInputRFQ").addEventListener("keyup", function () {
            let searchValue = this.value.toLowerCase();
            let rows = document.querySelectorAll("#rfqResultsTable tbody tr");
    
            rows.forEach(row => {
                let found = false;
                row.querySelectorAll("td").forEach(cell => {
                    if (cell.innerText.toLowerCase().includes(searchValue)) {
                        found = true;
                    }
                });
                row.style.display = found ? "" : "none";
            });
        });
    </script>




    @if(session('success'))
    <script>
        Swal.fire({
            title: "Success!",
            text: "{{ session('success') }}",
            icon: "success",
            confirmButtonText: "OK"
        });
    </script>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                showConfirmButton: true
            });
        </script>
    @elseif (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                showConfirmButton: true
            });
        </script>
    @endif

    {{-- MIDDLEWARE POP UP --}}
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

        {{-- SEARCHBAR TABLE 1 --}}
    <script>
        document.getElementById('searchInput').addEventListener('input', function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#purchaseRequestsTable tbody tr');

            rows.forEach(row => {
                const prCode = row.querySelector('.pr-code').textContent.toLowerCase();
                if (prCode.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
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
  </body>
</html>