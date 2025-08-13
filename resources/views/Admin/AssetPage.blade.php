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
        background-color: #4B49AC;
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
                <li class="nav-item active">
                    <a class="nav-link" href="{{ route('Admin.DataAsset') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/asset-3.svg') }}" width="20px" height="20px">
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
                
                <h2 class="mb-4 text-center text-uppercase">Asset Management</h2>

                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Asset Management</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <!-- Search Bar -->
                            <div class="row mb-4">
                                <div class="col-md-6 d-flex align-items-center">
                                    <label class="me-2 fw-bold">Status Filter:</label>
                                    <select id="statusFilter" class="form-select form-select-sm w-auto">
                                        <option value="">All Status</option>
                                        <option value="Aktif">Aktif</option>
                                        <option value="Pengeluaran">Pengeluaran</option>
                                        <option value="DiHancurkan">Dihancurkan</option>
                                        <option value="Hilang">Hilang</option>
                                        <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                                    </select>
                                </div>
                                <div class="col-md-6 text-end">
                                    <label class="me-2 fw-bold">Search:</label>
                                    <input type="text" id="searchInput" class="form-control form-control-sm d-inline-block" style="width: auto; height: 40px;">
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle" id="assetTable">
                                    <thead class="table-dark">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Kode Asset</th>
                                            <th>Nama Barang</th>
                                            <th>Jumlah Barang</th>
                                            <th>Tanggal Barang Diterima</th>
                                            <th>Departement</th>
                                            <th>Status Asset</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($dataasset as $key => $asset)
                                            <tr class="asset-row text-center" data-status="{{ $asset->Status_Asset }}">
                                                <td>{{ $dataasset->firstItem() + $key }}</td>
                                                <td>{{ $asset->Kode_Asset }}</td>
                                                <td>{{ $asset->Nama_Barang }}</td>
                                                <td>{{ $asset->Jumlah_Barang }}</td>
                                                <td>{{ $asset->Tanggal_Barang_Diterima }}</td>
                                                <td>{{ $asset->Departement }}</td>
                                                <td>
                                                    @if ($asset->Status_Asset == 'Aktif')
                                                        <span class="badge bg-success">Active</span>
                                                    @elseif ($asset->Status_Asset == 'Pengeluaran')
                                                        <span class="badge bg-primary">Expenses</span>
                                                    @elseif ($asset->Status_Asset == 'DiHancurkan')
                                                        <span class="badge bg-danger">Destroyed</span>
                                                    @elseif ($asset->Status_Asset == 'Hilang')
                                                        <span class="badge bg-warning">Lost</span>
                                                    @elseif ($asset->Status_Asset == 'Dalam Perbaikan')
                                                        <span class="badge bg-info">Under Maintenance</span>
                                                    @elseif ($asset->Status_Asset == 'Rusak')
                                                        <span class="badge bg-danger">Damaged</span>
                                                    @elseif ($asset->Status_Asset == 'Menunggu Approval')
                                                        <span class="badge bg-danger">Destroyed</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ url('Admin/DataAsset/Detail', $asset->Kode_Asset) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fa fa-eye"></i> Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">Data Asset tidak tersedia.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Custom Pagination -->
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div>
                                Showing <span id="showingFrom">{{ $dataasset->firstItem() }}</span> to 
                                <span id="showingTo">{{ $dataasset->lastItem() }}</span> of 
                                <span id="totalEntries">{{ $dataasset->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <!-- Previous Button -->
                                    <li class="page-item @if($dataasset->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $dataasset->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <!-- Page Numbers -->
                                    @foreach ($dataasset->getUrlRange(1, $dataasset->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $dataasset->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                    <!-- Next Button -->
                                    <li class="page-item @if(!$dataasset->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $dataasset->nextPageUrl() }}" aria-label="Next">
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

    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="{{ asset('Asset/js/jquery.cookie.js') }}"></script>
    <script src="{{ asset('Asset/js/dashboard.js') }}"></script>
    <!-- <script src="assets/js/Chart.roundedBarCharts.js"></script> -->
    <!-- End custom js for this page-->
  </body>
</html>