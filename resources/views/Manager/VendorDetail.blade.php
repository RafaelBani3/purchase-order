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
                    <h2>Details Vendor Management</h2>
            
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
            
                    {{-- Card Layout --}}
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Vendor Details</h5>
                            <form action="#" method="POST">
                                <div class="row">
                                    {{-- Left Column --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vendorName">Vendor Name</label>
                                            <input type="text" class="form-control" id="vendorName" value="{{ $vendor->Nama_Vendor }}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="vendorEmail">Vendor Email</label>
                                            <input type="email" class="form-control" id="vendorEmail" value="{{ $vendor->Email_Vendor }}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="vendorPhone">Vendor Phone</label>
                                            <input type="text" class="form-control" id="vendorPhone" value="{{ $vendor->No_Telp_Vendor }}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="vendorPIC">PIC Vendor</label>
                                            <input type="text" class="form-control" id="vendorPIC" value="{{ $vendor->PIC_Vendor }}" readonly>
                                        </div>
                                    </div>
            
                                    {{-- Right Column --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vendorAddress">Vendor Address</label>
                                            <input type="text" class="form-control" id="vendorAddress" value="{{ $vendor->Alamat_Vendor }}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="vendorStatus">Status Vendor</label>
                                            <input type="text" class="form-control" id="vendorStatus" value="{{ $vendor->Status_Vendor }}" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="vendorPassword">Password</label>
                                            <input type="password" class="form-control" id="vendorPassword" value="******" readonly>
                                        </div>
                                        {{-- Reset Password Button --}}
                                        <button type="button" class="btn btn-warning" id="resetPasswordBtn">Reset Password</button>
                                    </div>
                                </div>
            
                                {{-- Documents Section --}}
                                <div class="form-group">
                                    <label for="vendorDocuments">Documents</label>
                                    <ul id="vendorDocuments" class="list-group">
                                        @foreach ($documents as $document)
                                            @php
                                                $fileExtension = pathinfo($document, PATHINFO_EXTENSION);
                                                $icon = match($fileExtension) {
                                                    'pdf' => 'fa-file-pdf',
                                                    'doc', 'docx' => 'fa-file-word',
                                                    'png', 'jpg', 'jpeg' => 'fa-file-image',
                                                    default => 'fa-file'
                                                };
                                            @endphp
                                            <li class="list-group-item">
                                                <i class="fas {{ $icon }} text-primary mr-2"></i>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#documentModal" data-url="{{ asset($document) }}">{{ basename($document) }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
            
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            {{-- END CONTENT --}}
        </div>
    </div>

    
        {{-- Modal for Viewing Documents --}}
        <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="documentModalLabel">Document Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <iframe id="documentFrame" src="" width="100%" height="500px" frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>

        {{-- Script Section --}}
        <script>
            document.getElementById('resetPasswordBtn').addEventListener('click', function() {
                document.getElementById('vendorPassword').value = 'vendor123';  // Reset password
            });

            // Event listener for document modal
            const documentModal = document.getElementById('documentModal');
            documentModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const documentUrl = button.getAttribute('data-url');
                const frame = documentModal.querySelector('#documentFrame');
                frame.src = documentUrl;
            });

            documentModal.addEventListener('hidden.bs.modal', function() {
                const frame = documentModal.querySelector('#documentFrame');
                frame.src = '';
            });
        </script>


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