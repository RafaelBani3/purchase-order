<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>PCI Procurement - Dashboard Manager</title>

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

    {{-- CSS POP UP --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                            <a class="dropdown-item" href="{{ route('Manager.ProfilePage') }}">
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
                <li class="nav-item active">
                    <a class="nav-link" href="{{ route('Manager.dashboard') }}">
                        <i class="mdi mdi-view-dashboard menu-icon"></i>

                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                
                {{-- Purchase Request Button --}}
                <li class="nav-item">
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

                            <li class="nav-item"> 
                                <a class="nav-link" href="{{ route('Manager.Asset') }}">
                                    Asset Disposal Approval
                                </a>
                            </li> 
                    </div>
                </li>

                {{-- Budget --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('manager.showBudgetForm') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/file-text-2.svg') }}" width="20px" height="20px">
                        <span class="menu-title">Budget</span>
                    </a>
                </li>

                {{-- Laporan PO Button --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('Manager.LaporanPO') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/file-text-2.svg') }}" width="20px" height="20px">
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
            <div class="content-wrapper">
                <div class="row">
                    <div class="col-md-12 grid-margin">
                        <div class="row">
                        
                            {{-- Welcome Message --}}
                            <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                                <h3 class="font-weight-bold">Welcome {{ Auth::user()->Nama_Karyawan }}</h3>
                                <h6 class="font-weight-normal mb-0">"Hari ini adalah kesempatan untuk menjadi lebih baik dari kemarin. Jangan sia-siakan!"</h6>
                            </div>
                            
                          
                        </div>
                    </div>
                </div>
                {{-- Weather / Cuaca --}}
                <div class="row">
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card tale-bg">
                            <div class="card-people mt-auto">
                                {{-- Background Image --}}
                                <img src="../Asset/images/dashboard/people.svg" alt="people">
                                {{-- ISI CONTENT --}}
                                <div class="weather-info">
                                    <div class="d-flex">
                                        <div>
                                            <h2 class="mb-0 font-weight-normal"><i class="icon-sun me-2"></i>31<sup>C</sup></h2>
                                        </div>
                                        <div class="ms-2">
                                            <h4 class="location font-weight-normal">Pondok Indah</h4>
                                            <h6 class="font-weight-normal">Jakarta Selatan</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CONTENT SEBELAH CUACA --}}
                    <div class="col-md-6 grid-margin transparent">
                        {{-- ATAS KIRI --}}
                        <div class="row">
                            <div class="col-md-6 mb-4 stretch-card transparent">
                                <div class="card card-tale">
                                    <div class="card-body">
                                        <p class="mb-4">Pending PR Approvals</p>
                                        <p class="fs-30 mb-2">{{ $pendingPRCount }}</p>
                                        {{-- <a href="/pending-pr" class="btn btn-primary btn-sm mt-2">View Details</a> --}}
                                    </div>
                                </div>
                            </div>

                            {{-- ATAS KANAN --}}       
                            <div class="col-md-6 mb-4 stretch-card transparent">
                                <div class="card card-dark-blue">
                                    <div class="card-body">
                                        <p class="mb-4">Pending PO Approvals</p>
                                        <p class="fs-30 mb-2">{{ $pendingPOCount }}</p>
                                        {{-- <a href="/pending-po" class="btn btn-primary btn-sm mt-2">View Details</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- BAWAH --}}
                        <div class="row">
                            {{-- BAWAH KIRI --}}
                            <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                                <div class="card card-light-blue">
                                    <div class="card-body">
                                        <p class="mb-4">Total Expenditure</p>
                                        <p class="fs-25 mb-3">Rp</p>
                                        <p class="fs-30 mb-2">{{ number_format($totalExpenditure, 0, ',', '.') }}</p>
                                        <p>This month</p>
                                    </div>
                                </div>
                            </div>
                            {{-- BAWAH KANAN --}}
                            <div class="col-md-6 stretch-card transparent">
                                <div class="card card-light-danger">
                                    <div class="card-body">
                                        <p class="mb-4">Active Assets</p>
                                        <p class="fs-30 mb-2">{{ $activeAssetsCount }}</p>
                                        <p>Currently in use</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CHART --}}
                <div class="row">
                    <!-- Grafik Total Pengeluaran -->
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-title">Total Pengeluaran per Bulan</p>
                                <canvas id="expense-chart"></canvas>
                            </div>
                        </div>
                    </div>
                
                    <!-- Grafik Status Aset -->
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-title">Status Aset</p>
                                <canvas id="asset-status-chart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            
                
            </div>
   
        </div>
        {{-- END CONTENT --}}
      </div>
    </div>

    <script>
        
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="{{ asset('Asset/js/jquery.cookie.js') }}"></script>
    <script src="{{ asset('Asset/js/dashboard.js') }}"></script>
    <!-- <script src="assets/js/Chart.roundedBarCharts.js"></script> -->
    <!-- End custom js for this page-->
  </body>
</html>