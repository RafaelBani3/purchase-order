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

             <!-- MAIN CONTENT -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2>Create RFQ Form for Purchase Request</h2>
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Purchase Request</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">RFQ Process</li>
                        </ol>
                    </nav>

                    <!-- BACK BUTTON -->
                    <a href="{{ route('Admin.DetailPR', ['id' => $pr->Kode_PR]) }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    
                    <!-- RFQ Form -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold">
                            <h5 class="mt-3">RFQ Details</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('Admin.SaveRFQ') }}" method="POST">
                            @csrf
                                <!-- Vendor Information -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="kode_pr" class="form-label"><strong>Kode PR:</strong></label>
                                        <div class="input-group">
                                            <span class="input-group-text">📜</span>
                                            <input type="text" class="form-control form-control-sm" id="kode_pr" value="{{ $pr->Kode_PR }}" readonly>
                                            <input type="hidden" name="Kode_PR" value="{{ $pr->Kode_PR }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="term_of_payment" class="form-label"><strong>Term of Payment:</strong></label>
                                        <div class="input-group">
                                            <span class="input-group-text">💳</span>
                                            <input type="text" class="form-control form-control-sm" id="term_of_payment" value="30 working days after receipt" name="Term_Of_Payment" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Shipping Date and Status -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="shipping_date" class="form-label"><strong>Shipping Date:</strong></label>
                                        <div class="input-group">
                                            <span class="input-group-text">🚚</span>
                                            <input type="date" class="form-control form-control-sm" id="shipping_date" value="{{ $tanggalDiperlukan }}" name="Shipping_Date" readonly>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Barang Information (Tabel) -->
                                <h6><strong>Items for Quotation</strong></h6>
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center">📦 Item Name</th>
                                            <th class="text-center">📝 Description</th>
                                            <th class="text-center">📊 Quantity</th>
                                            <th class="text-center">📊 Unit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($prDetails as $item)
                                            <tr>
                                                <!-- Nama Barang -->
                                                <td>
                                                    <div class="input-group" style="height: 70px;">
                                                        <input type="text" class="form-control form-control-sm" name="Nama_Barang[]" value="{{ $item->Nama_Barang }}" required>
                                                        <input type="hidden" name="Kode_Barang[]" value="{{ $item->Kode_Barang }}" required>
                                                        <input type="hidden" name="Kategori_Barang[]" value="{{ $item->masterBarang->Kode_Kategori }}">
                                                    </div>
                                                </td>

                                                <!-- Deskripsi Barang -->
                                                <td>
                                                    <div class="input-group" style="height: 70px;">
                                                        <textarea class="form-control form-control-sm" name="Deskripsi_Barang[]" required>{{ $item->Deskripsi_Barang }}</textarea>
                                                    </div>
                                                </td>

                                                <!-- Jumlah Barang -->
                                                <td>
                                                    <div class="input-group" style="height: 70px;">
                                                        <input type="number" class="form-control form-control-sm text-center" name="Jumlah_Barang[]" value="{{ $item->Jumlah_Barang }}" readonly>
                                                    </div>
                                                </td>

                                                <!-- Satuan -->
                                                <td>
                                                    <div class="input-group" style="height: 70px; text-align: center;">
                                                        <input type="text" class="form-control form-control-sm text-center" name="Satuan[]" value="{{ $item->Satuan ?? '' }}" readonly>
                                                    </div>
                                                </td>
                                            </tr>

                                        @endforeach
                                    </tbody>
                                </table>
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-success mt-3 text-white" style="float: right">Send RFQ To Vendors</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>


    {{-- Script Untuk Perhitungan Uang --}}
    <script>
        // Format angka ke format ribuan dengan tanda koma (untuk display)
        function formatNumber(input) {
            let value = input.value.replace(/[^\d]/g, ''); // Hapus non-numeric
            input.value = new Intl.NumberFormat('id-ID').format(value); // Format ke angka ribuan
        }

        // Mengembalikan nilai asli tanpa format ribuan
        function removeFormat(input) {
            input.value = input.value.replace(/[^\d]/g, ''); // Kembalikan nilai asli (non-formatted)
        }

        // Tambahkan event listener untuk menghitung Total_Price
        document.addEventListener("input", function (e) {
            // Pastikan event input berasal dari elemen Harga_Barang atau Jumlah_Barang
            if (e.target && (e.target.name === 'Harga_Barang[]' || e.target.name === 'Jumlah_Barang[]')) {
                calculateTotalPrice(e.target);
            }
        });

        function calculateTotalPrice(inputElement) {
            // Ambil parent <tr> dari inputan yang sedang berubah
            const row = inputElement.closest('tr');

            // Ambil nilai Harga_Barang (tanpa format)
            const hargaInput = row.querySelector('input[name="Harga_Barang[]"]');
            const hargaBarang = parseInt(hargaInput.value.replace(/[^\d]/g, '')) || 0;

            // Ambil nilai Jumlah_Barang
            const jumlahInput = row.querySelector('input[name="Jumlah_Barang[]"]');
            const jumlahBarang = parseInt(jumlahInput.value) || 0;

            // Hitung Total_Price
            const totalPrice = hargaBarang * jumlahBarang;

            // Tampilkan hasil ke dalam input Total_Price
            const totalInput = row.querySelector('input[name="Total_Harga[]"]');
            totalInput.value = new Intl.NumberFormat('id-ID').format(totalPrice); // Format angka ribuan
        }

        // SCRIPT SUBTOTAL
        // Event listener tambahan untuk menghitung SubTotal saat ada perubahan di Total_Harga
        document.addEventListener("input", function (e) {
            if (e.target && (e.target.name === 'Harga_Barang[]' || e.target.name === 'Jumlah_Barang[]')) {
                calculateTotalPrice(e.target); // Perbarui total harga per baris
                calculateSubtotal(); // Perbarui subtotal
            }
        });

        // Fungsi untuk menghitung SubTotal dari semua Total_Harga
        function calculateSubtotal() {
            let subtotal = 0;

            // Ambil semua input Total_Harga dan tambahkan nilainya
            document.querySelectorAll('input[name="Total_Harga[]"]').forEach(function (input) {
                const value = parseInt(input.value.replace(/[^\d]/g, '')) || 0; // Hapus format angka dan konversi ke integer
                subtotal += value; // Tambahkan ke subtotal
            });

            // Tampilkan hasil SubTotal di input SubTotal
            const subtotalInput = document.getElementById('subtotal');
            subtotalInput.value = new Intl.NumberFormat('id-ID').format(subtotal); // Format angka ribuan
        }

        // SCRIPT DISCOUNT
        function calculateDiscount() {
        // Ambil nilai persentase diskon
        const discountPercentInput = document.getElementById('discount_percent');
        const discountPercent = parseFloat(discountPercentInput.value) || 0;

        // Ambil nilai subtotal
        const subtotalInput = document.getElementById('subtotal');
        const subtotal = parseFloat(subtotalInput.value.replace(/[^\d]/g, '')) || 0;

        // Hitung total diskon
        const discountAmount = (discountPercent / 100) * subtotal;

        // Tampilkan total diskon dalam input
        const discountAmountInput = document.getElementById('discount_amount');
        discountAmountInput.value = new Intl.NumberFormat('id-ID').format(Math.floor(discountAmount));
    }

    function calculateDiscountAndVAT() {
        // Ambil elemen input
        const discountPercentInput = document.getElementById('discount_percent');
        const discountAmountInput = document.getElementById('discount_amount');
        const vatInput = document.getElementById('vat');
        const subtotalInput = document.getElementById('subtotal');
        const grandTotalInput = document.getElementById('grand_total');

        // Ambil nilai SubTotal
        const subtotal = parseFloat(subtotalInput.value.replace(/[^\d]/g, '')) || 0;

        // Hitung Discount
        const discountPercent = parseFloat(discountPercentInput.value) || 0;
        const discountAmount = (discountPercent / 100) * subtotal;
        discountAmountInput.value = new Intl.NumberFormat('id-ID').format(Math.floor(discountAmount));

        // Hitung SubTotal setelah Discount
        const subtotalAfterDiscount = subtotal - discountAmount;

        // Hitung VAT (12% dari subtotal setelah discount)
        const vat = 0.12 * subtotalAfterDiscount;
        vatInput.value = new Intl.NumberFormat('id-ID').format(Math.floor(vat));

        // Hitung Grand Total
        const grandTotal = subtotalAfterDiscount + vat;
        grandTotalInput.value = new Intl.NumberFormat('id-ID').format(Math.floor(grandTotal));
    }

    // Tambahkan event listener untuk memanggil fungsi
    document.getElementById('discount_percent').addEventListener('input', calculateDiscountAndVAT);


    function calculateGrandTotal() {
        // Ambil elemen input
        const subtotalInput = document.getElementById('subtotal');
        const discountPercentInput = document.getElementById('discount_percent');
        const shippingCostInput = document.getElementById('shipping_cost');
        const vatInput = document.getElementById('vat');
        const grandTotalInput = document.getElementById('grand_total');

        // Nilai default
        const subtotal = parseFloat(subtotalInput.value.replace(/[^\d]/g, '')) || 0;
        const discountPercent = parseFloat(discountPercentInput.value) || 0;
        const shippingCost = parseFloat(shippingCostInput.value) || 0;

        // Hitung Discount Amount
        const discountAmount = (discountPercent / 100) * subtotal;

        // Hitung Subtotal setelah Discount
        const subtotalAfterDiscount = subtotal - discountAmount;

        // Hitung VAT (12%)
        const vat = 0.12 * subtotalAfterDiscount;

        // Hitung Grand Total (Subtotal - Discount + VAT + Shipping)
        const grandTotal = subtotalAfterDiscount + vat + shippingCost;

        // Tampilkan hasil VAT dan Grand Total
        document.getElementById('vat').value = new Intl.NumberFormat('id-ID').format(Math.floor(vat));
        grandTotalInput.value = new Intl.NumberFormat('id-ID').format(Math.floor(grandTotal));
    }

    // Tambahkan event listener untuk Discount (%) dan Shipping Cost
    document.getElementById('discount_percent').addEventListener('input', calculateGrandTotal);
    document.getElementById('shipping_cost').addEventListener('input', calculateGrandTotal);

    // Fungsi dipanggil saat halaman dimuat
    window.addEventListener('DOMContentLoaded', calculateGrandTotal);
    </script>

    
    {{-- Script Untuk Tampilan Puluhan, Ratusan dan Ribuan --}}
    <script>
        // Fungsi untuk memformat angka ke format ribuan (contoh: 1.000, 10.000)
        function formatNumber(input) {
            // Ambil nilai input, hapus semua karakter selain angka
            let value = input.value.replace(/[^\d]/g, '');
            
            // Format angka ke format ribuan
            value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

            // Masukkan kembali hasil format ke dalam input
            input.value = value;
        }

        // Fungsi untuk menghapus format saat input kehilangan fokus
        function removeFormat(input) {
            let value = input.value.replace(/\./g, ''); // Hapus tanda titik
            input.value = value;
        }

        // Fungsi untuk menambahkan format saat input difokuskan
        function addFormat(input) {
            let value = input.value;
            if (value) {
                input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        }
    </script>

    {{-- Script Untuk Menjaga agar Tidak bisa diinput dengan angka minus dan hruuf --}}
    <script>
        // Fungsi untuk memastikan input hanya angka positif
        function validateInput(input) {
            // Menghapus karakter non-angka dan minus
            input.value = input.value.replace(/[^0-9.]/g, ''); // Hanya angka dan titik desimal yang diizinkan
                if (input.value.indexOf('.') !== -1) {
                    // Jika ada lebih dari satu titik desimal, hapus titik yang berlebih
                    input.value = input.value.replace(/\.+$/, '');
                }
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

    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("Admin.AdminDetailPR") }}'; 
                }
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                title: 'Error!',
                text: "{{ $errors->first() }}",
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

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