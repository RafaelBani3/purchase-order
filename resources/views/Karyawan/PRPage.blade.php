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
                            <a class="dropdown-item" href="{{ route('Karyawan.ProfilePage') }}">
                                <i class="ti-settings text-primary"></i> Profile Settings 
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
                    <a class="nav-link" href="{{ route('Karyawan.dashboard') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/app-store-2.svg') }}" width="20px" height="20px">

                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                
                {{-- Purchase Request Button --}}
                <li class="nav-item active">
                    <a class="nav-link" href="index.html">
                        <img style="margin-right: 1rem" src="{{ asset('icon/shopping-cart.svg') }}" width="20px" height="20px">
                        <span class="menu-title">Purchase Request</span>
                    </a>
                </li>

          
            </ul>
        </nav>

        {{-- CONTENT SECTION --}}
        <div class="main-panel">
            <div class="content-wrapper">
                <h2>Purchase Request Page</h2>
                {{-- Pages --}}
                <div class="container-breadcrumb">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Employee</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Purchase Request</li>
                        </ol>
                    </nav>
                </div>

                <!-- Table PR "Menunggu Approval" -->
                <div class="card mt-0">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h4 class="font-weight-bold text-primary">Purchase Requests Pending</h4>
                        <div class="text-right">
                            <a type="button" class="btn btn-primary" href="{{ route('Karyawan.FormPR') }}">
                                <i class="fas fa-plus mr-3" style="margin-right: 10px"></i>Add Purchase Request
                            </a>
                        </div>
                    </div>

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
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="purchaseRequestsTable">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center" onclick="sortTable(0)" style="cursor: pointer;">PR Code</th>
                                    <th class="text-center" onclick="sortTable(1)" style="cursor: pointer;">Date Created</th>
                                    <th class="text-center" onclick="sortTable(2)" style="cursor: pointer;">Required Date</th>
                                    <th class="text-center">PR Purpose</th>
                                    <th class="text-center">PR Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody id="searchResults">
                                @forelse ($pendingPR as $pr)
                                    <tr>
                                        <td class="text-center">{{ $pr->Kode_PR }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($pr->created_at)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($pr->Tanggal_Diperlukan)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ $pr->Tujuan_PR }}</td>
                                        <td class="text-center">
                                            @if ($pr->Status_PR == 'Menunggu Approval')
                                                <span class="badge rounded-pill bg-warning text-white fw-bold px-3 py-2">
                                                    <i class="fas fa-clock me-1"></i> Waiting For Approval
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-secondary text-white fw-bold px-3 py-2">
                                                    <i class="fas fa-info-circle me-1"></i> {{ $pr->Status_PR }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('DetailPR', ['id' => $pr->Kode_PR]) }}" class="btn btn-info btn-sm text-white">
                                                <i class="fas fa-eye text-white"></i> View
                                            </a>
                                            @if ($pr->Status_PR != 'Menunggu Approval')
                                                <a href="{{ route('ExportPRPDF', ['id' => $pr->Kode_PR]) }}" class="btn btn-danger btn-sm text-white">
                                                    <i class="fas fa-file-pdf text-white"></i> Export to PDF
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No Purchase Requests Pending Approval</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Custom Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                        <div class="text-muted">
                            Showing <strong>{{ $pendingPR->firstItem() }}</strong> - <strong>{{ $pendingPR->lastItem() }}</strong> of <strong>{{ $pendingPR->total() }}</strong> entries
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Previous Button -->
                                <li class="page-item @if($pendingPR->onFirstPage()) disabled @endif">
                                    <a class="page-link" href="{{ $pendingPR->previousPageUrl() }}" aria-label="Previous">
                                        <i class="fa fa-angle-left"></i> <span class="sr-only">Previous</span>
                                    </a>
                                </li>

                                <!-- Page Numbers -->
                                @foreach($pendingPR->getUrlRange(1, $pendingPR->lastPage()) as $page => $url)
                                    <li class="page-item @if($page == $pendingPR->currentPage()) active @endif">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                <!-- Next Button -->
                                <li class="page-item @if(!$pendingPR->hasMorePages()) disabled @endif">
                                    <a class="page-link" href="{{ $pendingPR->nextPageUrl() }}" aria-label="Next">
                                        <i class="fa fa-angle-right"></i> <span class="sr-only">Next</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                </div>

                {{-- Table PR "Semua data PR selain Menunggu Approval" --}}
                <div class="card mt-5">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h4 class="font-weight-bold text-primary">Data Purchase Requests</h4>
                    </div>

                    {{-- Show Entries, Search Filter, and Dropdown Filters --}}
                    <div class="row mt-3 px-4">
                        <div class="col-md-3">
                            <label>Show 
                                <select id="entriesSelect" class="form-select form-select-sm d-inline-block ml-1 mr-1 mb-4">
                                    <option value="5">5</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                    <option value="70">70</option>
                                    <option value="100">100</option>
                                </select> entries
                            </label>
                        </div>

                        
                        
                        <!-- Filter Dropdowns -->
    <div class="col-md-8 d-flex justify-content-end align-items-center gap-3">


        <form id="filterForm" method="GET" action="{{ route('Karyawan.PRPage') }}" class="d-flex gap-2">
            <!-- Filter by PR Status -->
            <select name="Status_PR" id="statusSelect" class="form-select form-select-sm" style="width: 200px;" onchange="submitForm()">
                <option value="">Filter by PR Status</option>
                <option value="Menunggu Approval" {{ request('Status_PR') == 'Menunggu Approval' ? 'selected' : '' }}>Pending Approval</option>
                <option value="DiSetujui" {{ request('Status_PR') == 'DiSetujui' ? 'selected' : '' }}>Approved</option>
                <option value="DiProses" {{ request('Status_PR') == 'DiProses' ? 'selected' : '' }}>In Process</option>
                <option value="Terdapat Keluhan" {{ request('Status_PR') == 'Terdapat Keluhan' ? 'selected' : '' }}>Issue Reported</option>
                <option value="Ditolak" {{ request('Status_PR') == 'Ditolak' ? 'selected' : '' }}>Rejected</option>
                <option value="Selesai" {{ request('Status_PR') == 'Selesai' ? 'selected' : '' }}>Completed</option>
            </select>
        
            <!-- Filter by Month -->
            <select name="month" id="monthSelect" class="form-select form-select-sm" style="width: 120px;" onchange="submitForm()">
                <option value="">Month</option>
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endforeach
            </select>
        
            <!-- Filter by Year -->
            <select name="year" id="yearSelect" class="form-select form-select-sm" style="width: 120px;" onchange="submitForm()">
                <option value="">Year</option>
                @foreach(range(date('Y'), 2000) as $year)
                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
            </select>
        </form>
                    </div>

                    {{-- Table --}}
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="purchaseRequestsTable">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center" onclick="sortTable(2)" style="cursor: pointer;">PR Code</th>
                                    <th class="text-center">Date Created</th>
                                    <th class="text-center">Required Date</th>
                                    <th class="text-center">PR Purpose</th>
                                    <th class="text-center">PR Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($processedPRs as $pr)
                                    <tr>
                                        <td class="text-center">{{ $pr->Kode_PR }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($pr->created_at)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($pr->Tanggal_Diperlukan)->format('d-m-Y') }}</td>
                                        <td class="text-center">{{ $pr->Tujuan_PR }}</td>
                                        <td class="text-center">
                                            @php
                                                $statusColor = [
                                                    'Menunggu Approval' => 'bg-warning',
                                                    'DiSetujui' => 'bg-success',
                                                    'DiProses' => 'bg-primary',
                                                    'Menunggu Konfirmasi' => 'bg-info',
                                                    'Ditolak' => 'bg-danger',
                                                    'Selesai' => 'bg-info',
                                                    'Pending' => 'bg-info',
                                                ];
                    
                                                $prStatus = $pr->Status_PR;
                                                if ($pr->Status_PR === 'DiProses' && $pr->purchaseOrder && $pr->purchaseOrder->Status_PO === 'Selesai') {
                                                    $prStatus = 'Menunggu Konfirmasi';
                                                }
                                            @endphp
                                            <span class="badge {{ $statusColor[$prStatus] ?? 'bg-light' }} text-white fw-bold">
                                                {{ $prStatus }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('DetailPR', ['id' => $pr->Kode_PR]) }}" class="btn btn-info btn-sm text-white">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                    
                                            @if ($prStatus === 'Menunggu Konfirmasi')
                                                <button type="button" class="btn btn-success btn-sm btn-confirm-received" 
                                                    data-pr="{{ $pr->Kode_PR }}"
                                                    data-items='@json($pr->purchaseOrder->purchaseOrderDetail->pluck("Nama_Barang"))'>
                                                    <i class="fas fa-check"></i> Barang Telah Diterima
                                                </button>

                                                <form id="confirmReceivedForm-{{ $pr->Kode_PR }}" action="{{ route('PR.confirmReceived', $pr->Kode_PR) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    <input type="hidden" name="is_all_received" id="is_all_received_{{ $pr->Kode_PR }}">
                                                </form>
                                            @endif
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
                    <div class="card-footer d-flex justify-content-between">
                        <div>
                            Showing <span id="showingFrom">1</span> to <span id="showingTo">10</span> of <span id="totalEntries">{{ $processedPRs->total() }}</span> entries
                        </div>

                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Previous Button -->
                                <li class="page-item @if($processedPRs->onFirstPage()) disabled @endif">
                                    <a class="page-link" href="{{ $processedPRs->previousPageUrl() }}" aria-label="Previous">
                                        <i class="fa fa-angle-left"></i> <span class="sr-only">Previous</span>
                                    </a>
                                </li>

                                <!-- Page Numbers -->
                                @foreach($processedPRs->getUrlRange(1, $processedPRs->lastPage()) as $page => $url)
                                    <li class="page-item @if($page == $processedPRs->currentPage()) active @endif">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                <!-- Next Button -->
                                <li class="page-item @if(!$processedPRs->hasMorePages()) disabled @endif">
                                    <a class="page-link" href="{{ $processedPRs->nextPageUrl() }}" aria-label="Next">
                                        <i class="fa fa-angle-right"></i> <span class="sr-only">Next</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
      </div>
    </div>

    <script>
        function submitForm() {
            document.getElementById('filterForm').submit();
        }
    </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-confirm-received').forEach(button => {
            button.addEventListener('click', function () {
                const prCode = this.getAttribute('data-pr');
                const items = JSON.parse(this.getAttribute('data-items') || '[]');
                const itemList = items.length > 0 ? `<ul>${items.map(item => `<li>${item}</li>`).join('')}</ul>` : 'Tidak ada barang.';

                Swal.fire({
                    title: 'Konfirmasi Penerimaan Barang',
                    html: `Apakah semua barang berikut sudah diterima?<br>${itemList}`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sudah Semua',
                    cancelButtonText: 'Belum Semua',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('confirmReceivedForm').submit();
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire({
                            title: 'Mohon Ditunggu',
                            text: 'Silakan hubungi pihak procurement untuk konfirmasi lebih lanjut.',
                            icon: 'info',
                            timer: 3000,
                            showConfirmButton: false
                        });
                    }
                });
            });
        });
    });
</script>

    
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("searchInput");
            const statusSelect = document.getElementById("statusSelect");
            const monthSelect = document.getElementById("monthSelect");
            const yearSelect = document.getElementById("yearSelect");
            const tableRows = document.querySelectorAll("#purchaseRequestsTable tbody tr");
    
            function filterTable() {
                const searchValue = searchInput.value.toLowerCase();
                const statusValue = statusSelect.value.toLowerCase();
                const monthValue = monthSelect.value;
                const yearValue = yearSelect.value;
    
                tableRows.forEach(row => {
                    const prCode = row.cells[0].textContent.toLowerCase();
                    const dateCreated = row.cells[1].textContent;
                    const requiredDate = row.cells[2].textContent;
                    const purpose = row.cells[3].textContent.toLowerCase();
                    const status = row.cells[4].textContent.toLowerCase();
    
                    const date = new Date(dateCreated.split('-').reverse().join('-'));
                    const rowMonth = date.getMonth() + 1;
                    const rowYear = date.getFullYear().toString();
    
                    const matchSearch = prCode.includes(searchValue) || purpose.includes(searchValue);
                    const matchStatus = !statusValue || status.includes(statusValue);
                    const matchMonth = !monthValue || rowMonth == monthValue;
                    const matchYear = !yearValue || rowYear == yearValue;
    
                    if (matchSearch && matchStatus && matchMonth && matchYear) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            }
    
            searchInput.addEventListener("input", filterTable);
            statusSelect.addEventListener("change", filterTable);
            monthSelect.addEventListener("change", filterTable);
            yearSelect.addEventListener("change", filterTable);
        });
    </script>
    

    <script>
        function searchTable() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let rows = document.querySelectorAll('#purchaseRequestsTable tbody tr');
        
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(input) ? '' : 'none';
            });
        }
    </script>


    {{-- SCRIPT POP UP SUCCESS DAN ERORR --}}
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    

    <script>
        // Success Message
        function showSuccessMessage() {
            Swal.fire({
                title: 'Success!',
                text: 'Purchase Request added successfully.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        }

        // Error Message
        function showErrorMessage(error) {
            Swal.fire({
                title: 'Error!',
                text: error || 'Something went wrong. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }

        // Example usage when data is submitted successfully
        @if(session('success'))
            showSuccessMessage();
        @endif

        // Example usage when there is an error (this could be handled dynamically)
        @if(session('error'))
            showErrorMessage("{{ session('error') }}");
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