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
                    <li class="nav-item active">
                        <a class="nav-link active" href="{{ route('Manager.DataKaryawan') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/users-filled.svg') }}" width="20px" height="20px">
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
                    <h2 class="mb-4">Edit Employee Data</h2>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Manager</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Edit Employee Data</li>
                        </ol>
                    </nav>

                    <!-- Tombol Kembali -->

                    <a href="{{ route('Manager.DataKaryawan') }}" class="btn btn-primary mb-3">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                
                    <h2 class="mb-4">Edit Data Karyawan</h2>
                    {{-- {{ route('karyawan.update', $karyawan->Kode_Karyawan) }} --}}
                    <form action="{{ route('Manager.UpdateKaryawan', $karyawan->Kode_Karyawan) }}" method="POST">
                        @csrf
                        @method('PUT')
                    
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Employee Name -->
                                <div class="mb-3">
                                    <label for="Nama_Karyawan" class="form-label">Employee Name</label>
                                    <input type="text" class="form-control" id="Nama_Karyawan" name="Nama_Karyawan" value="{{ old('Nama_Karyawan', $karyawan->Nama_Karyawan) }}" required>
                                </div>
                        
                                <!-- Employee Email -->
                                <div class="mb-3">
                                    <label for="Email_Karyawan" class="form-label">Employee Email</label>
                                    <input type="email" class="form-control" id="Email_Karyawan" name="Email_Karyawan" value="{{ old('Email_Karyawan', $karyawan->Email_Karyawan) }}" required>
                                </div>
                        
                                <!-- Address -->
                                <div class="mb-3">
                                    <label for="Alamat" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="Alamat" name="Alamat" value="{{ old('Alamat', $karyawan->Alamat) }}" required>
                                </div>
                        
                                <!-- Date of Birth -->
                                <div class="mb-3">
                                    <label for="Tanggal_Lahir" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="Tanggal_Lahir" name="Tanggal_Lahir" value="{{ old('Tanggal_Lahir', $karyawan->Tanggal_Lahir) }}" required>
                                </div>
                        
                                <!-- Phone Number -->
                                <div class="mb-3">
                                    <label for="No_Telepon" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" id="No_Telepon" name="No_Telepon" value="{{ old('No_Telepon', $karyawan->No_Telepon) }}" required>
                                </div>
                            </div>
                        
                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Password -->
                                <div class="mb-5">
                                    <label for="Password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="Password" name="Password" placeholder="Leave empty if you don't want to change the password">
                                    <button type="button" class="btn btn-warning mt-2 mb-2" id="resetPasswordBtn" style="float: right; padding-bottom:10px">Reset Password</button>
                                </div>
                        
                                <!-- Gender -->
                                <div class="mb-3">
                                    <label for="Jenis_Kelamin" class="form-label">Gender</label>
                                    <select class="form-select" id="Jenis_Kelamin" name="Jenis_Kelamin" required>
                                        <option value="Laki-Laki" {{ $karyawan->Jenis_Kelamin == 'Laki-Laki' ? 'selected' : '' }}>Male</option>
                                        <option value="Perempuan" {{ $karyawan->Jenis_Kelamin == 'Perempuan' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                        
                                <!-- Job Title -->
                                <div class="mb-3">
                                    <label for="Jabatan" class="form-label">Job Title</label>
                                    <select class="form-control" id="Jabatan" name="Jabatan" required>
                                        <option value="Manager" {{ $karyawan->Jabatan == 'Manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="Supervisor" {{ $karyawan->Jabatan == 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                                        <option value="Staff" {{ $karyawan->Jabatan == 'Staff' ? 'selected' : '' }}>Staff</option>
                                        <option value="Operator" {{ $karyawan->Jabatan == 'Operator' ? 'selected' : '' }}>Operator</option>
                                        <option value="Intern" {{ $karyawan->Jabatan == 'Intern' ? 'selected' : '' }}>Intern</option>
                                    </select>
                                </div>
                        
                                <!-- Department -->
                                <div class="mb-3">
                                    <label for="Departement" class="form-label">Department</label>
                                    <select class="form-control" id="Departement" name="Departement" required>
                                        <option value="IT" {{ $karyawan->Departement == 'IT' ? 'selected' : '' }}>IT Department</option>
                                        <option value="Trading" {{ $karyawan->Departement == 'Trading' ? 'selected' : '' }}>Trading Department</option>
                                        <option value="Finance" {{ $karyawan->Departement == 'Finance' ? 'selected' : '' }}>Finance Department</option>
                                        <option value="Human Resource" {{ $karyawan->Departement == 'Human Resource' ? 'selected' : '' }}>HR Department</option>
                                        <option value="Marketing" {{ $karyawan->Departement == 'Marketing' ? 'selected' : '' }}>Marketing Department</option>
                                        <option value="Legal" {{ $karyawan->Departement == 'Legal' ? 'selected' : '' }}>Legal Department</option>
                                        <option value="Operations" {{ $karyawan->Departement == 'Operations' ? 'selected' : '' }}>Operations Department</option>
                                    </select>
                                </div>
                        
                                <!-- Employee Status -->
                                <div class="mb-3">
                                    <label for="Status_Karyawan" class="form-label">Employee Status</label>
                                    <select class="form-select" id="Status_Karyawan" name="Status_Karyawan" required>
                                        <option value="Aktif" {{ $karyawan->Status_Karyawan == 'Aktif' ? 'selected' : '' }}>Active</option>
                                        <option value="Non-Aktif" {{ $karyawan->Status_Karyawan == 'Non-Aktif' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                        
                                <!-- Role -->
                                <div class="mb-3">
                                    <label for="Role" class="form-label">Role</label>
                                    <select class="form-select" id="Role" name="Role" required>
                                        <option value="Manager" {{ $karyawan->Role == 'Manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="Employee" {{ $karyawan->Role == 'Employee' ? 'selected' : '' }}>Employee</option>
                                        <option value="Admin" {{ $karyawan->Role == 'Admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </div>
                        
                                <!-- Join Date -->
                                <div class="mb-3">
                                    <label for="Tanggal_Masuk" class="form-label">Join Date</label>
                                    <input type="date" class="form-control" id="Tanggal_Masuk" name="Tanggal_Masuk" value="{{ old('Tanggal_Masuk', $karyawan->Tanggal_Masuk) }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="float: right;">Save Changes</button>
                        
                    </form>
                    

                    
                </div>
            </div>
            {{-- END CONTENT --}}
        </div>
    </div>

    <script>
        document.getElementById('resetPasswordBtn').addEventListener('click', function() {
            // Set password field value to the default value
            document.getElementById('Password').value = 'karyawan123';
        });
    </script>


        <script>
            // Inisialisasi tooltips Bootstrap
            document.addEventListener('DOMContentLoaded', function () {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                })
            });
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

        @if (session('success'))
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            </script>
        @endif

        @if (session('error'))
            <script>
                Swal.fire({
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    icon: 'error',
                    confirmButtonText: 'Coba Lagi'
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- endinject -->
        <!-- Custom js for this page-->
        <script src="{{ asset('Asset/js/jquery.cookie.js') }}"></script>
        <script src="{{ asset('Asset/js/dashboard.js') }}"></script>
        <!-- <script src="assets/js/Chart.roundedBarCharts.js"></script> -->
        <!-- End custom js for this page-->
    </body>
</html>