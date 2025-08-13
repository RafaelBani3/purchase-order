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
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-STfmY9vFcN9x17pX5O0AuOIpMbAwBv6CEtSK7O/IK76oxzRn3RuEX4Kf6r37XIx6" crossorigin="anonymous">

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
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('Admin.dashboard') }}">
                            <i class="mdi mdi-view-dashboard menu-icon"></i>

                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                
                    {{-- Purchase Order Button --}}
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('Admin.POPage') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/shopping-cart.svg') }}" width="20px" height="20px">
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

             <!-- MAIN CONTENT -->
            <div class="main-panel">
                {{-- Wrapper --}}
                <div class="content-wrapper">
                    <h2>Details RFQ FROM VENDOR</h2>
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Purchase Request</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Details RFQ Process</li>
                        </ol>
                    </nav>

                    <!-- BACK BUTTON -->
                    <a href="{{ route('Admin.RFQVendors', ['Kode_RFQ' => $rfqVendor->Kode_RFQ]) }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                                        
                    <div class="card-footer">
                        @if (!in_array($rfqVendor->Status_RFQ_Vendor, ['Accepted', 'Rejected']))
                            <div class="d-flex justify-content-end" style="padding: 2px">
                                <form method="POST" action="{{ route('Admin.acceptRfqVendor') }}" id="acceptForm" class="mr-2">
                                    @csrf
                                    <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                                    <button type="submit" class="btn btn-success text-white" id="acceptBtn">Accept</button>
                                </form>
                                
                                <form method="POST" action="" id="rejectForm">
                                    @csrf
                                    <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                                    <button type="submit" class="btn btn-danger text-white" id="rejectBtn">Reject</button>
                                </form>
                            </div>
                        @endif
                    </div>
                    

                    {{-- CARD DETAILS RFQ VENDOR --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white fw-bold">
                            <h5 class="mt-3">RFQ Vendor Details</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold">Vendor Information</h6>
                            <table class="table table-bordered">
                                <tr>
                                    <th>RFQ Vendor Code</th>
                                    <td>{{ $rfqVendor->Kode_RFQ_Vendor }}</td>
                                </tr>
                                <tr>
                                    <th>Vendor Name</th>
                                    <td>{{ $rfqVendor->vendor->Nama_Vendor ?? 'No Vendor Assigned' }}</td>
                                </tr>
                                <tr>
                                    <th>Shipping Cost</th>
                                    <td>Rp {{ number_format($rfqVendor->Shipping_Cost, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td>{{ number_format($rfqVendor->Discount_Percentage, 2) }}%</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge 
                                            @if ($rfqVendor->Status_RFQ_Vendor == 'Negotiation Ongoing') 
                                                bg-info 
                                            @elseif ($rfqVendor->Status_RFQ_Vendor == 'Finalized') 
                                                bg-success 
                                            @elseif ($rfqVendor->Status_RFQ_Vendor == 'Negotiation Failed') 
                                                bg-danger 
                                            @elseif ($rfqVendor->Status_RFQ_Vendor == 'Pending') 
                                                bg-warning 
                                            @else 
                                                bg-secondary 
                                            @endif">
                                            {{ $rfqVendor->Status_RFQ_Vendor }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $rfqVendor->Keterangan }}</td>
                                </tr>
                            </table>
                            
                            {{-- Item Detail Table --}}
                            <h6 class="fw-bold mt-4">Items in RFQ</h6>
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Item Name</th>
                                        <th>Brand</th>
                                        <th>Specification</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $subtotal = 0;
                                    @endphp
                                    @foreach ($rfqVendor->rfqVendorDetails as $detail)
                                    @php
                                        $totalPrice = $detail->Jumlah_Barang * $detail->Harga_Barang;
                                    @endphp
                                    <tr>
                                        <td>{{ $detail->Nama_Barang }}</td>
                                        <td>{{ $detail->Brand }}</td>
                                        <td>{{ $detail->catatan_barang }}</td>
                                        <td class="text-center">{{ $detail->Jumlah_Barang }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->Harga_Barang, 2) }}</td>
                                        <td class="text-end">Rp {{ number_format($totalPrice, 2) }}</td>
                                    </tr>
                                    @php
                                        $subtotal += $totalPrice;
                                    @endphp
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    @php
                                        $discountPercentage = $rfqVendor->Discount_Percentage ?? 0;
                                        $shippingCost = $rfqVendor->Shipping_Cost ?? 0;
                                        $discountAmount = $subtotal * ($discountPercentage / 100);
                                        $subtotalAfterDiscount = $subtotal - $discountAmount;
                                        $vatAmount = $subtotalAfterDiscount * 0.12; // 12% VAT
                                        $totalBeforeShipping = $subtotalAfterDiscount + $vatAmount;
                                        $grandTotal = $totalBeforeShipping + $shippingCost;
                                    @endphp
                                    <tr class="table-secondary">
                                        <th colspan="5" class="text-end">Subtotal</th>
                                        <th class="text-end">Rp {{ number_format($subtotal, 2) }}</th>
                                    </tr>
                                    <tr class="table-secondary">
                                        <th colspan="5" class="text-end">Discount ({{ $discountPercentage }}%)</th>
                                        <th class="text-end">Rp {{ number_format($discountAmount, 2) }}</th>
                                    </tr>
                                    <tr class="table-secondary">
                                        <th colspan="5" class="text-end">Subtotal After Discount</th>
                                        <th class="text-end">Rp {{ number_format($subtotalAfterDiscount, 2) }}</th>
                                    </tr>
                                    <tr class="table-secondary">
                                        <th colspan="5" class="text-end">VAT (12%)</th>
                                        <th class="text-end">Rp {{ number_format($vatAmount, 2) }}</th>
                                    </tr>
                                    <tr class="table-secondary">
                                        <th colspan="5" class="text-end">Shipping Cost</th>
                                        <th class="text-end">Rp {{ number_format($shippingCost, 2) }}</th>
                                    </tr>
                                    <tr class="table-secondary fw-bold">
                                        <th colspan="5" class="text-end">Grand Total</th>
                                        <th class="text-end">Rp {{ number_format($grandTotal, 2) }}</th>
                                    </tr>
                                </tfoot>
                                
                            </table>

                            <!-- Summary Budget -->
                            <div class="mt-3 text-end">
                                <p class="small text-muted">
                                    <strong>Budget Summary:</strong> 
                                    <br> 
                                    Budget Available: <span class="fw-bold">Rp {{ number_format($budgetAmount, 2) }}</span> 
                                    <br>
                                    Grand Total: <span class="fw-bold">Rp {{ number_format($grandTotal, 2) }}</span>
                                </p>

                                @if($grandTotal > $budgetAmount)
                                    <p class="text-danger small">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Grand Total melebihi budget yang tersedia! Harap tinjau ulang anggaran.
                                    </p>
                                @else
                                    <p class="text-success small">
                                        <i class="bi bi-check-circle-fill"></i> Grand Total masih dalam batas anggaran.
                                    </p>
                                @endif
                            </div>

                        </div>
                    </div>

                    <!-- CARD FOR RFQ NEGOTIATIONS -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-warning text-white fw-bold">
                            <h5 class="mt-3">RFQ NEGOTIATIONS</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th class="text-center">ID RFQ Negotiation</th>
                                            <th class="text-center">Vendor Name</th>
                                            <th class="text-center">Admin Price Offer</th>
                                            <th class="text-center">Vendor Price Offer</th>
                                            <th class="text-center">Shipping Cost</th>
                                            <th class="text-center">Discount (%)</th>
                                            <th class="text-center">Created By</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($rfqNegotiations->count() == 0)
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">BELUM ADA PENAWARAN</td>
                                            </tr>
                                        @else
                                            @foreach($rfqNegotiations as $index => $negotiation)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td class="text-center text-primary">{{ $negotiation->Kode_RFQ_Negotiation }}</td>
                                                <td class="text-center">{{ $negotiation->vendor->Nama_Vendor ?? 'No Vendor' }}</td>
                                                <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Admin, 2) }}</td>
                                                <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Vendor, 2) }}</td>
                                                <td class="text-end">Rp {{ number_format($negotiation->Shipping_Cost, 2) }}</td>
                                                <td class="text-center">{{ number_format($negotiation->Discount, 2) }}</td>
                                                <td class="text-center">
                                                    @if($negotiation->Role == 'Admin')
                                                        <span class="badge bg-primary">{{ $negotiation->Role }}</span>
                                                    @elseif($negotiation->Role == 'Vendor')
                                                        <span class="badge bg-success">{{ $negotiation->Role }}</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $negotiation->Role }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge {{ $negotiation->Status == 'Negotiation Ongoing' ? 'bg-info' : ($negotiation->Status == 'Finalized' ? 'bg-success' : 'bg-danger') }}">
                                                        {{ $negotiation->Status }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <div class="text-end mt-4 mb-4">
                                @if ($rfqNegotiations->where('Status', 'Canceled')->count() == 0 && $rfqNegotiations->where('Status', 'Finalized')->count() == 0)
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#negotiationModal{{ $rfqVendor->Kode_RFQ_Vendor }}">
                                        Ajukan Penawaran
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    {{-- END DETAILS --}}
                </div>
                {{-- End Wrapper --}}
            </div>
            {{-- End COntent --}}
        </div>


    {{-- Modal Ajukan Penawaran --}}
    <div class="modal fade" id="negotiationModal{{ $rfqVendor->Kode_RFQ_Vendor }}" tabindex="-1" aria-labelledby="negotiationModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="negotiationModalLabel{{ $rfqVendor->Kode_RFQ_Vendor }}">Negotiate Offer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('Admin.SubmitNegotiations') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendor->Kode_RFQ_Vendor }}">
                        <input type="hidden" name="Kode_Vendor" value="{{ $rfqVendor->vendor->Kode_Vendor ?? '' }}">
                        <input type="hidden" name="Kode_RFQ" value="{{ $rfqVendor->Kode_RFQ ?? '' }}">
                        <input type="hidden" name="Kode_PR" value="{{ $rfqVendor->Kode_PR }}">
                        <!-- Table of Items -->
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Notes</th>
                                    <th>Current Price</th>
                                    <th>Proposed Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rfqVendor->rfqVendorDetails as $detail)
                                <tr>
                                    <input type="hidden" name="Kode_RFQ_Vendor_details[{{ $detail->Kode_RFQ_Vendor_details }}]" value="{{ $detail->Kode_RFQ_Vendor_details }}">
                                    <td>{{ $detail->Nama_Barang }}</td>
                                    <td>{{ $detail->catatan_barang }}</td>
                                    <td>Rp {{ number_format($detail->Harga_Barang, 2) }}</td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input 
                                                type="text" 
                                                name="Harga_Tawar_Admin[{{ $detail->Kode_RFQ_Vendor_details }}]" 
                                                class="form-control" 
                                                placeholder="Propose Price" 
                                                required 
                                                oninput="formatCurrency(this, 'priceDifference{{ $detail->Kode_RFQ_Vendor_details }}')" 
                                            >
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        <!-- Shipping Cost and Discount -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Shipping_Cost_Admin" class="form-label">Admin Shipping Cost</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input 
                                            type="text" 
                                            name="Shipping_Cost" 
                                            class="form-control" 
                                            placeholder="Enter Admin Shipping Cost" 
                                            value="{{ $rfqVendor->Shipping_Cost ?? '' }}" 
                                            oninput="formatCurrency(this, 'shippingCostDifference')" 
                                        >
                                    </div>
                                    <small>Vendor Negotiate: <span>{{ number_format($rfqVendor->Shipping_Cost ?? 0, 2) }}</span></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Discount_Admin" class="form-label">Admin Discount (%)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">%</span>
                                        <input 
                                            type="text" 
                                            name="Discount" 
                                            class="form-control" 
                                            placeholder="Enter Admin Discount" 
                                            value="{{ $rfqVendor->Discount ?? '' }}" 
                                            oninput="allowOnlyNumbers(this, 'discountDifference')" 
                                        >
                                    </div>
                                    <small> Vendor Negotiate: <span>{{ $rfqVendor->Discount_Percentage ?? 0 }}%</span></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit Proposal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function formatCurrency(input) {
            // Ambil nilai input
            let value = input.value.replace(/,/g, '').replace(/[^\d]/g, '');
    
            value = value.replace(/^0+(?=\d)/, ''); 
    
            // Format angka ke format ribuan
            input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
    
        // Untuk memastikan input hanya angka saat memulai
        document.querySelectorAll('input[name^="Harga_Tawar_Admin"]').forEach(input => {
            input.addEventListener('keypress', function (event) {
                const charCode = event.which ? event.which : event.keyCode;
                // Hanya izinkan angka
                if (charCode < 48 || charCode > 57) {
                    event.preventDefault();
                }
            });
        });
    </script>

    <script>
        document.getElementById('acceptBtn').addEventListener('click', function (e) {
            e.preventDefault(); // Mencegah form terkirim langsung

            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to accept this RFQ Vendor. This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Accept',
                cancelButtonText: 'No, Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form jika user klik "Yes"
                    document.getElementById('acceptForm').submit();
                }
            });
        });

        document.getElementById('rejectBtn').addEventListener('click', function (e) {
            e.preventDefault(); // Prevent the form from submitting immediately

            // Show SweetAlert confirmation for reject
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to reject this RFQ Vendor. This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Reject',
                cancelButtonText: 'No, Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // If confirmed, submit the form
                    document.getElementById('rejectForm').submit();
                }
            });
        });
    </script>

    <script>
        @if(session('hideVendorTable'))
            document.getElementById('vendor-table').style.display = 'none';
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
    
    {{-- Jika ada pesan sukses, tampilkan SweetAlert --}}
    @if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000 // Pop-up akan hilang setelah 2 detik
        });
    </script>
    @endif



    <script src="{{ asset('Asset/vendors/js/vendor.bundle.base.js') }}"></script>
    
    <script src="{{ asset('Asset/vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('Asset/vendors/datatables.net/jquery.dataTables.js') }}"></script>

    <script src="assets/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
    <script src="assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js"></script>
    <script src="assets/js/dataTables.select.min.js"></script>
 
    <script src="{{ asset('Asset/js/off-canvas.js') }}"></script>
    <script src="{{ asset('Asset/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('Asset/js/template.js') }}"></script>
    <script src="{{ asset('Asset/js/todolist.js') }}"></script>
    <script src="{{ asset('Asset/js/settings.js') }}"></script>

    <script src="{{ asset('Asset/js/jquery.cookie.js') }}"></script>
    <script src="{{ asset('Asset/js/dashboard.js') }}"></script>
   <script src="assets/js/Chart.roundedBarCharts.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-3N6Lp8djl0UBG4Zc1Z9B43kbgD1fF2Fjix2eNk77/jXtBN61HCRlE5UcPeeoAjwI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

  </body>
</html>