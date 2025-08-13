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
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('Karyawan.PRPage') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/shopping-cart-2.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Purchase Request</span>
                        </a>
                    </li>
                </ul>
            </nav>

            {{-- CONTENT SECTION --}}
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2>Profile Page</h2>
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Employee</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Profile Settings</li>
                            </ol>
                        </nav>
                    </div>

                    <!-- Profile Card -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Profile Settings</h5>
                        </div>
                        <div class="card-body">
                            <!-- Profile Information -->
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Employee Name:</strong> {{ Auth::user()->Nama_Karyawan }}</p>
                                    <p><strong>Email:</strong> {{ Auth::user()->Email_Karyawan }}</p>
                                    <p><strong>Department:</strong> {{ Auth::user()->Departement }}</p>
                                    <p><strong>Position:</strong> {{ Auth::user()->Jabatan }}</p>
                                    <p><strong>Status:</strong> {{ Auth::user()->Status_Karyawan }}</p>
                                    {{-- <p><strong>Role:</strong> {{ Auth::user()->Role }}</p> --}}
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Address:</strong> {{ Auth::user()->Alamat }}</p>
                                    <p><strong>Phone Number:</strong> {{ Auth::user()->No_Telepon }}</p>
                                    <p><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse(Auth::user()->Tanggal_Lahir)->format('d M Y') }}</p>
                                    <p><strong>Date of Joining:</strong> {{ \Carbon\Carbon::parse(Auth::user()->Tanggal_Masuk)->format('d M Y') }}</p>
                                    <p><strong>Gender:</strong> {{ Auth::user()->Jenis_Kelamin }}</p>
                                </div>
                            </div>
                    
                            <!-- Update Profile Form -->
                            <h5 class="mt-4">Update Profile Information</h5>
                            <form action="{{ route('updateProfileKaryawan') }}" method="POST">
                                @csrf
                                @method('PUT')
                    
                                <div class="form-group">
                                    <label for="alamat">Address</label>
                                    <input type="text" class="form-control" id="alamat" name="Alamat"
                                        value="{{ Auth::user()->Alamat }}" required>
                                </div>
                    
                                <div class="form-group">
                                    <label for="tanggal_lahir">Date of Birth</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="Tanggal_Lahir"
                                        value="{{ Auth::user()->Tanggal_Lahir }}" required>
                                </div>
                    
                                <div class="form-group">
                                    <label for="no_telepon">Phone Number</label>
                                    <input type="text" class="form-control" id="no_telepon" name="No_Telepon"
                                        value="{{ Auth::user()->No_Telepon }}" required inputmode="numeric" pattern="[0-9]*"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                    
                                <button type="submit" class="btn btn-primary mt-3">Update</button>
                            </form>
                        </div>
                    </div>
                    

                    
                </div>
                    
        
            </div>
            {{-- END CONTENT --}}
        </div>
    </div>
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1500
            });
        </script>
    @endif

    @if(session('error'))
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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