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

            <div class="main-panel">
                <div class="content-wrapper">
                    <!-- Page Title -->
                    <h2 class="mb-4">Complaint Form</h2>
            
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-light p-3">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active text-primary" aria-current="page">Complaint Form</li>
                        </ol>
                    </nav>
            
                    <!-- Card Container -->
                    <div class="card mt-5 shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h4 class="font-weight-bold mb-0">Form Komplain Barang</h4>
                        </div>
                        <div class="card-body">
                            <!-- Complaint Form -->
                            <form action="{{ route('Admin.ComplaintSubmit', ['id' => $Kode_PO]) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <!-- Tanggal Keluhan (Readonly) -->
                                <div class="form-group">
                                    <label for="Tanggal_Keluhan" class="font-weight-bold">Tanggal Keluhan</label>
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="Tanggal_Keluhan" 
                                        name="Tanggal_Keluhan" 
                                        value="{{ now()->format('Y-m-d H:i:s') }}" 
                                        readonly>
                                </div>
                                
                                <!-- Kode Purchase Order (Readonly) -->
                                <div class="form-group">
                                    <label for="Kode_PO" class="font-weight-bold">Kode Purchase Order</label>
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="Kode_PO" 
                                        name="Kode_PO" 
                                        value="{{ $Kode_PO }}" 
                                        readonly>
                                </div>
                                
                                <!-- Dropdown: Tipe Keluhan -->
                                <div class="form-group">
                                    <label for="Tipe_Keluhan" class="font-weight-bold">Tipe Keluhan</label>
                                    <select 
                                        class="form-control" 
                                        id="Tipe_Keluhan" 
                                        name="Tipe_Keluhan" 
                                        required>
                                        <option value="" disabled selected>Pilih Tipe Keluhan</option>
                                        <option value="Barang Kurang">Barang Kurang</option>
                                        <option value="Barang Rusak">Barang Rusak</option>
                                        <option value="Barang Tidak Sesuai">Barang Tidak Sesuai</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                
                                <!-- Deskripsi Keluhan -->
                                <div class="form-group">
                                    <label for="Keluhan" class="font-weight-bold">Deskripsi Keluhan</label>
                                    <textarea 
                                        class="form-control" 
                                        id="Keluhan" 
                                        name="Keluhan" 
                                        rows="4" 
                                        placeholder="Jelaskan detail keluhan Anda" 
                                        required></textarea>
                                </div>
                                
                               {{-- <!-- Unggah Bukti Keluhan -->
                               <div class="form-group">
                                    <label for="Bukti">Upload Bukti Keluhan</label>
                                    <input 
                                        type="file" 
                                        class="form-control @error('Bukti') is-invalid @enderror" 
                                        id="Bukti" 
                                        name="Bukti[]" 
                                        accept=".jpeg,.png,.jpg,.gif,.svg,.pdf,.docx,.mp4,.mov,.avi,.mkv" 
                                        multiple 
                                        required>
                                    @error('Bukti')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Maksimal ukuran file 500MB. Format diperbolehkan: jpeg, png, jpg, gif, svg, pdf, docx, mp4, mov, avi, mkv.
                                    </small>
                                </div> --}}

                                <!-- Unggah Bukti Keluhan -->
                                <div class="form-group">
                                    <label for="Bukti">Upload Bukti Keluhan</label>
                                    <input 
                                        type="file" 
                                        class="form-control @error('Bukti') is-invalid @enderror" 
                                        id="Bukti" 
                                        name="Bukti[]" 
                                        accept=".jpeg,.png,.jpg,.gif,.svg,.pdf,.docx,.mp4,.mov,.avi,.mkv" 
                                        multiple 
                                        required 
                                        onchange="previewFiles()">
                                    @error('Bukti')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Maksimal ukuran file 500MB. Format diperbolehkan: jpeg, png, jpg, gif, svg, pdf, docx, mp4, mov, avi, mkv.
                                    </small>
                                    
                                    <div id="preview-container" class="mt-3">
                                        <!-- Preview file will appear here -->
                                    </div>
                                </div>
                            

                                <!-- Action Buttons -->
                                <div class="form-group mt-4 text-end">
                                    <button type="submit" class="btn btn-danger btn-block font-weight-bold text-white">
                                        Ajukan Keluhan
                                    </button>
                                    <a href="{{ route('Admin.TerimaBarang') }}" class="btn btn-secondary btn-block text-white">
                                        Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>


    <!-- Modal for file preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">File Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="file-preview-content">
                        <!-- Preview content will go here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewFiles() {
            const previewContainer = document.getElementById('preview-container');
            const files = document.getElementById('Bukti').files;

            // Clear previous previews
            previewContainer.innerHTML = '';

            // Loop through selected files
            Array.from(files).forEach(file => {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const fileURL = e.target.result;
                    const fileType = file.type.split('/')[0];

                    // Image Preview
                    if (fileType === 'image') {
                        const img = document.createElement('img');
                        img.src = fileURL;
                        img.classList.add('img-thumbnail', 'preview-file');
                        img.style.maxWidth = '150px';
                        img.style.cursor = 'pointer';
                        img.onclick = function() {
                            showPreviewInModal(fileURL, 'image');
                        };
                        previewContainer.appendChild(img);
                    }
                    // Video Preview
                    else if (fileType === 'video') {
                        const video = document.createElement('video');
                        video.src = fileURL;
                        video.classList.add('img-thumbnail', 'preview-file');
                        video.style.maxWidth = '150px';
                        video.style.cursor = 'pointer';
                        video.onclick = function() {
                            showPreviewInModal(fileURL, 'video');
                        };
                        previewContainer.appendChild(video);
                    }
                    // PDF Preview (only showing thumbnail)
                    else if (file.type === 'application/pdf') {
                        const pdfIcon = document.createElement('i');
                        pdfIcon.classList.add('fas', 'fa-file-pdf', 'fa-3x', 'preview-file');
                        pdfIcon.style.cursor = 'pointer';
                        pdfIcon.onclick = function() {
                            showPreviewInModal(fileURL, 'pdf');
                        };
                        previewContainer.appendChild(pdfIcon);
                    }
                    // Other files
                    else {
                        const otherFile = document.createElement('div');
                        otherFile.innerHTML = `<i class="fas fa-file"></i> ${file.name}`;
                        otherFile.classList.add('preview-file');
                        otherFile.style.cursor = 'pointer';
                        otherFile.onclick = function() {
                            showPreviewInModal(fileURL, 'file');
                        };
                        previewContainer.appendChild(otherFile);
                    }
                };

                reader.readAsDataURL(file);
            });
        }

        function showPreviewInModal(fileURL, type) {
            const modalContent = document.getElementById('file-preview-content');
            modalContent.innerHTML = '';

            if (type === 'image') {
                const img = document.createElement('img');
                img.src = fileURL;
                img.classList.add('img-fluid');
                modalContent.appendChild(img);
            }
            else if (type === 'video') {
                const video = document.createElement('video');
                video.src = fileURL;
                video.controls = true;
                video.classList.add('img-fluid');
                modalContent.appendChild(video);
            }
            else if (type === 'pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = fileURL;
                iframe.style.width = '100%';
                iframe.style.height = '500px';
                modalContent.appendChild(iframe);
            }
            else {
                const fileName = document.createElement('p');
                fileName.textContent = 'This file cannot be previewed.';
                modalContent.appendChild(fileName);
            }

            // Show the modal
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
            previewModal.show();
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
                    window.location.href = '{{ route("Admin.AdminDetailPR") }}'; // Redirect after confirmation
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
        document.getElementById('po-form').addEventListener('submit', function (e) {
            e.preventDefault(); // Mencegah reload halaman
    
            const form = e.target;
            const formData = new FormData(form);
    
            fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.redirect_url) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'Lihat Detail',
                    }).then(result => {
                        if (result.isConfirmed) {
                            window.location.href = data.redirect_url;
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Terjadi kesalahan.',
                        icon: 'error',
                        confirmButtonText: 'OK',
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat mengirim data.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                });
                console.error(error);
            });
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