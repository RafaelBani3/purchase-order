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

            {{-- CONTENT PO --}}
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2 class="mb-4">Create Purchase Order (PO) Form for Purchase Request</h2>
                    
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Purchase Request</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">PO Process</li>
                        </ol>
                    </nav>
                    
                    <div class="card p-4">
                        <form action="{{ route("Admin.POSave") }}" method="POST">
                            @csrf
                            
                            <!-- PURCHASE ORDER DETAILS -->
                            <h5 class="fw-bold text-primary mb-3">Purchase Order Details</h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="card p-3">
                                        {{-- Kode PR --}}
                                        <label for="Kode_PR" class="fw-bold">Kode PR</label>
                                        <input type="text" class="form-control" id="Kode_PR" name="Kode_PR" value="{{ $kodePR ?? '' }}" readonly>

                                        {{-- Kode RFQ --}}
                                        <label for="Kode_RFQ" class="fw-bold mt-3">Kode RFQ</label>
                                        <input type="text" class="form-control" id="Kode_RFQ" name="Kode_RFQ" value="{{ $kodeRFQ }}" readonly>

                                        {{-- Purchase Order Date --}}
                                        <label for="Tanggal_PO_Dibuat" class="fw-bold mt-3">Purchase Order Date</label>
                                        <input type="text" class="form-control" id="Tanggal_PO_Dibuat" name="Tanggal_PO_Dibuat" value="{{ now()->format('Y-m-d') }}" readonly>

                                        {{-- Required Date --}}
                                        <label for="Tanggal_Diperlukan" class="fw-bold mt-3">Required Date</label>
                                        <input type="text" class="form-control" id="Tanggal_Diperlukan" name="Tanggal_Diperlukan" value="{{ $purchaseRequest->Tanggal_Diperlukan }}" readonly>

                                        {{-- PO Purpose --}}
                                        <label for="Tujuan_PO" class="fw-bold mt-3">PO Purpose</label>
                                        <input type="text" class="form-control" id="Tujuan_PO" name="Tujuan_PO" value="{{ $purchaseRequest->Tujuan_PR }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card p-3">
                                        {{-- Nama Perusahaan/ProjectName --}}
                                        <label for="Project_Name" class="fw-bold">Company Name</label>
                                        <input type="text" class="form-control" id="Project_Name" name="Project_Name" value="{{ $purchaseRequest->Project_Name }}" readonly>

                                        {{-- Alamat Perusahaan --}}
                                        <label for="Alamat_Perusahaan" class="fw-bold mt-3">Company Address</label>
                                        <textarea class="form-control" id="Alamat_Perusahaan" name="Alamat_Perusahaan" rows="3" readonly>{{ $purchaseRequest->Alamat_Perusahan }}</textarea>

                                        {{-- Kode Karyawan --}}
                                        <label for="Kode_Karyawan" class="fw-bold mt-3">ID Employee</label>
                                        <input type="text" class="form-control" id="Kode_Karyawan" name="Kode_Karyawan" value="{{ $purchaseRequest->Kode_Karyawan }}" readonly>

                                        {{-- Nama Karyawan --}}
                                        <label for="Nama_Karyawan" class="fw-bold mt-3">Employee Name</label>
                                        <input type="text" class="form-control" id="Nama_Karyawan" name="Nama_Karyawan" value="{{ $karyawan->Nama_Karyawan }}" readonly>

                                        {{-- Departemen --}}
                                        <label for="Departement" class="fw-bold mt-3">Department</label>
                                        <input type="text" class="form-control" id="Departement" name="Departement" value="{{ $karyawan->Departement }}" readonly>

                                    </div>
                                </div>
                            </div>

                            <!-- VENDOR DETAILS -->
                            <h5 class="fw-bold text-primary mb-3">Vendor Details</h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="card p-3">
                                        {{-- Kode Vendor --}}
                                        <label for="Kode_Vendor" class="fw-bold">Kode Vendor</label>
                                        <input type="text" class="form-control" id="Kode_Vendor" name="Kode_Vendor" value="{{ $kodeVendor }}" readonly>

                                        {{-- Nama Vendor --}}
                                        <label for="Nama_Vendor" class="fw-bold mt-3">Vendor Name</label>
                                        <input type="text" class="form-control" id="Nama_Vendor" name="Nama_Vendor" value="{{ $namaVendor }}" readonly>

                                        {{-- Alamat Vendor --}}
                                        <label for="Alamat_Vendor" class="fw-bold mt-3">Vendor Address</label>
                                        <textarea class="form-control" id="Alamat_Vendor" name="Alamat_Vendor" rows="3" readonly>{{ $vendor->Alamat_Vendor }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card p-3">
                                         {{-- Term of Payment --}}
                                         <label for="Term_Of_Payment" class="fw-bold mt-3">Term of Payment</label>
                                         <input type="text" class="form-control" id="Term_Of_Payment" name="Term_Of_Payment" value="{{ $rfq->Term_Of_Payment }}" readonly>

                                        {{-- Shipping Cost --}}
                                        <label for="Shipping_Cost" class="fw-bold mt-3">Shipping Cost</label>
                                        <input type="text" class="form-control" id="Shipping_Cost" name="Shipping_Cost" value="Rp {{ number_format($rfqVendor->Shipping_Cost ?? 0, 2) }}" readonly>
                                    
                                        <!-- Budget Amount -->
                                        <label for="Budget_Amount" class="fw-bold mt-3">Budget Amount</label>
                                        <input type="text" class="form-control" id="Budget_Amount" name="Budget_Amount" value="Rp {{ number_format($budgetAmount, 2) }}" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card p-3">
                                <h6 class="fw-bold">Items in RFQ</h6>
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-primary">
                                        <tr>
                                            <th class="text-center">Item Name</th>
                                            <th class="text-center">Brand</th>
                                            <th class="text-center">Specification</th>
                                            <th class="text-center">Warranty</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Total Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $subtotal = 0; 
                                        @endphp
                                        @foreach ($rfqVendor->rfqVendorDetails as $index => $detail)
                                            @php 
                                                $totalPrice = $detail->Jumlah_Barang * $detail->Harga_Barang; 
                                                $subtotal += $totalPrice; // Tetap gunakan += untuk menambahkan setiap item
                                            @endphp
                                            <tr>
                                                <td>{{ $detail->Nama_Barang }}</td>
                                                <td>{{ $detail->Brand }}</td>
                                                <td>{{ $detail->catatan_barang }}</td>
                                                <td class="text-center">{{ $detail->Garansi }}</td>
                                                <td class="text-center">{{ $detail->Jumlah_Barang }}</td>
                                                <td class="text-end">Rp {{ number_format($detail->Harga_Barang, 2) }}</td>
                                                <td class="text-end">Rp {{ number_format($totalPrice, 2) }}</td>
                                            </tr>
                                            <input type="hidden" name="items[{{ $index }}][Kode_Barang]" value="{{ $detail->Kode_Barang }}">
                                            <input type="hidden" name="items[{{ $index }}][Nama_Barang]" value="{{ $detail->Nama_Barang }}">
                                            <input type="hidden" name="items[{{ $index }}][Brand]" value="{{ $detail->Brand }}">
                                            <input type="hidden" name="items[{{ $index }}][Deskripsi_Barang]" value="{{ $detail->catatan_barang }}">
                                            <input type="hidden" name="items[{{ $index }}][Jumlah_Barang]" value="{{ $detail->Jumlah_Barang }}">
                                            <input type="hidden" name="items[{{ $index }}][Harga_Barang]" value="{{ $detail->Harga_Barang }}">
                                            <input type="hidden" name="items[{{ $index }}][Total_Harga]" value="{{ $totalPrice }}">
                                            <input type="hidden" name="items[{{ $index }}][Garansi]" value="{{ $detail->Garansi }}">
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
                                            <th colspan="6" class="text-end">Subtotal</th>
                                            <th class="text-end">Rp {{ number_format($subtotal, 2) }}</th>
                                        </tr>
                                        <tr class="table-secondary">
                                            <th colspan="6" class="text-end">Discount ({{ $discountPercentage }}%)</th>
                                            <th class="text-end">Rp {{ number_format($discountAmount, 2) }}</th>
                                        </tr>
                                        <tr class="table-secondary">
                                            <th colspan="6" class="text-end">Subtotal After Discount</th>
                                            <th class="text-end">Rp {{ number_format($subtotalAfterDiscount, 2) }}</th>
                                        </tr>
                                        <tr class="table-secondary">
                                            <th colspan="6" class="text-end">VAT (12%)</th>
                                            <th class="text-end">Rp {{ number_format($vatAmount, 2) }}</th>
                                        </tr>
                                        <tr class="table-secondary">
                                            <th colspan="6" class="text-end">Shipping Cost</th>
                                            <th class="text-end">Rp {{ number_format($shippingCost, 2) }}</th>
                                        </tr>
                                        <tr class="table-secondary fw-bold">
                                            <th colspan="6" class="text-end">Grand Total</th>
                                            <th class="text-end">Rp {{ number_format($grandTotal, 2) }}</th>
                                        </tr>


                                        {{-- Input Hidden untuk Grand Total, Discount, dan VAT --}}
                                        <input type="hidden" name="Discount_Percentage" value="{{ $discountPercentage }}">
                                        <input type="hidden" name="Discount" value="{{ $discountAmount }}">
                                        <input type="hidden" name="VAT" value="{{ $vatAmount }}">
                                        <input type="hidden" name="Shipping_Cost" value="{{ $shippingCost }}">
                                        <input type="hidden" name="Grand_Total" value="{{ $grandTotal }}">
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
                            
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary" id="create-po-btn">Create Purchase Order</button>
                            </div>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>

        

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const form = document.querySelector("form");
                const createPOBtn = document.getElementById("create-po-btn");
        
                if (!form || !createPOBtn) {
                    console.error("Form or button not found!");
                    return;
                }
        
                form.addEventListener("submit", function(event) {
                    event.preventDefault(); // Mencegah submit default
        
                    const formData = new FormData(form);
        
                    fetch(form.action, {
                        method: form.method,
                        body: formData,
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: "Success",
                                text: "Purchase Order berhasil dibuat!",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: data.message || "Terjadi kesalahan saat membuat Purchase Order.",
                                icon: "error"
                            });
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        Swal.fire({
                            title: "Error",
                            text: "Terjadi kesalahan dalam proses.",
                            icon: "error"
                        });
                    });
                });
            });
        </script>
        
        
        

        <script>
            // Fungsi untuk membersihkan format angka (hapus titik, koma, dan simbol lainnya) dari semua field terkait sebelum submit
            function cleanNumberFields() {
                const grandTotal = document.getElementById('grand_total');
                const shippingCost = document.getElementById('shipping_cost');
                const discountAmount = document.getElementById('discount_amount');
                const vat = document.getElementById('vat');
                const subtotal = document.getElementById('subtotal');
        
                // Pastikan semua field diubah menjadi format angka valid
                if (grandTotal) grandTotal.value = grandTotal.value.replace(/[^\d.-]/g, '');
                if (shippingCost) shippingCost.value = shippingCost.value.replace(/[^\d.-]/g, '');
                if (discountAmount) discountAmount.value = discountAmount.value.replace(/[^\d.-]/g, '');
                if (vat) vat.value = vat.value.replace(/[^\d.-]/g, '');
                if (subtotal) subtotal.value = subtotal.value.replace(/[^\d.-]/g, '');
            }
        
            // Fungsi untuk memformat angka ke format Indonesia (ribuan dengan titik)
            function formatCurrency(value) {
                let number = parseFloat(value) || 0;
                return number.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            }
        
            // Fungsi untuk menghitung SubTotal
            function calculateSubTotal() {
                let subtotal = 0;
        
                // Loop semua input dengan class 'total-price' dan jumlahkan nilainya
                document.querySelectorAll('.total-price').forEach(function (input) {
                    let value = input.value.replace(/\./g, ''); // Hilangkan titik dari format angka
                    subtotal += parseFloat(value) || 0;
                });
        
                // Update input SubTotal dengan format angka ribuan
                document.getElementById('subtotal').value = formatCurrency(subtotal);
        
                // Trigger perhitungan lainnya
                calculate();
            }
        
            // Fungsi untuk menghitung Total Harga per item (Jumlah_Barang * Harga_Barang)
            function calculateItemTotal(index, detailIndex) {
                const quantity = document.querySelector(`input[name="items[${index}][details][${detailIndex}][Jumlah_Barang]"]`).value.replace(/\./g, '');
                const price = document.querySelector(`input[name="items[${index}][details][${detailIndex}][Harga_Barang]"]`).value.replace(/\./g, '');
        
                const total = parseFloat(quantity) * parseFloat(price) || 0;
        
                // Update Total_Harga field per item
                document.querySelector(`input[name="items[${index}][details][${detailIndex}][Total_Harga]"]`).value = formatCurrency(total);
                calculateSubTotal(); // Update SubTotal
            }
        
            // Fungsi utama untuk menghitung Grand Total
            function calculate() {
                let subtotal = parseFloat(document.getElementById('subtotal').value.replace(/\./g, '')) || 0;
                let discountPercent = parseFloat(document.getElementById('discount_percent').value) || 0;
                let shippingCost = parseFloat(document.getElementById('shipping_cost').value.replace(/\./g, '')) || 0;
        
                // Hitung diskon
                let discountAmount = (discountPercent / 100) * subtotal;
                let subtotalAfterDiscount = subtotal - discountAmount;
        
                // Hitung VAT (12%)
                let vat = (12 / 100) * subtotalAfterDiscount;
        
                // Hitung Grand Total
                let grandTotal = subtotalAfterDiscount + vat + shippingCost;
        
                // Update input hasil perhitungan dengan format angka ribuan
                document.getElementById('discount_amount').value = formatCurrency(discountAmount);
                document.getElementById('vat').value = formatCurrency(vat);
                document.getElementById('grand_total').value = formatCurrency(grandTotal);
            }
        
            // Event listeners untuk menghitung Total Harga per item ketika ada perubahan di Jumlah_Barang atau Harga_Barang
            document.querySelectorAll('input[name$="[Jumlah_Barang]"], input[name$="[Harga_Barang]"]').forEach(input => {
                input.addEventListener('input', function () {
                    const name = this.name.split('[');
                    const index = name[1].replace(']', '');
                    const detailIndex = name[2].replace(']', '');
                    calculateItemTotal(index, detailIndex); // Recalculate total per item
                });
            });
        
            // Fungsi untuk mencegah perubahan pada input readonly
            document.querySelectorAll('input[readonly]').forEach(input => {
                input.addEventListener('focus', function (e) {
                    e.preventDefault(); // Cegah input dari menerima fokus
                    this.blur(); // Hapus fokus langsung
                });
            });
        
            // Fungsi untuk memformat angka saat blur
            document.querySelectorAll('input').forEach(input => {
                input.addEventListener('blur', function () {
                    if (this.hasAttribute('readonly') || this.id === 'discount_percent') return; // Abaikan untuk input readonly dan persen
                    this.value = formatCurrency(this.value.replace(/\./g, ''));
                });
            });
        
            // Panggil calculateSubTotal saat halaman selesai dimuat
            window.onload = calculateSubTotal;
        </script>

        {{-- Jika ada pesan sukses, tampilkan SweetAlert --}}
        @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000 
            });
        </script>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            


    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('Asset/vendors/js/vendor.bundle.base.js') }}"></>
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

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-3N6Lp8djl0UBG4Zc1Z9B43kbgD1fF2Fjix2eNk77/jXtBN61HCRlE5UcPeeoAjwI" crossorigin="anonymous"></script>

  </body>
</html>