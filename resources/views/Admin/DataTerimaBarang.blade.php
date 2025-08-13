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
                        <img style="margin-right: 1rem" src="{{ asset('icon/box-archive-download-1.svg') }}" width="20px" height="20px">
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
                
                <h2>Goods Receiving Management</h2>
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Goods Receiving Management</li>
                            </ol>
                        </nav>
                    </div>

                    {{-- Table PR "Semua data PR selain Menunggu Approval"--}} 
                    <div class="card mt-5">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h4 class="font-weight-bold text-primary">Purchase Order Receipt Confirmation</h4>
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
                                        <th class="text-center table-max-width" onclick="sortTable(2)" style="cursor: pointer;">PO Code</th>
                                        <th class="text-center" style="cursor: pointer;">Date Created </i></span></th>
                                        <th class="text-center" style="cursor: pointer;">Project Name</i></span></th>
                                        <th class="text-center">Departement</th>
                                        <th class="text-center">PO Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($terimaPO as $po)
                                        <tr>
                                            <td class="text-center">{{ $po->Kode_PO }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($po->Tanggal_PO_Dibuat)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ $po->Project_Name }}</td>
                                            <td class="text-center">{{ $po->Status_PO }}</td>
                                            
                                            <td class="text-center">
                                                @php
                                                    // Menentukan warna berdasarkan status
                                                    $statusColor = [
                                                        'Menunggu Approval' => 'bg-warning',
                                                        'DiSetujui' => 'bg-success',
                                                        'Pending' => 'bg-warning',
                                                        'DiProses' => 'bg-primary',
                                                        'Terdapat Keluhan' => 'bg-secondary',
                                                        'Ditolak' => 'bg-danger',
                                                        'Selesai' => 'bg-info',
                                                        'Dalam Pengiriman' => 'bg-success',
                                                    ];

                                                    // Terjemahan status ke bahasa Inggris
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
                                                <span class="badge {{ $statusColor[$po->Status_PO] ?? 'bg-light' }} text-white fw-bold">
                                                    {{ $statusTranslation[$po->Status_PO] ?? $po->Status_PO }}
                                                </span>
                                            </td>
                                            
                                            <td class="text-center">
                                                <a href="#" 
                                                    class="btn btn-primary btn-sm text-white btn-terima-barang" 
                                                    data-url="{{ route('Admin.FormTerimaBarang', ['kode_po' => $po->Kode_PO]) }}">
                                                    <i class="fas fa-box-open"></i> Terima Barang
                                                </a>

                                                <a href="{{ route('Admin.FormComplaint', ['id' => $po->Kode_PO]) }}" class="btn btn-danger btn-sm text-white">
                                                    <i class="fas fa-exclamation-circle"></i> Complaint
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
                                Showing <span id="showingFrom">{{ $terimaPO->firstItem() }}</span> to 
                                <span id="showingTo">{{ $terimaPO->lastItem() }}</span> of 
                                <span id="totalEntries">{{ $terimaPO->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <!-- Previous Button -->
                                    <li class="page-item @if($terimaPO->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $terimaPO->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <!-- Page Numbers -->
                                    @foreach ($terimaPO->getUrlRange(1, $terimaPO->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $terimaPO->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                    <!-- Next Button -->
                                    <li class="page-item @if(!$terimaPO->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $terimaPO->nextPageUrl() }}" aria-label="Next">
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    {{-- TABLE COMPLAINT --}}
                    <div class="card mt-5">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h4 class="font-weight-bold text-primary">Purchase Order Complaint Confirmation</h4>
                        </div>

                        <div class="table-responsive mt-4">
                            <table class="table align-items-center table-flush" id="complaintLogsTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center">Complaint ID</th>
                                        <th class="text-center">PO Code</th>
                                        <th class="text-center">Complaint Date</th>
                                        <th class="text-center">Complaint Description</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($complaintLogs as $complaint)
                                        <tr>
                                            <td class="text-center">{{ $complaint->Kode_Complaint_Log }}</td>
                                            <td class="text-center">{{ $complaint->Kode_PO }}</td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($complaint->Tanggal_Keluhan)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ $complaint->Keluhan }}</td>
                                            <td class="text-center">
                                                <span class="badge 
                                                    {{
                                                        $complaint->Status_Keluhan == 'Menunggu Tindakan' ? 'badge-warning' :
                                                        ($complaint->Status_Keluhan == 'Dalam Proses' ? 'badge-primary' :
                                                        ($complaint->Status_Keluhan == 'Selesai' ? 'badge-success' : 'badge-secondary'))
                                                    }}">
                                                    {{ $complaint->Status_Keluhan }}
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <a href="{{ route('Admin.DetailComplaint', ['Kode_Complaint' => $complaint->Kode_Complaint_Log]) }}" class="btn btn-danger btn-sm text-white">
                                                    <i class="fas fa-info-circle"></i> View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No Complaints Available</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Custom Pagination for Complaints --}}
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div>
                                Showing <span id="showingFromComplaints">{{ $complaintLogs->firstItem() }}</span> to 
                                <span id="showingToComplaints">{{ $complaintLogs->lastItem() }}</span> of 
                                <span id="totalEntriesComplaints">{{ $complaintLogs->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item @if($complaintLogs->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $complaintLogs->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    @foreach ($complaintLogs->getUrlRange(1, $complaintLogs->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $complaintLogs->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                    <li class="page-item @if(!$complaintLogs->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $complaintLogs->nextPageUrl() }}" aria-label="Next">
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-terima-barang').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // Mencegah aksi default dari tombol

            const url = this.getAttribute('data-url'); // URL untuk redirect

            Swal.fire({
                title: 'Apakah Barang yang diterima Sudah Benar?',
                text: "Anda tidak bisa kembali!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect ke URL jika dikonfirmasi
                    window.location.href = url;
                }
            });
        });
    });
});

</script>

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