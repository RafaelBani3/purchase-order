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
                                <a class="dropdown-item">
                                <i class="ti-settings text-primary"></i> Settings </a>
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
                        <a class="nav-link" href="{{ route('Manager.dashboard') }}">
                            <i class="mdi mdi-view-dashboard menu-icon"></i>
    
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                    
                    {{-- Purchase Request Button --}}
                    <li class="nav-item ">
                        <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                            <i class="mdi mdi-clipboard-check menu-icon"></i>
                            <span class="menu-title">Procurement<br>Approval</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse" id="ui-basic">
                            <ul class="nav flex-column sub-menu">
                                <li class="nav-item"> 
                                    <a class="nav-link" href="{{ route('Manager.PRApprovalPage') }}">
                                        PR Approval
                                    </a>
                                </li>  
                                <li class="nav-item"> 
                                    <a class="nav-link" href="{{ route('Manager.POApprovalPage') }}">
                                        PO Approval
                                    </a>
                                </li>  
                        </div>
                    </li>
    
                    {{-- Laporan PO Button --}}
                    <li class="nav-item active">
                        <a class="nav-link" href="index.html">
                            <img style="margin-right: 1rem" src="{{ asset('icon/file-text.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Laporan</br>Purchase Orders</span>
                        </a>
                    </li>
    
                  {{-- Employee Management Button --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('Manager.DataKaryawan') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/users.svg') }}" width="20px" height="20px">
                        <span class="menu-title">Employee</br>Management</span>
                    </a>
                </li>

                   {{-- Vendor Management Button --}}
                   <li class="nav-item">
                    <a class="nav-link" href="{{ route('Manager.VendorPage') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/office-3.svg') }}" width="20px" height="20px">
                        <span class="menu-title">Vendor</br>Management</span>
                    </a>
                </li>
    
                </ul>
            </nav>

            {{-- CONTENT SECTION --}}
            <div class="main-panel">
                {{-- <div class="content-wrapper">
                    <h2>Laporan Purchase Orders</h2>
                    <div class="container-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Manager</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Purchase Orders Data</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="card mt-0">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h4 class="font-weight-bold text-primary">Data Purchase Orders</h4>
                            <button class="btn btn-success text-white" data-bs-toggle="modal" data-bs-target="#exportModal">
                                <i class="fas fa-file-excel pr-4 text-white"></i> Export to Excel
                            </button>
                        </div>
                
                        <form method="get" action="{{ route('search.laporanpo') }}" class="row mt-3 px-4">
                            <div class="col-md-2 mb-3">
                                <label for="month">Month</label>
                                <select name="month" class="form-control form-control-sm" id="month">
                                    <option value="">All Month</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                    
                            <div class="col-md-2 mb-3">
                                <label for="year">Year</label>
                                <select name="year" class="form-control form-control-sm" id="year">
                                    <option value="">All Year</option>
                                    @foreach (range(date('Y'), date('Y') - 5) as $year)
                                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                    
                            <div class="col-md-2 mb-3">
                                <label for="project">Project</label>
                                <select name="project" class="form-control form-control-sm" id="project">
                                    <option value="">All Project</option>
                                    <option value="PT. PINANG COAL INDONESIA" {{ request('project') == 'PT. PINANG COAL INDONESIA' ? 'selected' : '' }}>PT. PINANG COAL INDONESIA</option>
                                    <option value="PT. PINANG EXPORT INDONESIA" {{ request('project') == 'PT. PINANG EXPORT INDONESIA' ? 'selected' : '' }}>PT. PINANG EXPORT INDONESIA</option>
                                    <option value="PT. EQUATORIAL BUMI PERSADA" {{ request('project') == 'PT. EQUATORIAL BUMI PERSADA' ? 'selected' : '' }}>PT. EQUATORIAL BUMI PERSADA</option>
                                    <option value="PT. ENERGI COAL PRIMA" {{ request('project') == 'PT. ENERGI COAL PRIMA' ? 'selected' : '' }}>PT. ENERGI COAL PRIMA</option>
                                </select>
                            </div>
                    
                            <div class="col-md-2 mb-3">
                                <label for="department">Department</label>
                                <select name="department" class="form-control form-control-sm" id="department">
                                    <option value="">All Department</option>
                                    <option value="IT" {{ request('department') == 'IT' ? 'selected' : '' }}>IT</option>
                                    <option value="TRADING" {{ request('department') == 'TRADING' ? 'selected' : '' }}>TRADING</option>
                                    <option value="FINANCE" {{ request('department') == 'FINANCE' ? 'selected' : '' }}>FINANCE</option>
                                    <option value="HUMAN RESOURCE" {{ request('department') == 'HUMAN RESOURCE' ? 'selected' : '' }}>HUMAN RESOURCE</option>
                                </select>
                            </div>
                    
                            <div class="col-md-2 mb-3">
                                <label for="status">Status</label>
                                <select name="status" class="form-control form-control-sm" id="status">
                                    <option value="">All Status</option>
                                    <option value="MENUNGGU APPROVAL" {{ request('status') == 'MENUNGGU APPROVAL' ? 'selected' : '' }}>MENUNGGU APPROVAL</option>
                                    <option value="SELESAI" {{ request('status') == 'SELESAI' ? 'selected' : '' }}>SELESAI</option>
                                    <option value="DIPROSES" {{ request('status') == 'DIPROSES' ? 'selected' : '' }}>DIPROSES</option>
                                </select>
                            </div>
                    
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>
                        </form>
                
                        <div class="table-responsive mt-4">
                            <table class="table align-items-center table-flush" id="poTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center">PO Code</th>
                                        <th class="text-center">Project Name</th>
                                        <th class="text-center">Department</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th> 
                                    </tr>
                                </thead>
                                <tbody id="poTableBody" class="text-center">
                                    @if($purchaseOrderData->isEmpty())
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                <i class="fas fa-exclamation-circle"></i> No Data Available!
                                            </td>
                                        </tr>
                                    @else
                                        @foreach($purchaseOrderData as $po)
                                            @php
                                                $kodePoParts = explode('-', $po->Kode_PO);
                                            @endphp
                                            @if(count($kodePoParts) === 4) 
                                                <tr>
                                                    <td class="text-primary">{{ $po->Kode_PO }}</td>
                                                    <td>{{ $po->Project_Name }}</td>
                                                    <td>{{ $po->Departement }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($po->Tanggal_PO_Dibuat)->translatedFormat('d F Y') }}</td>
                                                    <td><span class="badge bg-success">{{ $po->Status_PO }}</span></td>
                                                    <td>
                                                        <a href="{{ route('DetailPOManager', ['Kode_PO' => $po->Kode_PO]) }}" class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye"></i> See Details
                                                        </a>
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-danger">
                                                        <i class="fas fa-exclamation-circle"></i> Invalid Kode_PO Format!
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>

                    </div>  
        

                    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exportModalLabel">Export Data to Excel</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="exportForm" action="{{ route('exportPOExcel') }}" method="GET">
                                        <div class="mb-3">
                                            <label for="month" class="form-label">Month</label>
                                            <select name="month" id="month" class="form-select">
                                                <      option value="">-- All Months --</>
                                                @for($m = 1; $m <= 12; $m++)
                                                    <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                                @endfor
                                            </select>
                                        </div>
                    
                                        <div class="mb-3">
                                            <label for="year" class="form-label">Year</label>
                                            <select name="year" id="year" class="form-select">
                                                <option value="">-- All Years --</option>
                                                @for($y = date('Y'); $y >= (date('Y') - 10); $y--)
                                                    <option value="{{ $y }}">{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                    
                                        <div class="mb-3">
                                            <label for="project" class="form-label">Project Name</label>
                                            <select name="project" id="project" class="form-control">
                                                <option value="">Select Project</option>
                                                <option value="PT. PINANG COAL INDONESIA" {{ request('project') == 'PT. PINANG COAL INDONESIA' ? 'selected' : '' }}>PT. PINANG COAL INDONESIA</option>
                                                <option value="PT. PINANG EXPORT INDONESIA" {{ request('project') == 'PT. PINANG EXPORT INDONESIA' ? 'selected' : '' }}>PT. PINANG EXPORT INDONESIA</option>
                                                <option value="PT. EQUATORIAL BUMI PERSADA" {{ request('project') == 'PT. EQUATORIAL BUMI PERSADA' ? 'selected' : '' }}>PT. EQUATORIAL BUMI PERSADA</option>
                                                <option value="PT. ENERGI COAL PRIMA" {{ request('project') == 'PT. ENERGI COAL PRIMA' ? 'selected' : '' }}>PT. ENERGI COAL PRIMA</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="department" class="form-label">Department</label>
                                            <select name="department" id="department" class="form-control">
                                                <option value="">Select Department</option>
                                                <option value="IT" {{ request('department') == 'IT' ? 'selected' : '' }}>IT</option>
                                                <option value="TRADING" {{ request('department') == 'TRADING' ? 'selected' : '' }}>TRADING</option>
                                                <option value="FINANCE" {{ request('department') == 'FINANCE' ? 'selected' : '' }}>FINANCE</option>
                                                <option value="HUMAN RESOURCE" {{ request('department') == 'HUMAN RESOURCE' ? 'selected' : '' }}>HUMAN RESOURCE</option>
                                            </select>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-success" onclick="document.getElementById('exportForm').submit();">
                                        <i class="fas fa-file-export"></i> Export
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="content-wrapper">
    <h2>Laporan Purchase Orders</h2>
    <div class="container-breadcrumb">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Manager</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Purchase Orders Data</li>
            </ol>
        </nav>
    </div>

    <div class="card mt-0">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h4 class="font-weight-bold text-primary">Data Purchase Orders</h4>
            <button class="btn btn-danger text-white" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i class="fas fa-file-pdf pr-4 text-white"></i> Export to PDF
            </button>
        </div>
        
        <div class="table-responsive mt-4">
            <table class="table align-items-center table-flush" id="poTable">
                <thead class="thead-light">
                    <tr>
                        <th class="text-center">PO Code</th>
                        <th class="text-center">Project Name</th>
                        <th class="text-center">Department</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="poTableBody" class="text-center">
                    @if($purchaseOrderData->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center">
                                <i class="fas fa-exclamation-circle"></i> No Data Available!
                            </td>
                        </tr>
                    @else
                        @foreach($purchaseOrderData as $po)
                            <tr>
                                <td class="text-primary">{{ $po->Kode_PO }}</td>
                                <td>{{ $po->Project_Name }}</td>
                                <td>{{ $po->Departement }}</td>
                                <td>{{ \Carbon\Carbon::parse($po->Tanggal_PO_Dibuat)->translatedFormat('d F Y') }}</td>
                                <td><span class="badge bg-success">{{ $po->Status_PO }}</span></td>
                                <td>
                                    <a href="{{ route('DetailPOManager', ['Kode_PO' => $po->Kode_PO]) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> See Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">Export Data to PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="exportForm" action="{{ route('exportPOPDF') }}" method="GET">
                        <div class="mb-3">
                            <label for="month" class="form-label">Month</label>
                            <select name="month" id="month" class="form-select">
                                <option value="">-- All Months --</option>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                @endfor
                            </select>
                        </div>
    
                        <div class="mb-3">
                            <label for="year" class="form-label">Year</label>
                            <select name="year" id="year" class="form-select">
                                <option value="">-- All Years --</option>
                                @for($y = date('Y'); $y >= (date('Y') - 10); $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
    
                        <div class="mb-3">
                            <label for="department" class="form-label">Department</label>
                            <select name="department" id="department" class="form-select">
                                <option value="">-- All Departments --</option>
                                <option value="HR">Human Resource</option>
                                <option value="IT">IT</option>
                                <option value="Finance">Finance</option>
                                <option value="Trading">Trading</option>
                            </select>
                        </div>
    
                        <div class="mb-3">
                            <label for="project" class="form-label">Project</label>
                            <select name="project" id="project" class="form-select">
                                <option value="">-- All Projects --</option>
                                <option value="PT. PINANG COAL INDONESIA">PT. PINANG COAL INDONESIA</option>
                                <option value="PT. PINANG EXPORT INDONESIA">PT. PINANG EXPORT INDONESIA</option>
                                <option value="PT. EQUATORIAL BUMI PERSADA">PT. EQUATORIAL BUMI PERSADA</option>
                                <option value="PT. ENERGI COAL PRIMA">PT. ENERGI COAL PRIMA</option>
                            </select>
                        </div>
    
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" name="status" id="status" class="form-control" placeholder="Enter Status (optional)">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" onclick="document.getElementById('exportForm').submit();">
                        <i class="fas fa-file-pdf"></i> Export
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

            </div>        
        </div>


    
    {{-- POP UP Middleware --}}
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