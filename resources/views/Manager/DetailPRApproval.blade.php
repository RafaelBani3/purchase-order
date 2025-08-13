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
                    <li class="nav-item active">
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

                    <h2>Detail Purchase Request </h2>
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Manager</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Detail Purchase Request</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <!-- Tombol Kembali -->
                        <a href="{{ route('Manager.PRApprovalPage') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    
                        <!-- Tombol Approve dan Reject -->
                        <div class="d-flex">
                            @if(!in_array($request->Status_PR, ['DiSetujui', 'DiProses', 'Selesai']))
                                <!-- Approve Button -->
                                <button class="btn btn-success text-white" style="margin-right:10px" id="approveBtn">Approve</button>
                        
                                <!-- Reject Button -->
                                <button class="btn btn-danger text-white" id="rejectBtn">Reject</button>
                            @endif
                        </div>
                    </div>
                    
                    
                    <!-- Card Container untuk Detail PR -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white fw-bold">
                            <h5 class="mt-2 mb-2">Detail Purchase Request</h5>
                        </div>
                    
                        <div class="card-body">
                            <div class="row">
                                <!-- PR Code -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0"><strong>PR Code:</strong></h6>
                                    <p class="text-secondary">{{ $request->Kode_PR }}</p>
                                </div>
                    
                                <!-- Date Created -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0"><strong>Date Created:</strong></h6>
                                    <p class="text-secondary">{{ $request->Tanggal_Dibuat }}</p>
                                </div>
                    
                                <!-- Required Date -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0"><strong>Required Date:</strong></h6>
                                    <p class="text-secondary">{{ $request->Tanggal_Diperlukan }}</p>
                                </div>
                    
                                <!-- PR Purpose -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0"><strong>PR Purpose:</strong></h6>
                                    <p class="text-secondary">{{ $request->Tujuan_PR }}</p>
                                </div>
                    
                                <!-- Requested By -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0"><strong>Requested By:</strong></h6>
                                    <p class="text-secondary">{{ $request->dataKaryawan->Nama_Karyawan }}</p>
                                </div>
                    
                                <!-- Status -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0"><strong>Status:</strong></h6>
                                    <p>
                                        @if ($request->Status_PR == 'Menunggu Approval')
                                            <span class="badge rounded-pill bg-warning text-white fw-bold px-3 py-2">
                                                <i class="fas fa-clock me-1"></i> Waiting For Approval
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-success text-white fw-bold px-3 py-2">
                                                {{ $request->Status_PR }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
            
                    <!-- Card untuk Item Details -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold">
                            <h5 class="mt-3">Item Details</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Item Name</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $index => $item)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $item->masterBarang->Nama_Barang }}</td>
                                        <td class="text-center">{{ $item->Jumlah_Barang }}</td>
                                        <td class="text-center">{{ $item->masterBarang->Satuan }}</td>
                                        <td class="text-center">{{ $item->Deskripsi_Barang }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>        
        </div>

    {{-- POP UP Konfirmasi Approve dan Reject --}}
    <script>
        // Menangani klik pada tombol Approve
        document.getElementById('approveBtn').addEventListener('click', function() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to approve this Purchase Request!",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'No, cancel',
                confirmButtonText: 'Yes, approve it!',
                customClass: {
                    cancelButton: 'btn btn-danger text-white',
                    confirmButton: 'btn btn-success text-white',
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route("Manager.PRApprove", $request->Kode_PR) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            message: 'approve'
                        })
                    })
                    .then(response => {
                        if (response.ok) {
                            Swal.fire('Approved!', 'The Purchase Request has been approved.', 'success')
                                .then(() => {
                                    window.location.href = '{{ route("Manager.PRApprovalPage") }}';
                                });
                        } else {
                            Swal.fire('Error!', 'There was a problem approving the request.', 'error');
                        }
                    });
                }
            });
        });


        // Menangani klik pada tombol Reject
        document.getElementById('rejectBtn').addEventListener('click', function() {
            Swal.fire({
                title: 'Please provide a reason for rejecting',
                input: 'textarea',
                inputLabel: 'Reason for rejection',
                inputPlaceholder: 'Enter the reason for rejecting this request...',
                inputAttributes: {
                    'aria-label': 'Type your reason here'
                },
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                confirmButtonText: 'Next',
                preConfirm: (reason) => {
                    // Jika alasan kosong, tampilkan peringatan
                    if (!reason) {
                        Swal.showValidationMessage('You need to provide a reason');
                    } else {
                        return reason;
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const reason = result.value; // Ambil alasan dari input

                    // Tampilkan konfirmasi reject
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You are about to reject this Purchase Request!",
                        icon: 'error',
                        showCancelButton: true,
                        cancelButtonText: 'No, cancel',
                        confirmButtonText: 'Yes, reject it!',
                        customClass: {
                            cancelButton: 'btn btn-danger text-white',    // Tombol 'No' berwarna merah
                            confirmButton: 'btn btn-success text-white',  // Tombol 'Yes' berwarna hijau
                        },
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('{{ route("Manager.PRReject", $request->Kode_PR) }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    message: 'reject',
                                    reason: reason  // Kirim alasan penolakan
                                })
                            })
                            .then(response => {
                                if (response.ok) {
                                    Swal.fire('Rejected!', 'The Purchase Request has been Rejected.', 'success')
                                        .then(() => {
                                            window.location.href = '{{ route("Manager.PRApprovalPage") }}';
                                        });
                                } else {
                                    Swal.fire('Error!', 'There was a problem rejecting the request.', 'error');
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>
    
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