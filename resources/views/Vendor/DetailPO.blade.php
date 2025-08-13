<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PCI - PORTAL VENDOR</title>
    <link rel="shortcut icon" type="image/png" href="/AssetVendor/images/logos/favicon.png" />
    <link rel="stylesheet" href="/AssetVendor/css/styles.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
       {{-- CSS POP UP --}}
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
                            <!-- Notifications -->
                            <li class="nav-item">
                                <a class="nav-link" href="javascript:void(0)">
                                <iconify-icon icon="solar:bell-linear" class="fs-6"></iconify-icon>
                                <div class="notification bg-primary rounded-circle"></div>
                                </a>
                            </li>
                        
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

                    <h2>Detail Purchase Orders </h2>
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Vendor</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Detail Purchase Orders</li>
                            </ol>
                        </nav>
                    </div>

                    <a href="{{ route('Vendor.Orders') }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>

                    <a href="{{ route('Vendor.CetakInvoice', $purchaseOrder->Kode_PO) }}" class="btn btn-danger mb-4" style="float: right">
                        📅 Cetak Invoice
                    </a>

                    <!-- Tombol Kirim -->
                    <a href="javascript:void(0);" id="btnKirim" class="btn btn-primary mb-4" 
                        data-kode-po="{{ $purchaseOrder->Kode_PO }}" 
                        style="float: right; margin-right:10px;">
                            🚚 Kirim
                    </a>

                    {{-- @if($purchaseOrder->Status_PO == 'Dalam Pengiriman')
                        <a href="{{ route('Vendor.GenerateSuratJalan', $purchaseOrder->Kode_PO) }}" id="btnCetakSuratJalan" class="btn btn-success mb-4" style="float: right; margin-right:10px;">
                            📦 Cetak Surat Jalan
                        </a>
                    @endif --}}
                    
                    <!-- Card Container untuk Detail PO -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header text-white fw-bold" style="background-color: #106faf">
                            <h5 class="mt-2 mb-2 text-white">Detail Purchase Order</h5>
                        </div>
                    
                        <div class="card-body">
                            <div class="row">
                                <!-- PO Code -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>PO Code:</strong></h6>
                                    <p class="text-black">{{ $purchaseOrder->Kode_PO }}</p>
                                </div>
                        
                                <!-- Date Created -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>Date Created:</strong></h6>
                                    <p class="text-black">{{ \Carbon\Carbon::parse($purchaseOrder->Tanggal_PO_Dibuat)->format('d-m-Y') }}</p>
                                </div>
                        
                                <!-- Date Expected -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>Expected Date:</strong></h6>
                                    <p class="text-black">{{ \Carbon\Carbon::parse($purchaseOrder->Tanggal_Diperlukan)->format('d-m-Y') }}</p>
                                </div>
                        
                                <!-- Grand Total -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>Grand Total:</strong></h6>
                                    <p class="text-black">Rp {{ number_format($purchaseOrder->Grand_Total, 0, ',', '.') }}</p>
                                </div>
                        
                                <!-- Status -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>Status:</strong></h6>
                                    <p class="text-black">
                                        @if ($purchaseOrder->Status_PO == 'DiSetujui')
                                            <span class="badge rounded-pill bg-success text-white fw-bold px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i> Approved
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-warning text-white fw-bold px-3 py-2">
                                                <i class="fas fa-clock me-1"></i> {{ $purchaseOrder->Status_PO }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                        
                                <!-- Project Name -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>Project Name</strong></h6>
                                    <p class="text-black">{{ $purchaseOrder->Project_Name }}</p>
                                </div>
                        
                                <!-- Alamat Perusahaan -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>Alamat Perusahaan</strong></h6>
                                    <p class="text-black">{{ $purchaseOrder->Alamat_Perusahaan }}</p>
                                </div>
                        
                                <!-- Term Of Payment -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="mb-0 text-primary"><strong>Term Of Payment</strong></h6>
                                    <p class="text-black">{{ $purchaseOrder->Term_Of_Payment }}</p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Card untuk Item Details -->
                    <div class="card shadow-sm">
                        <div class="card-header text-white fw-bold"  style="background-color: #106faf">
                            <h5 class="mt-3 text-white">Item Details</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Item Name</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchaseOrder->details as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $detail->Nama_Barang }}</td>
                                        <td class="text-center">{{ $detail->Jumlah_Barang }}</td>
                                        <td class="text-center">{{ $detail->masterBarang->Satuan }}</td>
                                        <td class="text-center">Rp {{ number_format($detail->Total_Harga, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td class="text-end fw-bold" colspan="4">Sub Total</td>
                                        <td class="text-center fw-bold">Rp {{ number_format($purchaseOrder->details->sum('Total_Harga'), 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-end  fw-bold" colspan="4">Discount</td>
                                        <td class="text-center  fw-bold" >Rp {{ number_format($detail->purchaseOrder->Discount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-end  fw-bold" colspan="4">VAT</td>
                                        <td class="text-center  fw-bold" >Rp {{ number_format($detail->purchaseOrder->VAT, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-end  fw-bold" colspan="4">Shipping Cost</td>
                                        <td class="text-center  fw-bold" >Rp {{ number_format($detail->purchaseOrder->Shipping_Cost, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-end  fw-bold" colspan="4">Grand Total</td>
                                        <td class="text-center  fw-bold" >Rp {{ number_format($detail->purchaseOrder->Grand_Total, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("btnKirim").addEventListener("click", function() {
                let kodePO = this.getAttribute("data-kode-po"); // Ambil Kode_PO dari atribut data

                Swal.fire({
                    title: "Konfirmasi Pengiriman",
                    text: "Apakah Anda yakin ingin mengonfirmasi pengiriman pesanan ini?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Konfirmasi Pengiriman",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect ke route untuk mengubah status PO
                        fetch(`/Vendor/SuratJalan/${kodePO}`, {
                            method: "GET"
                        })
                        .then(response => {
                            if (response.ok) {
                                return response.json(); // Ambil response JSON dari backend
                            }
                            throw new Error("Gagal mengubah status pesanan.");
                        })
                        .then(data => {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Pesanan berhasil dikonfirmasi dan dalam pengiriman.",
                                icon: "success",
                                confirmButtonColor: "#3085d6",
                                confirmButtonText: "OK"
                            }).then(() => {
                                window.location.href = "/Vendor/Orders"; // Redirect ke halaman order
                            });
                        })
                        .catch(error => {
                            Swal.fire({
                                title: "Error!",
                                text: error.message,
                                icon: "error",
                                confirmButtonColor: "#d33",
                                confirmButtonText: "OK"
                            });
                        });
                    }
                });
            });
        });

    
        function showPrintPopup() {
            // Menampilkan pop-up cetak invoice dengan SweetAlert2
            Swal.fire({
                title: 'Apakah Anda ingin mencetak Invoice untuk Surat Jalan ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Cetak Invoice',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika pengguna menekan "Cetak Invoice", redirect ke halaman invoice
                    window.location.href = '{{ route('Vendor.GenerateSuratJalan', $purchaseOrder->Kode_PO) }}';
                }
            });
        }
    </script>

    <!-- Scripts -->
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
