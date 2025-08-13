<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PCI - PORTAL VENDOR</title>
    <link rel="shortcut icon" type="image/png" href="/AssetVendor/images/logos/favicon.png" />
    <link rel="stylesheet" href="/AssetVendor/css/styles.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
        <style>

    /* Breadcrumbs */
    .breadcrumb {
        background-color: #106faf;  /* Subtle light background */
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
        font-weight: bold;
        font-size: 0.9rem;
        padding: 12px;
    }

    /* Row hover effect for a clear highlight */
    .table tbody tr:hover {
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
    
    .icon-bg {
        background-color: #2c3e50; /* Warna biru agak gelap */
        color: #fff; /* Warna teks putih agar kontras */
    }

    .hidden-column {
    display: none;
}
    </style>
</head>

<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
        <div>
            <!-- Brand Logo -->
            <div class="brand-logo d-flex align-items-center justify-content-between">
                {{-- logo --}}
                <a href="./index.html" class="text-nowrap logo-img">
                    <img src="/AssetVendor/images/logos/logo.svg" alt="Logo" />
                </a>
                <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                    <i class="ti ti-x fs-8"></i>
                </div>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                <ul id="sidebarnav">
                    <!-- Home Section -->
                    <li class="nav-small-cap">
                        <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                        <span class="hide-menu">Home</span>
                    </li>
                    <!-- UI Components Section -->
                
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('Vendor.Orders') }}" aria-expanded="false">
                            <iconify-icon icon="solar:layers-minimalistic-bold-duotone"></iconify-icon>
                            <span class="hide-menu">Orders</span>
                        </a>
                    </li>
                    
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('Vendor.Complaint') }}" aria-expanded="false">
                            <iconify-icon icon="solar:layers-minimalistic-bold-duotone"></iconify-icon>
                            <span class="hide-menu">Complaint</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        </aside>
        <!-- Sidebar End -->

        <!-- Main Wrapper -->
        <div class="body-wrapper">
            <!-- Header Start -->
            <header class="app-header" style="background-color: rgb(244, 245, 245);">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                        <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                            <i class="ti ti-menu-2"></i>
                        </a>
                        </li>
                    </ul>

                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                           
                            <!-- User Dropdown -->
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="/AssetVendor/images/profile/user-1.jpg" alt="User" width="35" height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">My Profile</p>
                                        </a>

                                        {{-- Lougout --}}
                                        <a  onclick="event.preventDefault(); document.getElementById('logout-form').submit();"  class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                                    
                                    
                                        <form id="logout-form" action="{{ route('LogoutVendor') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
        <!-- Header End -->

            <!-- Body Content -->
            <div class="body-wrapper-inner">
                <div class="container-fluid">

                    <h2>Detail Request For Quotation</h2>
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Vendor</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Detail Request For Quotation</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            {{-- Button Back --}}
                            <a href="{{ route('Vendor.Orders') }}" class="btn btn-secondary mb-3">Back</a>

                            <!-- Buttons -->
                                {{-- <div style="float: right">
                                    <button id="btnTerima" class="btn btn-success">Terima</button>
                                    <button id="btnTolak" class="btn btn-danger">Tolak</button>
                                </div> --}}
                            
                            <div class="card">
                                <div class="card-header" style="background-color: #2c3e50">
                                    <h4 class="mt-3 text-white">RFQ Details: {{ $rfq->Kode_RFQ }}</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="Kode_RFQ" class="form-label">Kode RFQ</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">📋</span>
                                                <input type="text" id="Kode_RFQ" name="Kode_RFQ" class="form-control form-control-sm" 
                                                       placeholder="Kode RFQ" value="{{ $rfq->Kode_RFQ }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="Kode_PR" class="form-label">Kode PR</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">📋</span>
                                                <input type="text" id="Kode_PR" name="Kode_PR" class="form-control form-control-sm" 
                                                       placeholder="Kode PR" value="{{ $rfq->Kode_PR }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="Vendor" class="form-label">Vendor</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">🏢</span>
                                                <input type="text" id="Vendor" name="Vendor" class="form-control form-control-sm" 
                                                       placeholder="Vendor" value="{{$vendorId ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="Term_Of_Payment" class="form-label">Term of Payment</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">💳</span>
                                                <input type="text" id="Term_Of_Payment" name="Term_Of_Payment" class="form-control form-control-sm" 
                                                       placeholder="Term of Payment" value="{{ $rfq->Term_Of_Payment ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="Shipping_Date" class="form-label">Shipping Date</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">📅</span>
                                                <input type="text" id="Shipping_Date" name="Shipping_Date" class="form-control form-control-sm" 
                                                       placeholder="Shipping Date" value="{{ $rfq->Shipping_Date ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                        {{-- <div class="col-md-6">
                                            <label for="Shipping_Cost" class="form-label">Shipping Cost</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">💰</span>
                                                <input type="text" id="Shipping_Cost" name="Shipping_Cost" class="form-control form-control-sm" 
                                                       placeholder="Shipping Cost" value="Rp {{ number_format($rfq->Shipping_Cost, 0, ',', '.') }}" readonly>
                                            </div>
                                        </div> --}}

                                        <div class="col-md-6">
                                            <label for="VAT" class="form-label">VAT</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">📊</span>
                                                <input type="text" id="VAT" name="VAT" class="form-control form-control-sm" 
                                                       placeholder="VAT" value="12%" readonly>
                                            </div>
                                        </div>
                                    </div>
                                                                        
                                    {{-- <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="VAT" class="form-label">VAT</label>
                                            <div class="input-group">
                                                <span class="input-group-text icon-bg">📊</span>
                                                <input type="text" id="VAT" name="VAT" class="form-control form-control-sm" 
                                                       placeholder="VAT" value="12%" readonly>
                                            </div>
                                        </div>
                                    </div> --}}
                                    
                                    @if ($rfqVendors->isEmpty()) 
                                        <!-- Jika belum ada Kode RFQ Vendor -->
                                        <h5 class="mb-3">Detail Barang</h5>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover table-bordered align-middle">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th class="text-center align-middle" style="width: 5%;">No</th>
                                                        <th class="text-center align-middle" style="width: 20%;">Item Name</th>
                                                        <th class="text-center align-middle" style="width: 20%;">Description</th>
                                                        <th class="text-center align-middle" style="width: 10%;">Quantity</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($rfq->details as $index => $detail)
                                                        <tr>
                                                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                                                            <input type="hidden" name="Kode_Barang" value="{{ $detail->Kode_Barang }}">
                                                            <td class="text-center align-middle">{{ $detail->Nama_Barang }}</td>
                                                            <td class="align-middle text-center">{{ $detail->Deskripsi_Barang }}</td>
                                                            <td class="text-center align-middle">{{ $detail->Jumlah_Barang }} {{ $detail->Satuan }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center align-middle">Tidak ada data detail barang.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Button Make an Offer jika belum ada RFQ Vendor -->
                                        @if($rfq->Status_RFQ === 'Pending')
                                            <div class="mt-4">
                                                <div style="float: right">
                                                    <button id="btnTerima" class="btn text-white" style="background-color: #2c3e50" data-bs-toggle="modal" data-bs-target="#penawaranModal">
                                                        Make an Offer
                                                    </button>
                                                </div>
                                            </div>
                                        @endif

                                    @else 
                                        <!-- Jika sudah ada Kode RFQ Vendor -->
                                        <div class="table-responsive">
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
                                                    @foreach ($rfqVendors as $rfqVendor)
                                                        @foreach ($rfqVendor->rfqVendorDetails as $detail)
                                                            @php
                                                                $totalPrice = $detail->Jumlah_Barang * $detail->Harga_Barang;
                                                                $subtotal += $totalPrice;
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $detail->Nama_Barang }}</td>
                                                                <td>{{ $detail->Brand }}</td>
                                                                <td>{{ $detail->catatan_barang }}</td>
                                                                <td class="text-center">{{ $detail->Jumlah_Barang }} {{ $detail->Satuan }}</td>
                                                                <td class="text-end">Rp {{ number_format($detail->Harga_Barang, 2) }}</td>
                                                                <td class="text-end">Rp {{ number_format($totalPrice, 2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    @php
                                                        $discountPercentage = $rfqVendor->Discount_Percentage ?? 0;
                                                        $shippingCost = $rfqVendor->Shipping_Cost ?? 0;
                                                        $discountAmount = $subtotal * ($discountPercentage / 100);
                                                        $subtotalAfterDiscount = $subtotal - $discountAmount;
                                                        $vatAmount = $subtotalAfterDiscount * 0.12; 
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
                                        </div>

                                        <!-- Button Make a Negotiation jika sudah ada RFQ Vendor -->
                                        @php
                                            $rfqVendorData = $rfqVendors->isNotEmpty() ? $rfqVendors->first() : null;
                                            // Cek apakah ada negosiasi dari Admin dengan status 'Negotiation Ongoing'
                                            $hasAdminNegotiation = $rfqNegotiations->where('Role', 'Admin')->where('Status', 'Negotiation Ongoing')->isNotEmpty();
                                            
                                            // Cek apakah ada negosiasi dengan status 'Finalized' atau 'Canceled' dari Vendor
                                            $hasVendorNegotiationFinalizedOrCanceled = $rfqNegotiations->where('Role', 'Admin')
                                                ->whereIn('Status', ['Finalized', 'Canceled'])->isNotEmpty();

                                            $rfqNegotiationStatus = $rfqNegotiations->first() ? $rfqNegotiations->first()->Status : null;
                                        @endphp
                                        @if($rfq->Status_RFQ === 'Pending' && $rfqVendorData && $hasAdminNegotiation && !in_array($rfqNegotiationStatus, ['Finalized', 'Canceled']) && !$hasVendorNegotiationFinalizedOrCanceled)
                                            <div class="mt-4">
                                                <div style="float: right">
                                                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#negotiationModal{{ $rfqVendorData->Kode_RFQ_Vendor }}">
                                                        Make a Negotiation
                                                    </button>
                                                </div>
                                            </div>
                                        @endif

                                    @endif


                                    

                                
                                </div>
                            </div>
                            
                            <!-- CARD FOR RFQ NEGOTIATIONS -->
                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-black text-white fw-bold">
                                    <h5 class="mt-3">RFQ NEGOTIATIONS</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th class="text-center">ID RFQ Negotiation</th>
                                                    {{-- <th class="text-center">Vendor Name</th> --}}
                                                    <th class="text-center">Vendor Price Offer</th>
                                                    <th class="text-center">Admin Price Offer</th>
                                                    <th class="text-center">Shipping Cost</th>
                                                    <th class="text-center">Discount (%)</th>
                                                    <th class="text-center">Created By</th>
                                                    <th class="text-center">Status</th>
                                                    {{-- <th class="text-center">Action</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($groupedNegotiations as $kodeRFQ => $negotiations)
                                                    <tr class="table-info">
                                                        <td colspan="10" class="text-center">
                                                            <strong>{{ $kodeRFQ }}</strong>
                                                        </td>
                                                    </tr>

                                                    @foreach($negotiations as $index => $negotiation)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $negotiation->Kode_RFQ_Vendor }}">

                                                            <td class="text-center text-primary">{{ $negotiation->Kode_RFQ_Negotiation }}</td>
                                                            {{-- <td class="text-center">{{ $negotiation->vendor->Nama_Vendor ?? 'No Vendor' }}</td> --}}
                                                            <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Vendor, 2) }}</td>
                                                            <td class="text-end">Rp {{ number_format($negotiation->Harga_Tawar_Admin, 2) }}</td>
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

                                                            {{-- <td class="text-center">
                                                                @if($negotiation->Role == 'Admin' && $negotiation->Status !== 'Finalized' && $negotiation->Status !== 'Canceled')
                                                                    <button 
                                                                        class="btn btn-sm btn-primary text-white"
                                                                        data-bs-toggle="modal" 
                                                                        data-bs-target="#negotiationModal{{ $negotiation->Kode_RFQ_Negotiation }}">
                                                                        Make an Offer
                                                                    </button>
                                                                @endif
                                                            </td> --}}
                                                        </tr>

                                                    @endforeach
                                                @endforeach    
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- Custom Pagination --}}
                                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                    <div>
                                        Showing <span id="showingFrom">{{ $rfqNegotiations->firstItem() }}</span> to 
                                        <span id="showingTo">{{ $rfqNegotiations->lastItem() }}</span> of 
                                        <span id="totalEntries">{{ $rfqNegotiations->total() }}</span> entries
                                    </div>
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination pagination-sm mb-0">
                                            <!-- Previous Button -->
                                            <li class="page-item @if($rfqNegotiations->onFirstPage()) disabled @endif">
                                                <a class="page-link" href="{{ $rfqNegotiations->previousPageUrl() }}" aria-label="Previous">
                                                    <i class="fa fa-angle-left"></i>
                                                </a>
                                            </li>
                                            <!-- Page Numbers -->
                                            @foreach ($rfqNegotiations->getUrlRange(1, $rfqNegotiations->lastPage()) as $page => $url)
                                                <li class="page-item @if ($page == $rfqNegotiations->currentPage()) active @endif">
                                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                </li>
                                            @endforeach
                                            <!-- Next Button -->
                                            <li class="page-item @if(!$rfqNegotiations->hasMorePages()) disabled @endif">
                                                <a class="page-link" href="{{ $rfqNegotiations->nextPageUrl() }}" aria-label="Next">
                                                    <i class="fa fa-angle-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                            {{-- End Table --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL MAKE AN NEGOTIATIONS --}}
    @php
        $rfqVendorData = $rfqVendors->isNotEmpty() ? $rfqVendors->first() : null;
    @endphp
    @if($rfqVendorData)
    <div class="modal fade" id="negotiationModal{{ $rfqVendorData->Kode_RFQ_Vendor }}" tabindex="-1" aria-labelledby="negotiationModalLabel{{ $rfqVendorData->Kode_RFQ_Vendor }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="negotiationModalLabel{{ $rfqVendorData->Kode_RFQ_Vendor }}">Negotiate Offer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('Vendor.KirimNegosiasi') }}">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="Kode_RFQ_Vendor" value="{{ $rfqVendorData->Kode_RFQ_Vendor }}">
                    <input type="hidden" name="Kode_Vendor" value="{{ $rfqVendorData->vendor->Kode_Vendor ?? '' }}">
                    <input type="hidden" name="Kode_RFQ" value="{{ $rfqVendorData->Kode_RFQ ?? '' }}">
                    <input type="hidden" name="Kode_PR" value="{{ $rfqVendorData->Kode_PR }}">

                    <!-- Checkbox untuk menyetujui keseluruhan negosiasi -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="setujuNegosiasi" name="Setuju_Negosiasi" value="1" onchange="toggleInputFields()">
                        <label class="form-check-label fw-bold" for="setujuNegosiasi">
                            Agree with Admin's Offer
                        </label>
                    </div>

                    <!-- Table of Items -->
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Description</th>
                                <th>Admin Negotiation Price</th>
                                <th>Proposed Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rfqVendorData->rfqVendorDetails as $detail)
                            <tr>
                                <input type="hidden" name="Kode_RFQ_Vendor_details[{{ $detail->Kode_RFQ_Vendor_details }}]" value="{{ $detail->Kode_RFQ_Vendor_details }}">
                                <td>{{ $detail->Nama_Barang }}</td>
                                <td>{{ $detail->catatan_barang }}</td>
                                <td>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input 
                                            type="text" 
                                            name="Harga_Tawar_Admin[{{ $detail->Kode_RFQ_Vendor_details }}]" 
                                            class="form-control harga-admin" 
                                            readonly 
                                            value="{{ number_format($detail->Harga_Barang)}}" 
                                        >
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input 
                                            type="text" 
                                            name="Harga_Tawar_Vendor[{{ $detail->Kode_RFQ_Vendor_details }}]" 
                                            class="form-control proposed-price" 
                                            placeholder="Propose Price" 
                                            oninput="formatCurrency(this)" 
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
                                <label for="Shipping_Cost_Vendor" class="form-label">Vendor Shipping Cost</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input 
                                        type="text" 
                                        name="Shipping_Cost" 
                                        class="form-control shipping-cost" 
                                        placeholder="Enter Vendor Shipping Cost" 
                                        value="{{ $rfqVendorData->Shipping_Cost ?? '' }}" 
                                        oninput="formatCurrency(this)" 
                                    >
                                </div>
                                <small>Admin Negotiate: <span>{{ number_format($rfqVendorData->Shipping_Cost ?? 0, 2) }}</span></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="Discount_Vendor" class="form-label">Vendor Discount (%)</label>
                                <div class="input-group">
                                    <span class="input-group-text">%</span>
                                    <input 
                                        type="text" 
                                        name="Discount" 
                                        class="form-control discount" 
                                        placeholder="Enter Vendor Discount" 
                                        value="{{ $rfqVendorData->Discount_Percentage ?? 0 }}" 
                                        inputmode="numeric" 
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1')"
                                    >
                                </div>
                                <small>Admin Negotiate: <span>{{ $rfqVendorData->Discount_Percentage ?? 0 }}%</span></small>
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
    @endif

    <script>
        function toggleInputFields() {
            let isChecked = document.getElementById('setujuNegosiasi').checked;
            
            document.querySelectorAll('.proposed-price').forEach(input => {
                let adminPrice = input.closest('tr').querySelector('.harga-admin').value;
                if (isChecked) {
                    input.value = adminPrice; // Set ke harga admin
                    input.setAttribute('readonly', true);
                } else {
                    input.value = ""; // Reset input
                    input.removeAttribute('readonly');
                }
            });

            // Shipping Cost dan Discount jadi readonly jika dicentang
            let shippingInput = document.querySelector('.shipping-cost');
            let discountInput = document.querySelector('.discount');

            if (isChecked) {
                shippingInput.setAttribute('readonly', true);
                discountInput.setAttribute('readonly', true);
            } else {
                shippingInput.removeAttribute('readonly');
                discountInput.removeAttribute('readonly');
            }
        }
        
        function formatCurrency(input) {
            let value = input.value.replace(/[^\d]/g, ''); // Hapus karakter selain angka
            if (value.length > 3) {
                value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            input.value = value;
        }
    </script>

    <script>
        // Fungsi untuk memformat input menjadi format ribuan
        function formatCurrency(input) {
            let value = input.value.replace(/,/g, '').replace(/[^\d]/g, '');
            input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // Fungsi untuk hanya mengizinkan angka pada input
        function allowOnlyNumbers(input) {
            input.value = input.value.replace(/[^\d]/g, '');
        }
    </script>

    {{-- MODAL UNTUK PENAWARAN PERTAMA KALI --}}
    <div class="modal fade" id="penawaranModal" tabindex="-1" aria-labelledby="penawaranModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="penawaranModalLabel">Make an Offer</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formPenawaran" action="{{ route('vendor.submitOffer') }}" method="POST">
                        @csrf
                        
                        <!-- Hidden Fields -->
                        <input type="hidden" name="Kode_PR" id="Kode_PR" value="{{ $rfq->Kode_PR }}">
                        <input type="hidden" name="Kode_RFQ" id="Kode_RFQ" value="{{ $rfq->Kode_RFQ }}">
                        <input type="hidden" name="Kode_Vendor" id="Kode_Vendor" value="{{ $vendorId }}">
                        
                        <!-- Item Details Table -->
                        <div class="mb-4">
                            <h5 class="mb-3">Item Details</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered text-center" id="penawaranTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Brand</th>
                                            <th>Specification</th>
                                            <th>Quantity</th>
                                            <th>Item Price</th>
                                            <th>Total Price</th>
                                            <th>Warranty</th>
                                        </tr>
                                    </thead>
                                    <tbody id="penawaranItems">
                                        @foreach ($rfq->details as $item)
                                            <tr>
                                                <td>
                                                    {{ $item->Nama_Barang }}
                                                    <input type="hidden" name="Nama_Barang[]" value="{{ $item->Nama_Barang }}">
                                                    <input type="hidden" name="Kode_Barang[]" value="{{ $item->Kode_Barang }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="Brand[]" class="form-control form-control-sm" placeholder="Brand" required>
                                                </td>
                                                <td>
                                                    <textarea name="catatan_barang[]" class="form-control form-control-sm" rows="2" placeholder="Specification" required></textarea>
                                                </td>
                                                <td>
                                                    <input type="number" name="Jumlah_Barang[]" class="form-control form-control-sm jumlah-barang" value="{{ $item->Jumlah_Barang }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="Harga_Barang[]" class="form-control form-control-sm currency harga-barang" placeholder="Item Price" required>
                                                </td>
                                                <td>
                                                    <input type="text" name="Total_Harga[]" class="form-control form-control-sm currency total-harga" placeholder="Total Price" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="Warranty[]" class="form-control form-control-sm" placeholder="Warranty" required>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Additional Information -->
                        <div class="row">
                            <div class="col-md-4">
                                <label for="VAT" class="form-label">VAT (%)</label>
                                <input type="text" name="VAT" id="VAT" class="form-control" value="12" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="Shipping_Cost" class="form-label">Shipping Cost</label>
                                <input type="text" name="Shipping_Cost" id="Shipping_Cost" class="form-control currency" placeholder="Shipping Cost">
                            </div>
                            <div class="col-md-4">
                                <label for="Discount_Percentage" class="form-label">Discount (%)</label>
                                <input type="text" name="Discount_Percentage" id="Discount_Percentage" class="form-control discount-percentage" placeholder="Discount (%)" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                            </div>
                            
                        </div>
                        
                        <div class="mb-4 mt-3">
                            <label for="Keterangan" class="form-label">Additional Notes</label>
                            <textarea name="Keterangan" id="Keterangan" class="form-control" rows="3" placeholder="Additional Notes"></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg">Submit Offer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.currency').forEach(input => {
            input.addEventListener('input', function() {
                let value = this.value.replace(/[^0-9]/g, '');
                this.value = value ? parseInt(value).toLocaleString() : '';
                calculateTotal();
            });
        });
    
        function calculateTotal() {
            document.querySelectorAll('#penawaranTable tbody tr').forEach(row => {
                const priceInput = row.querySelector('.harga-barang');
                const quantityInput = row.querySelector('.jumlah-barang');
                const totalInput = row.querySelector('.total-harga');
    
                const price = parseFloat(priceInput.value.replace(/[^0-9.-]+/g, "")) || 0;
                const quantity = parseInt(quantityInput.value) || 0;
                
                totalInput.value = (price * quantity).toLocaleString();
            });
        }
    
        document.querySelectorAll('.jumlah-barang, .harga-barang, .discount-percentage').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value < 0) {
                    this.value = 0;
                }
            });
        });
    </script>
    
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>

    <!-- Scripts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="/AssetVendor/libs/jquery/dist/jquery.min.js"></script>
    <script src="/AssetVendor/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/AssetVendor/js/sidebarmenu.js"></script>
    <script src="/AssetVendor/js/app.min.js"></script>
    <script src="/AssetVendor/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="/AssetVendor/libs/simplebar/dist/simplebar.js"></script>
    <script src="/AssetVendor/js/dashboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>
