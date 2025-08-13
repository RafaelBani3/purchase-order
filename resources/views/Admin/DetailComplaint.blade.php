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
    .font-weight-bold {
    font-weight: 700; /* Make text bold */
    }

    .bg-light {
        background-color: #f8f9fa; /* Light background color */
    }

    .bg-success {
        background-color: #28a745; /* Green background for Grand Total */
    }

    .text-white {
        color: white; /* White text color for contrast */
    }

    .text-end {
        text-align: end; /* Right-align text */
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
                    <li class="nav-item active">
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
                    <h2>Detail Complaint Orders</h2>
                
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Detail Complaint Orders</li>
                            </ol>
                        </nav>
                    </div>
                
                    <a href="{{ route('Admin.TerimaBarang') }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>

                    
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h4 class="font-weight-bold">Complaint Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <h5 class="text-muted">Complaint Information</h5>
                                    <p><strong>Complaint Code:</strong> {{ $complaint->Kode_Complaint_Log }}</p>
                                    <p><strong>PO Code:</strong> {{ $complaint->Kode_PO }}</p>
                                    <p><strong>Complaint Type:</strong> {{ $complaint->Tipe_Keluhan }}</p>
                                    <p><strong>Description:</strong> {{ $complaint->Keluhan }}</p>
                                </div>
                    
                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <h5 class="text-muted">Additional Information</h5>
                                    <p><strong>Status:</strong> 
                                        <span class="badge 
                                            {{
                                                $complaint->Status_Keluhan == 'Menunggu Tindakan' ? 'badge-warning' :
                                                ($complaint->Status_Keluhan == 'Dalam Proses' ? 'badge-info' : 'badge-success')
                                            }}">
                                            {{ $complaint->Status_Keluhan }}
                                        </span>
                                    </p>
                                    <p><strong>Follow-Up:</strong> 
                                        {{ $complaint->Tindak_Lanjut ?? 'No follow-up provided.' }}
                                    </p>
                                    <p><strong>Submitted On:</strong> 
                                        {{ \Carbon\Carbon::parse($complaint->Tanggal_Keluhan)->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            <hr>
                            <!-- Evidence Section -->
                            <div class="mt-3">
                                <h5 class="text-muted">Evidence</h5>
                                @if ($complaint->Bukti) <!-- Assuming you have $complaint instead of $log -->
                                @php
                                    $buktiFiles = json_decode($complaint->Bukti, true); // Decode the JSON array
                                @endphp
                                @foreach ($buktiFiles as $bukti)
                                    @php
                                        $fileExtension = pathinfo($bukti, PATHINFO_EXTENSION); // Get the file extension
                                    @endphp
                                    @if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'svg'])) <!-- For image files -->
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-src="{{ asset($bukti) }}">
                                            <img src="{{ asset($bukti) }}" alt="Bukti Keluhan" class="img-thumbnail" style="max-width: 50px; cursor: pointer;">
                                        </a>
                                    @else <!-- For non-image files -->
                                        <a href="{{ asset($bukti) }}" target="_blank">
                                            <img src="{{ asset('icon/file-download.svg') }}" alt="File Bukti Keluhan" class="img-fluid" style="max-width: 50px; cursor: pointer;">
                                        </a>
                                    @endif
                                @endforeach
                            @else
                                <span class="text-danger">Bukti tidak tersedia.</span> <!-- Fallback when no evidence is available -->
                            @endif
                            
                            
                            </div>
                        </div>
                        <!-- Footer with Action -->
                        <div class="card-footer text-right">
                            @if($complaint->Status_Keluhan === 'Selesai')
                                <!-- Button Disabled with Status Message -->
                                <button class="btn btn-success btn-sm text-white" disabled>
                                    <i class="fas fa-check-circle"></i> Barang Sudah dikirim kembali oleh vendor
                                </button>
                            @else
                                <!-- Terima Barang Button -->
                                <a href="#" 
                                    class="btn btn-primary btn-sm text-white btn-terima-barang" 
                                    data-url="{{ route('Admin.FormTerimaBarang', ['kode_po' => $complaint->Kode_PO]) }}">
                                    <i class="fas fa-box-open"></i> Terima Barang
                                </a>
                            @endif
                        </div>

                    </div>
                    
                    

                  
        
                </div>
                
            </div>
        </div>
    
        <script>
            // Listen for the button click
            document.querySelector('.btn-terima-barang').addEventListener('click', function (e) {
                e.preventDefault(); // Prevent the default action of the link
                
                // Get the URL from the data-url attribute
                var url = this.getAttribute('data-url');
                
                // Show SweetAlert confirmation popup
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to accept this item?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, accept it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    // If the user clicks "Yes"
                    if (result.isConfirmed) {
                        // Redirect to the URL (form submission or any action)
                        window.location.href = url;
                    }
                });
            });
        </script>

        <script>
            // When an image thumbnail is clicked, set the larger image in the modal
            document.addEventListener('DOMContentLoaded', function () {
                const imageLinks = document.querySelectorAll('[data-bs-toggle="modal"][data-bs-target="#imageModal"]');
                
                imageLinks.forEach(link => {
                    link.addEventListener('click', function () {
                        const imageSrc = this.getAttribute('data-src'); // Get the image source from the link
                        document.getElementById('imageModalContent').src = imageSrc; // Set the modal image source
                    });
                });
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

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