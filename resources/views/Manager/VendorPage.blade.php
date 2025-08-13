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

      <!-- Font Awesome Icons -->
      <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
      
    <style>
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
                            <a class="dropdown-item">
                            <i class="ti-power-off text-primary"></i> Logout </a>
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
                                <li class="nav-item active"> 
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
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">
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
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('Manager.VendorPage') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/office.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Vendor</br>Management</span>
                        </a>
                    </li>

                </ul>
            </nav>

            {{-- CONTENT SECTION --}}
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2>Vendor Management</h2>

                    {{-- Breadcrumb --}}
                    <div class="container-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Manager</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Vendor Management</li>
                            </ol>
                        </nav>
                    </div>

                    {{-- Card Wrapper --}}
                    <div class="card mt-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Vendor List</h5>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addVendorModal">
                                Add New Vendor
                            </button>
                        </div>

                        <div class="card-body">
                            {{-- Filter Section --}}
                            <form action="" method="GET" class="mb-4">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="statusFilter" class="form-label">Filter by Status</label>
                                        <select name="status" id="statusFilter" class="form-select">
                                            <option value="">All</option>
                                            <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                            <option value="Not Active" {{ request('status') == 'Not Active' ? 'selected' : '' }}>Not Active</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="categoryFilter" class="form-label">Filter by Category</label>
                                        <select name="category" id="categoryFilter" class="form-select">
                                            <option value="">All Categories</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->Kode_Kategori }}" {{ request('category') == $category->Kode_Kategori ? 'selected' : '' }}>
                                                    {{ $category->Nama_Kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <button type="submit" class="btn btn-secondary">Filter</button>
                                    </div>
                                </div>
                            </form>

                            {{-- Table List Vendors --}}
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th class="text-center">ID Vendor</th>
                                            <th class="text-center">Vendor Name</th>
                                            <th class="text-center">Email Vendor</th>
                                            <th class="text-center">Vendor Phone Number</th>
                                            <th class="text-center">Status Vendor</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($vendors as $vendor)
                                            <tr>
                                                <td class="text-center text-primary">{{ $vendor->Kode_Vendor }}</td>
                                                <td class="text-center">{{ $vendor->Nama_Vendor }}</td>
                                                <td class="text-center">{{ $vendor->Email_Vendor }}</td>
                                                <td class="text-center">{{ $vendor->No_Telp_Vendor }}</td>
                                                <td class="text-center">{{ $vendor->Status_Vendor }}</td>
                                                <td class="text-center">
                                                    <a href="{{ route('Manager.VendorDetails', ['code' => $vendor->Kode_Vendor]) }}" class="btn btn-info btn-sm text-white">Details</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No Vendors Found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Custom Pagination --}}
                        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                            <div>
                                Showing <span id="showingFrom">{{ $vendors->firstItem() }}</span> to 
                                <span id="showingTo">{{ $vendors->lastItem() }}</span> of 
                                <span id="totalEntries">{{ $vendors->total() }}</span> entries
                            </div>
                            <nav aria-label="Page navigation example">
                                <ul class="pagination pagination-sm mb-0">
                                    <!-- Previous Button -->
                                    <li class="page-item @if($vendors->onFirstPage()) disabled @endif">
                                        <a class="page-link" href="{{ $vendors->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <!-- Page Numbers -->
                                    @foreach ($vendors->getUrlRange(1, $vendors->lastPage()) as $page => $url)
                                        <li class="page-item @if ($page == $vendors->currentPage()) active @endif">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                    <!-- Next Button -->
                                    <li class="page-item @if(!$vendors->hasMorePages()) disabled @endif">
                                        <a class="page-link" href="{{ $vendors->nextPageUrl() }}" aria-label="Next">
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        {{-- END CONTENT --}}
        </div>
    </div>

    {{-- Modal Add Vendor --}}
    <div class="modal fade" id="addVendorModal" tabindex="-1" aria-labelledby="addVendorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addVendorModalLabel">Add New Vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('Manager.SimpanVendor') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            {{-- Left Column --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="NPWP">NPWP</label>
                                    <input type="text" name="NPWP" id="NPWP" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="Nama_Vendor">Nama Vendor</label>
                                    <input type="text" name="Nama_Vendor" id="Nama_Vendor" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="Alamat_Vendor">Alamat Vendor</label>
                                    <textarea name="Alamat_Vendor" id="Alamat_Vendor" class="form-control" required></textarea>
                                </div>
                                {{-- Password Field --}}
                                <div class="form-group mt-3">
                                    <label for="Password">Password</label>
                                    <input type="text" name="Password" id="Password" class="form-control" value="Vendor123" readonly>
                                    <small class="text-muted">Default password is <strong>Vendor123</strong>. Please ask the vendor to change it later.</small>
                                </div>
                            </div>
    
                            {{-- Right Column --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="No_Telp_Vendor">No Telepon Vendor</label>
                                    <input type="text" name="No_Telp_Vendor" id="No_Telp_Vendor" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="Email_Vendor">Email Vendor</label>
                                    <input type="email" name="Email_Vendor" id="Email_Vendor" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="PIC_Vendor">PIC Vendor</label>
                                    <input type="text" name="PIC_Vendor" id="PIC_Vendor" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="Status_Vendor">Status Vendor</label>
                                    <select name="Status_Vendor" id="Status_Vendor" class="form-select" required>
                                        <option value="Active">Active</option>
                                        <option value="Not Active">Not Active</option>
                                    </select>
                                </div>

                                {{-- Kategori --}}
                                <div class="form-group mb-3">
                                    <label for="Kode_Kategori">Kategori Vendor</label>
                                    <select name="Kode_Kategori" id="Kode_Kategori" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                       @foreach ($categories as $category)
                                            <!-- Tampilkan kategori -->
                                            <option value="{{ $category->Kode_Kategori }}">{{ $category->Nama_Kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
    
                        {{-- File Upload --}}
                        <div class="form-group">
                            <label for="Dokumen_Vendor">Upload Documents</label>
                            <input type="file" name="Dokumen_Vendor[]" id="Dokumen_Vendor" class="form-control" multiple required>
                            <small class="text-muted">You can upload multiple files. Accepted formats: PDF, DOCX, etc.</small>
                        </div>
                    </div>
    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Vendor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1500
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 1500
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