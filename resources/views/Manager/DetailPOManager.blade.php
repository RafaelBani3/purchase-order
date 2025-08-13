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
                    <h2>Detail Purchase Orders</h2>
                
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Detail Purchase Orders</li>
                            </ol>
                        </nav>
                    </div>
                
                    <a href="{{ route('Manager.LaporanPO') }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>

                    {{-- <a href="{{ route('Admin.ExportPDF', ['kode_po' => $po->Kode_PO]) }}" class="btn btn-danger mb-4 text-white" style="float: right">
                        🖨️ Export To PDF
                    </a> --}}

                    <!-- Card Container untuk Detail PO -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white fw-bold">
                            <h5 class="mt-2 mb-2">Detail Purchase Orders</h5>
                        </div>
                
                        <div class="card-body">
                            <div class="row mb-3">
                                <!-- PO Code -->
                                <div class="col-md-6">
                                    <label for="po_code" class="form-label"><strong>PO Code:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">📄</span>
                                        <input type="text" class="form-control form-control-sm" id="po_code" value="{{ $po->Kode_PO }}" readonly>
                                        <input type="hidden" class="form-control form-control-sm" id="po_code" value="{{ $po->Kode_PR }}" readonly>
                                    </div>
                                </div>
                            
                                <!-- Vendor -->
                                <div class="col-md-6">
                                    <label for="vendor" class="form-label"><strong>Vendor:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">🏢</span>
                                        <input type="text" class="form-control form-control-sm" id="vendor" value="{{ $po->vendor->Nama_Vendor }}" readonly>
                                        <input type="hidden" class="form-control form-control-sm" id="vendor" value="{{ $po->vendor->Kode_Vendor }}" readonly>
                                    </div>
                                </div>

                                <!-- Tanggal_PO_Dibuat -->
                                <div class="col-md-6 mt-3">
                                    <label for="project_name" class="form-label"><strong>Purchase Order Date:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">📅</span>
                                        <input type="text" class="form-control form-control-sm" id="project_name" value="{{ $po->Tanggal_PO_Dibuat }}" readonly>
                                    </div>
                                </div>

                               <!-- Tanggal Barang Diperlukan -->
                                <div class="col-md-6 mt-3">
                                    <label for="project_name" class="form-label"><strong>Purchase Orders Required Date:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">🗓️</span>
                                        <input type="text" class="form-control form-control-sm" id="project_name" 
                                            value="{{ \Carbon\Carbon::parse($po->Tanggal_Diperlukan)->format('Y-m-d') }}" readonly>
                                    </div>
                                </div>

                            
                                <!-- Project Name -->
                                <div class="col-md-6 mt-3">
                                    <label for="project_name" class="form-label"><strong>Project Name:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">📂</span>
                                        <input type="text" class="form-control form-control-sm" id="project_name" value="{{ $po->Project_Name }}" readonly>
                                    </div>
                                </div>

                                <!-- Alamat Perusahaaan -->
                                <div class="col-md-6 mt-3">
                                    <label for="project_name" class="form-label"><strong>Alamat Perusahaan:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">🏠</span>
                                        <input type="text" class="form-control form-control-sm" id="project_name" value="{{ $po->Alamat_Perusahaan }}" readonly>
                                    </div>
                                </div>
                            
                                <!-- Tujan PO -->
                                <div class="col-md-6 mt-3">
                                    <label for="grand_total" class="form-label"><strong>Purchase Orders Purpose:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">📍</span>
                                        <input type="text" class="form-control form-control-sm" id="grand_total" value="{{ $po->Tujuan_PO }}" readonly>
                                    </div>
                                </div>

                                <!-- Request By -->
                                <div class="col-md-6 mt-3">
                                    <label for="grand_total" class="form-label"><strong>Request By:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="color: #4B49AC"> <i class="fas fa-user"> </i></span>
                                        <input type="text" class="form-control form-control-sm" id="grand_total" value="{{ $po->purchaseRequest->dataKaryawan->Nama_Karyawan }}" readonly>
                                    </div>
                                </div>

                                <!-- Term Of Payment -->
                                <div class="col-md-6 mt-3">
                                    <label for="grand_total" class="form-label"><strong>Term Of Payment:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">📜</span>
                                        <input type="text" class="form-control form-control-sm" id="grand_total" value="{{ $po->Term_Of_Payment }}" readonly>
                                    </div>
                                </div>

                                <!-- Term Of Payment -->
                                <div class="col-md-6 mt-3">
                                    <label for="grand_total" class="form-label"><strong>Status Pembayaran</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">📜</span>
                                        <input type="text" class="form-control form-control-sm" id="grand_total" value="Menunggu Pembayaran" readonly>
                                    </div>
                                </div>

                                <!-- Status By -->
                                <div class="col-md-6 mt-3">
                                    <label for="status" class="form-label"><strong>Purchase Orders Status:</strong></label>
                                    <div class="input-group">
                                        <span class="input-group-text">🕒</span>
                                        <input type="text" class="form-control form-control-sm" id="status" 
                                            value="@if ($po->Status_PO == 'Menunggu Approval') Waiting For Approval @elseif ($po->Status_PO == 'DiSetujui') Approved @else {{ $po->Status_PO }} @endif" readonly>
                                    </div>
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
                                        <th class="text-center">Description</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Unit Price</th>
                                        <th class="text-center">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $subtotal = 0; // Initialize subtotal variable
                                        $discountAmount = $po->Discount;
                                    @endphp
                                    @foreach ($po->items as $index => $item)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $item->Nama_Barang }}</td>
                                            <td>{{ $item->Deskripsi_Barang }}</td>
                                            <td class="text-center">{{ $item->Jumlah_Barang }} {{ $item->masterBarang->Satuan }}</td>
                                            <td class="text-end">IDR {{ number_format($item->Harga_Barang, 2) }}</td>
                                            <td class="text-end">IDR {{ number_format($item->Total_Harga, 2) }}</td>
                                            @php
                                                $subtotal += $item->Total_Harga; // Add item total to subtotal
                                            @endphp
                                        </tr>
                                    @endforeach
                            
                                    <!-- Calculate and Highlight Subtotal -->
                                    <tr class="font-weight-bold bg-light text-end">
                                        <td colspan="5" class="text-right">Subtotal</td>
                                        <td class="text-end">IDR {{ number_format($subtotal, 2) }}</td>
                                    </tr>
                                    
                                    <!-- Display Discount with Highlight -->
                                    @php
                                        $discountPercentage = ($discountAmount / $subtotal) * 100;
                                    @endphp
                                    <tr class="font-weight-bold bg-light text-end">
                                        <td colspan="5" class="text-right">Discount ({{ $discountPercentage }}%)</td>
                                        <td class="text-end">IDR {{ number_format($discountAmount, 2) }}</td>
                                    </tr>
                                    
                                    <!-- Add VAT (if applicable) -->
                                    <tr class="font-weight-bold bg-light text-end">
                                        <td colspan="5" class="text-right">VAT (10%)</td>
                                        <td class="text-end">IDR {{ number_format($subtotal * 0.12, 2) }}</td>
                                    </tr>
                                    
                                    <!-- Display Shipping Cost with Highlight -->
                                    <tr class="font-weight-bold bg-light text-end">
                                        <td colspan="5" class="text-right">Shipping Cost</td>
                                        <td class="text-end">IDR {{ number_format($po->Shipping_Cost, 2) }}</td>
                                    </tr>
                                    
                                    <!-- Display Grand Total with Highlight -->
                                    <tr class="font-weight-bold bg-success text-white text-end">
                                        <td colspan="5" class="text-right">Grand Total</td>
                                        <td class="text-end">IDR {{ number_format($po->Grand_Total, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            
                        </div>
                    </div>

                    <!-- Maintenance History -->
                    <!-- Maintenance History Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Maintenance History</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-dark text-dark">
                                    <tr class="text-dark">
                                        <th class="text-dark" >Tanggal</th>
                                        <th class="text-dark">Deskripsi Maintenance</th>
                                        <th class="text-dark">Status</th>
                                        <th class="text-dark">Bukti Maintenance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($asset->maintenanceHistory as $history)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($history->Tanggal_Maintenance)->translatedFormat('d F Y') }}</td>
                                            <td>{{ $history->Catatan ?: 'Tidak ada deskripsi' }}</td>
                                            <td>{{ $history->Status_Asset }}</td>
                                            <td>
                                                @if($history->Bukti_Maintenance)
                                                    @php $proofs = explode(',', $history->Bukti_Maintenance); @endphp
                                                    @foreach ($proofs as $index => $proof)
                                                        <button class="btn btn-info btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#maintenanceProofModal" onclick="showProof('{{ $proof }}', 'Bukti {{ $index + 1 }}')">
                                                            Bukti {{ $index + 1 }}
                                                        </button>
                                                    @endforeach
                                                @else
                                                    <span class="text-danger">Tidak ada bukti</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <!-- Modal untuk Menampilkan Bukti Maintenance -->
    <div class="modal fade" id="maintenanceProofModal" tabindex="-1" aria-labelledby="maintenanceProofModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="maintenanceProofModalLabel">Bukti Maintenance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="proofContent"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showProof(fileUrl, title) {
            // Get file extension to determine the type (image, video, PDF)
            const fileExtension = fileUrl.split('.').pop().toLowerCase();
            let proofContent = '';

            // Check file type and display accordingly
            if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
                proofContent = `<img src="${fileUrl}" class="img-fluid" alt="${title}">`;
            } else if (fileExtension === 'pdf') {
                proofContent = `<embed src="${fileUrl}" type="application/pdf" width="100%" height="600px" alt="${title}">`;
            } else if (['mp4', 'webm', 'ogg'].includes(fileExtension)) {
                proofContent = `<video controls width="100%" height="auto"><source src="${fileUrl}" type="video/${fileExtension}">Your browser does not support the video tag.</video>`;
            } else {
                proofContent = `<span class="text-danger">Format file tidak didukung</span>`;
            }

            // Insert the content into the modal
            document.getElementById('proofContent').innerHTML = proofContent;
        }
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