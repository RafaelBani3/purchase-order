<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                <h2>Asset Approval Page</h2>
            
                <!-- Breadcrumb -->
                <div class="container-breadcrumb mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Manager</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Asset Approval</li>
                        </ol>
                    </nav>
                </div>
            
                <!-- Asset Approval Card -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0 mt-2">Pending Asset Approvals</h5>
                    </div>
                
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center">Asset Code</th>
                                        <th class="text-center">Item Name</th>
                                        <th class="text-center">Department</th>
                                        <th class="text-center">Item Quantity</th>
                                        <th class="text-center">Asset Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($assets as $asset)
                                        <tr>
                                            <td class="text-center">{{ $asset->Kode_Asset }}</td>
                                            <td class="text-center">{{ $asset->Nama_Barang }}</td>
                                            <td class="text-center">{{ $asset->Departement }}</td>
                                            <td class="text-center">{{ $asset->Jumlah_Barang }}</td>
                                            <td class="text-center">{{ $asset->Status_Asset }}</td>
                                            <td class="text-center">
                                                <!-- Approve Button -->
                                                <button class="btn btn-success btn-sm" onclick="approveAsset('{{ $asset->Kode_Asset }}')">Approve</button>
                
                                                {{-- <!-- Reject Button -->
                                                <button class="btn btn-danger btn-sm" onclick="rejectAsset('{{ $asset->Kode_Asset }}')">Reject</button> --}}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No pending asset approvals available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                
                            <!-- Custom Pagination -->
                            @if($assets->count() > 0)
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="text-muted">
                                    Showing <strong>{{ $assets->firstItem() }}</strong> - <strong>{{ $assets->lastItem() }}</strong> of <strong>{{ $assets->total() }}</strong> entries
                                </div>
                                <nav>
                                    <ul class="pagination mb-0">
                                        <!-- Previous Button -->
                                        <li class="page-item @if($assets->onFirstPage()) disabled @endif">
                                            <a class="page-link" href="{{ $assets->previousPageUrl() }}" aria-label="Previous">
                                                <i class="fa fa-angle-left"></i>
                                            </a>
                                        </li>
                
                                        <!-- Page Number -->
                                        @foreach($assets->getUrlRange(1, $assets->lastPage()) as $page => $url)
                                            <li class="page-item @if($page == $assets->currentPage()) active @endif">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endforeach
                
                                        <!-- Next Button -->
                                        <li class="page-item @if(!$assets->hasMorePages()) disabled @endif">
                                            <a class="page-link" href="{{ $assets->nextPageUrl() }}" aria-label="Next">
                                                <i class="fa fa-angle-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
        
        
        {{-- END CONTENT --}}
      </div>
    </div>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK'
            });
        @endif
    
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}',
                confirmButtonText: 'OK'
            });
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        // Fungsi untuk approve asset (POST Request)
        function approveAsset(kodeAsset) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to approve this asset?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Approve!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim POST request
                    sendPostRequest('/Manager/Asset/Approve/' + kodeAsset);
                }
            });
        }
    
        // Fungsi untuk reject asset (POST Request + alasan)
        function rejectAsset(kodeAsset) {
            Swal.fire({
                title: 'Reject Reason',
                input: 'textarea',
                inputLabel: 'Reason for rejection',
                inputPlaceholder: 'Enter your reason...',
                showCancelButton: true,
                confirmButtonText: 'Submit',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'You need to provide a reason!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const reason = result.value;
                    sendPostRequest('/Manager/Asset/Reject/' + kodeAsset, { reason: reason });
                }
            });
        }
    
        // Fungsi untuk mengirimkan POST Request
        function sendPostRequest(url, data = {}) {
    console.log('Sending request to:', url);
    console.log('Payload:', data);

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('Raw Response:', response);
        return response.json();
    })
    .then(result => {
        console.log('Parsed Response:', result);
        if (result.success) {
            Swal.fire('Success', result.message, 'success').then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    })
    .catch(error => {
        console.error('Fetch Error:', error);
        Swal.fire('Error', 'Request failed!', 'error');
    });
}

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