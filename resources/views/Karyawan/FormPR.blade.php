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
                                <a class="dropdown-item" href="{{ route('Karyawan.ProfilePage') }}">
                                    <i class="ti-settings text-primary"></i> Profile Settings 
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
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">
                            <img style="margin-right: 1rem" src="{{ asset('icon/app-store-2.svg') }}" width="20px" height="20px">

                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                    
                    {{-- Purchase Request Button --}}
                    <li class="nav-item active">
                        <a class="nav-link" href="index.html">
                            <img style="margin-right: 1rem" src="{{ asset('icon/shopping-cart.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Purchase Request</span>
                        </a>
                    </li>

               
                </ul>
            </nav>

            {{-- CONTENT SECTION --}}
            <div class="main-panel">
                <div class="content-wrapper">
                    <h2>Add Purchase Request </h2>
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Employee</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Add Purchase Request</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="container mt-4">
                    
                        <a href="{{ route('Karyawan.PRPage') }}" class="btn btn-primary mb-4">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        
                        <!-- Purchase Request Form -->
                        <div class="container bg-white p-4 rounded shadow-sm">
                            <h5 class="mb-4 fw-bold">Purchase Request Form</h5>

                            <form method="POST" action="{{ route('Karyawan.PRSave') }}" id="purchase-request-form">
                                @csrf
                                <!-- Tanggal Dibuat & Tanggal Diperlukan -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="Tanggal_Dibuat" class="form-label">Tanggal Purchase Request Dibuat</label>
                                        <div class="input-group">
                                            <span class="input-group-text">📅</span> <!-- You can use any icon you prefer -->
                                            <input type="date" id="Tanggal_Dibuat" name="Tanggal_Dibuat" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="Tanggal_Diperlukan" class="form-label">Tanggal Diperlukan</label>
                                        <div class="input-group">
                                            <span class="input-group-text">📅</span>
                                            <input type="date" id="Tanggal_Diperlukan" name="Tanggal_Diperlukan" class="form-control form-control-sm" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Project Name & Kode Karyawan -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="Company" class="form-label">Company Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text">🏷️</span>
                                            <input type="text" id="Company" name="Company" class="form-control" 
                                                   value="{{ $karyawan->Company }}" readonly>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="Kode_Karyawan" class="form-label">Kode Karyawan</label>
                                        <div class="input-group">
                                            <span class="input-group-text">👤</span>
                                            <input type="text" id="Kode_Karyawan" name="Kode_Karyawan" class="form-control form-control-sm" 
                                            placeholder="Kode Karyawan" value="{{ Auth::user()->Kode_Karyawan }}" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Alamat Perusahaan & Nama Karyawan -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="Alamat" class="form-label">Alamat</label>
                                        <div class="input-group">
                                            <span class="input-group-text">📍</span>
                                            <textarea id="Alamat" name="Alamat" 
                                                      class="form-control form-control-sm" 
                                                      placeholder="Alamat" readonly required></textarea>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-md-6">
                                        <label for="Nama_Karyawan" class="form-label">Nama Karyawan</label>
                                        <div class="input-group">
                                            <span class="input-group-text">👤</span>
                                            <input type="text" id="Nama_Karyawan" name="Nama_Karyawan" class="form-control form-control-sm" 
                                            placeholder="Nama Karyawan" value="{{ Auth::user()->Nama_Karyawan }}"readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tujuan PR & Department -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="Tujuan_PR" class="form-label">Tujuan PR</label>
                                        <div class="input-group">
                                            <span class="input-group-text">📌</span>
                                            <textarea id="Tujuan_PR" name="Tujuan_PR" rows="2" class="form-control form-control-sm" placeholder="Tujuan PR"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="Department" class="form-label">Department</label>
                                        <div class="input-group">
                                            <span class="input-group-text">🏢</span>
                                            <input type="text" id="Department" name="Department" class="form-control form-control-sm" 
                                            placeholder="Department" value="{{ Auth::user()->Departement }}"readonly>
                                        </div>
                                    </div>
                                </div>


                                <!-- Item Details Table -->
                                <h5 class="mt-4 mb-3 fw-bold">Item Details</h5>
                                <table class="table table-bordered" id="item-details-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Item Name</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-center">Satuan</th>
                                            <th class="text-center">Description</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="item-details-body">
                                        <tr>
                                            <input type="hidden" class="form-control" name="kode_barang[]" readonly>

                                            <td>
                                                <input type="text" class="form-control item-name" name="item_name[]" readonly 
                                                       data-bs-toggle="modal" data-bs-target="#modalBarang">
                                            </td>                                           
                                            <td style="width:110px;">
                                                <input type="number" class="form-control " name="qty[]" min="1" required> 
                                            </td>
                                            
                                            <td style="width:110px;">
                                                <input type="text" class="form-control " name="satuan[]" readonly>
                                            </td>

                                            <td style="height:110px;">
                                                <textarea class="form-control text-start" name="description[]" required></textarea> 
                                            </td>

                                            <td class="text-center" style="width:100px;"><button type="button" class="btn btn-danger btn-remove-item text-white">Remove</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                               <!-- Button Container -->
                               <!-- Add Another Item Button (Atas) -->
                                <div class="mt-2 text-end">
                                    <button type="button" class="btn btn-info text-white" id="add-item-btn">Add Another Item</button>
                                </div>

                                <!-- Submit Button (Bawah) -->
                                <div class="mt-4 text-end">
                                    <button type="button" class="btn btn-primary" onclick="confirmSavePR()">Add Purchase Request</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
             
            </div>
        </div>

        <!-- MODAL PILIH BARANG -->
        <div class="modal fade" id="modalBarang" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Pilih Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Search Bar & Filter Dropdown -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="text" id="searchNamaBarang" class="form-control" placeholder="Cari Nama Barang...">
                            </div>
                            <div class="col-md-6">
                                <select id="filterKategori" class="form-select">
                                    <option class="text-dark" value="">Semua Kategori</option>
                                    @foreach ($kategori as $kat)
                                        <option class="text-dark" value="{{ $kat->Nama_Kategori }}">{{ $kat->Nama_Kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Table Barang -->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Satuan</th>
                                    <th class="text-center">Kategori</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabelBarang">
                                @foreach ($master_barang as $barang)
                                <tr>
                                    <td class="text-center nama-barang">{{ $barang->Nama_Barang }}</td>
                                    <td class="text-center">{{ $barang->Satuan }}</td>
                                    <td class="text-center kategori-barang">{{ $barang->kategori ? $barang->kategori->Nama_Kategori : '-' }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-primary pilih-barang"
                                                data-nama="{{ $barang->Nama_Barang }}"
                                                data-satuan="{{ $barang->Satuan }}"
                                                data-id="{{ $barang->Kode_Barang }}">
                                            Pilih
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- SCRIPT: Search & Filter -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const searchInput = document.getElementById('searchNamaBarang');
                const kategoriFilter = document.getElementById('filterKategori');
                const rows = document.querySelectorAll('#tabelBarang tr');

                function filterTable() {
                    const searchText = searchInput.value.toLowerCase();
                    const selectedKategori = kategoriFilter.value.toLowerCase();

                    rows.forEach(row => {
                        const namaBarang = row.querySelector('.nama-barang').textContent.toLowerCase();
                        const kategoriBarang = row.querySelector('.kategori-barang').textContent.toLowerCase();

                        const matchNama = namaBarang.includes(searchText);
                        const matchKategori = selectedKategori === '' || kategoriBarang === selectedKategori;

                        row.style.display = (matchNama && matchKategori) ? '' : 'none';
                    });
                }

                searchInput.addEventListener('input', filterTable);
                kategoriFilter.addEventListener('change', filterTable);
            });
        </script>

        <!-- SCRIPT JAVASCRIPT -->
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                let selectedInput = null;

                // Pilih barang dari modal
                document.querySelectorAll('.pilih-barang').forEach(button => {
                    button.addEventListener('click', function () {
                        if (!selectedInput) return;
                        
                        const kodeBarang = this.dataset.kode;
                        const namaBarang = this.dataset.nama;
                        const satuanBarang = this.dataset.satuan;

                        // Cek apakah barang sudah dipilih sebelumnya
                        let isDuplicate = Array.from(document.querySelectorAll('input[name="item_name[]"]'))
                            .some(input => input.value === namaBarang);
                        
                        if (isDuplicate) {
                            Swal.fire('Peringatan', 'Barang sudah dipilih!', 'warning');
                            return;
                        }

                        // Isi nilai input
                        const row = selectedInput.closest('tr');
                        row.querySelector('input[name="kode_barang[]"]').value = kodeBarang;
                        selectedInput.value = namaBarang;
                        row.querySelector('input[name="satuan[]"]').value = satuanBarang;

                        // Tutup modal
                        bootstrap.Modal.getInstance(document.getElementById('modalBarang')).hide();
                    });
                });

                // Tambah baris baru
                document.getElementById('add-item-btn').addEventListener('click', function () {
                    const tableBody = document.getElementById('item-details-body');
                    const newRow = document.createElement('tr');
                    
                    newRow.innerHTML = `
                        <input type="hidden" name="kode_barang[]">
                        <td>
                            <input type="text" class="form-control item-name" name="item_name[]" readonly 
                                data-bs-toggle="modal" data-bs-target="#modalBarang">
                        </td>
                        <td style="width:110px;">
                            <input type="number" class="form-control" name="qty[]" min="1">
                        </td>
                        <td style="width:110px;">
                            <input type="text" class="form-control" name="satuan[]" readonly>
                        </td>
                        <td>
                            <textarea class="form-control" name="description[]"></textarea>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-remove-item">Remove</button>
                        </td>
                    `;

                    tableBody.appendChild(newRow);
                    
                    // Event listener untuk modal barang
                    newRow.querySelector('.item-name').addEventListener('click', function () {
                        selectedInput = this;
                    });
                    
                    // Event listener untuk hapus baris
                    newRow.querySelector('.btn-remove-item').addEventListener('click', function () {
                        newRow.remove();
                    });
                });

                // Event listener untuk input barang pertama
                document.querySelector('.item-name').addEventListener('click', function () {
                    selectedInput = this;
                });
                
                // Hapus baris item awal jika diperlukan
                document.querySelector('.btn-remove-item').addEventListener('click', function () {
                    this.closest('tr').remove();
                });
            });

            // Konfirmasi simpan PR
            function confirmSavePR() {
                Swal.fire({
                    title: 'Konfirmasi',
                    text: "Apakah Anda yakin ingin menyimpan Purchase Request ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('purchase-request-form').submit();
                    }
                });
            }
        </script>

        {{-- Untuk Mengatur Tanggal PR DIperlukan  --}}
        <script>
            // Set the minimum date for Tanggal Diperlukan to be the same as Tanggal Dibuat
            document.addEventListener('DOMContentLoaded', function () {
                const tanggalDibuat = document.getElementById('Tanggal_Dibuat');
                const tanggalDiperlukan = document.getElementById('Tanggal_Diperlukan');
                
                // Set the min date for Tanggal Diperlukan to be the same as Tanggal Dibuat's value
                tanggalDiperlukan.min = tanggalDibuat.value;
        
                // Update the min date for Tanggal Diperlukan if Tanggal Dibuat changes
                tanggalDibuat.addEventListener('input', function () {
                    tanggalDiperlukan.min = tanggalDibuat.value;
                });
            });
        </script>

        {{-- mENGATUR ALAMAT --}}
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const companyInput = document.getElementById('Company');
                const addressInput = document.getElementById('Alamat');
        
                const addressMap = {
                    "PT Pinang Coal Indonesia": "Pondok Indah Office Tower 3, Jl. Sultan Iskandar Muda No.201 A 1, RT.1/RW.16, Pd. Pinang, Kec. Kby. Lama, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12310",
                    "PT. Pinang Export Indonesia": "Kalimantan Tengah",
                    "PT. Energi Coal Prima": "Sumatra Barat",
                    "PT. Equatorial Bumi Persada": "Kalimantan Utara"
                };
        
                function updateAddress() {
                    const companyName = companyInput.value;
                    addressInput.value = addressMap[companyName] || "Alamat tidak ditemukan";
                }
        
                // Update alamat saat halaman dimuat
                updateAddress();
        
                // Jika input Company bisa diedit (opsional)
                companyInput.addEventListener('input', updateAddress);
            });
        </script>

        {{-- POP UP  --}}
        {{-- SweetAlert2 Pop-Up JavaScript --}}
        <script>
            @if (session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif
        
            @if (session('error'))
                Swal.fire({
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            @endif
        </script>

        <script>
            function confirmSavePR() {
                let itemRows = document.querySelectorAll('#item-details-body tr');
                let allItemsValid = true;
                let errorMessage = '';

                itemRows.forEach((row, index) => {
                    let itemName = row.querySelector('input[name="item_name[]"]').value;
                    let qty = row.querySelector('input[name="qty[]"]').value;
                    let satuan = row.querySelector('input[name="satuan[]"]').value;

                    if (!itemName || !qty || !satuan) {
                        allItemsValid = false;
                        errorMessage += `Baris ${index + 1}: Semua kolom (Nama Item, Qty, Satuan) harus diisi.<br>`;
                    }
                });

                if (!allItemsValid) {
                    Swal.fire({
                        title: 'Error!',
                        html: `Pastikan semua kolom pada Item Details terisi dengan benar.<br>${errorMessage}`,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data Purchase Request akan disimpan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('purchase-request-form').submit();
                    }
                });
            }

            function showErrorSavingPR(errorMessage) {
                Swal.fire({
                    title: 'Gagal Menyimpan PR!',
                    text: `Terjadi kesalahan saat menyimpan PR: ${errorMessage}`,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        </script>

        @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops, ada kesalahan!',
                    html: `
                        <ul style="text-align: left;">
                            @foreach ($errors->getMessages() as $field => $messages)
                                <li>
                                    <strong>{{ ucfirst(str_replace('_', ' ', $field)) }}</strong>:
                                 
                                </li>
                            @endforeach
                        </ul>
                    `,
                });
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