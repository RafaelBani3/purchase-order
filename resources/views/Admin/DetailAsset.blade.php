<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>PCI Procurement - Dashboard Admin</title>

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
        background-color: #4B49AC;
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
                            <img src="../Asset/images/faces/face28.jpg" alt="profile" />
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
                
                <h2 class="mb-4 text-center text-uppercase">Detail Asset</h2>

                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Detail Asset</li>
                            </ol>
                        </nav>
                    </div>

                       <!-- BACK BUTTON -->
                       <a href="{{ route('Admin.DataAsset') }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>

                    <div class="card shadow-lg border-0">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Asset Summary</h4>
                            <div class="row">
                                <!-- Kolom Kiri -->
                                <div class="col-md-6">
                                    <div class="mb-3"><strong>Kode Asset:</strong> <span class="text-muted">{{ $asset->Kode_Asset }}</span></div>
                                    <div class="mb-3"><strong>Kode PO:</strong> <span class="text-muted">{{ $asset->Kode_PO }}</span></div>
                                    <div class="mb-3"><strong>No Invoice:</strong> <span class="text-muted">{{ $asset->No_Invoice }}</span></div>
                                    <div class="mb-3"><strong>Nama Barang:</strong> <span class="text-muted">{{ $asset->Nama_Barang }}</span></div>
                                    <div class="mb-3"><strong>Deskripsi Barang:</strong> <span class="text-muted">{{ $asset->Deskripsi_Barang }}</span></div>
                                    <div class="mb-3"><strong>Kode Karyawan:</strong> <span class="text-muted">{{ $asset->Kode_Karyawan }}</span></div>
                                    <div class="mb-3"><strong>Department:</strong> <span class="text-muted">{{ $asset->Departement }}</span></div>
                                    <div class="mb-3">
                                        <strong>Status Asset:</strong> 
                                        <span class="badge 
                                            {{ 
                                                $asset->Status_Asset == 'Aktif' ? 'bg-success' : 
                                                ($asset->Status_Asset == 'Pengeluaran' ? 'bg-secondary' : 
                                                ($asset->Status_Asset == 'DiHancurkan' ? 'bg-danger' : 
                                                ($asset->Status_Asset == 'Hilang' ? 'bg-warning' : 
                                                ($asset->Status_Asset == 'Dalam Perbaikan' ? 'bg-primary' : 'bg-dark'))))
                                            }}">
                                            {{ $asset->Status_Asset }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Kolom Kanan -->
                                <div class="col-md-6">
                                    <div class="mb-3"><strong>Kode Vendor:</strong> <span class="text-muted">{{ $asset->Kode_Vendor }}</span></div>
                                    <div class="mb-3"><strong>Nama Vendor:</strong> <span class="text-muted">{{ $asset->vendor->Nama_Vendor }}</span></div>
                                    <div class="mb-3"><strong>Tanggal PO Dibuat:</strong> <span class="text-muted">{{ \Carbon\Carbon::parse($asset->Tanggal_PO_Dibuat)->translatedFormat('d F Y') }}</span></div>
                                    <div class="mb-3"><strong>Tanggal Barang Diterima:</strong> <span class="text-muted">{{ \Carbon\Carbon::parse($asset->Tanggal_Barang_Diterima)->translatedFormat('d F Y') }}</span></div>
                                    <div class="mb-3"><strong>Tanggal Jadwal Maintenance:</strong> <span class="text-muted">{{ \Carbon\Carbon::parse($asset->Tanggal_Jadwal_Maintenance)->translatedFormat('d F Y') }}</span></div>
                                    
                                    <!-- Documents Section -->
                                    <div class="form-group">
                                        <label for="assetDocuments"><strong>Documents</strong></label>
                                        <ul id="assetDocuments" class="list-group">
                                            @if(!empty($asset->Bukti_Invoice))
                                                @foreach ($asset->Bukti_Invoice as $document)
                                                    @php
                                                        $fileExtension = pathinfo($document, PATHINFO_EXTENSION);
                                                        $icon = match($fileExtension) {
                                                            'pdf' => 'fa-file-pdf',
                                                            'doc', 'docx' => 'fa-file-word',
                                                            'png', 'jpg', 'jpeg' => 'fa-file-image',
                                                            'mp4' => 'fa-file-video', // Ikon untuk video
                                                            default => 'fa-file'
                                                        };
                                                        $fileUrl = asset('storage/' . $document);
                                                    @endphp
                                                    <li class="list-group-item">
                                                        <i class="fas {{ $icon }} text-primary mr-2"></i>
                                                        <a href="#" class="document-link" 
                                                            data-document="{{ $fileUrl }}" 
                                                            data-type="{{ $fileExtension }}" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#documentModal">
                                                            {{ basename($document) }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @else
                                                <span class="text-danger">Dokumen tidak tersedia.</span>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                                       
                            <!-- Maintenance History -->
                            <h5 class="mt-4">Maintenance History</h5>
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Deskripsi Maintenance</th>
                                        <th>Status</th>
                                        <th>Bukti Maintenance</th>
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
                                                    @php
                                                        // Ubah string path menjadi array
                                                        $proofs = explode(',', $history->Bukti_Maintenance);
                                                    @endphp
                                            
                                                    @foreach ($proofs as $index => $proof)
                                                        <button 
                                                            class="btn btn-info btn-sm mb-1" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#maintenanceProofModal"
                                                            onclick="showProof('{{ $proof }}', 'Bukti {{ $index + 1 }}')"
                                                        >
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

    <!-- Modal for Viewing Documents -->
    <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentModalLabel">Document Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <!-- Container untuk menampilkan dokumen atau video -->
                    <div id="documentPreview"></div>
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
                    <!-- Area untuk menampilkan bukti -->
                    <div id="proofContent"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showProof(fileUrl, title) {
            const proofContent = document.getElementById("proofContent");
            document.getElementById("maintenanceProofModalLabel").innerText = title;
    
            // Cek ekstensi file
            let fileExtension = fileUrl.split('.').pop().toLowerCase();
    
            if (['jpg', 'jpeg', 'png', 'gif', 'svg'].includes(fileExtension)) {
                proofContent.innerHTML = `<img src="${fileUrl}" class="img-fluid" alt="Bukti Maintenance">`;
            } else if (['pdf'].includes(fileExtension)) {
                proofContent.innerHTML = `<iframe src="${fileUrl}" width="100%" height="500px"></iframe>`;
            } else if (['mp4', 'mov', 'avi', 'mkv'].includes(fileExtension)) {
                proofContent.innerHTML = `<video width="100%" controls><source src="${fileUrl}" type="video/${fileExtension}">Browser Anda tidak mendukung video tag.</video>`;
            } else if (['doc', 'docx'].includes(fileExtension)) {
                proofContent.innerHTML = `<p><a href="${fileUrl}" target="_blank" class="btn btn-primary">Download Bukti Maintenance</a></p>`;
            } else {
                proofContent.innerHTML = `<p>Format file tidak didukung. <a href="${fileUrl}" target="_blank">Klik di sini untuk melihat file</a></p>`;
            }
        }
    </script>
    




<script>
    // document.addEventListener('DOMContentLoaded', function () {
    //     document.querySelectorAll('.document-link').forEach(link => {
    //         link.addEventListener('click', function (event) {
    //             event.preventDefault();
                
    //             let documentSrc = this.getAttribute('data-document');
    //             let documentType = this.getAttribute('data-type');
    //             let frame = document.getElementById('documentFrame');

    //             if (['pdf', 'jpg', 'jpeg', 'png'].includes(documentType)) {
    //                 frame.style.display = "block"; // Pastikan iframe tetap ada
    //                 frame.src = documentSrc;
    //                 new bootstrap.Modal(document.getElementById('documentModal')).show();
    //             } else if (['doc', 'docx'].includes(documentType)) {
    //                 window.location.href = documentSrc; // Otomatis download
    //             } else {
    //                 alert("Format file tidak didukung untuk ditampilkan langsung.");
    //             }
    //         });
    //     });
    // });
        document.addEventListener("DOMContentLoaded", function () {
        const documentLinks = document.querySelectorAll(".document-link");

        documentLinks.forEach(link => {
            link.addEventListener("click", function (event) {
                event.preventDefault();

                let fileUrl = this.getAttribute("data-document");
                let fileType = this.getAttribute("data-type");
                let previewContainer = document.getElementById("documentPreview");

                // Kosongkan modal sebelum memuat dokumen baru
                previewContainer.innerHTML = "";

                if (fileType === "mp4") {
                    // Jika file adalah video MP4, gunakan elemen <video>
                    previewContainer.innerHTML = `
                        <video width="100%" height="500px" controls>
                            <source src="${fileUrl}" type="video/mp4">
                            Browser Anda tidak mendukung pemutaran video.
                        </video>
                    `;
                } else {
                    // Jika bukan video, gunakan <iframe>
                    previewContainer.innerHTML = `
                        <iframe src="${fileUrl}" width="100%" height="500px" frameborder="0"></iframe>
                    `;
                }
            });
        });
    });

</script>

     

   


</script>
    {{-- MIDDLEWARE POP UP --}}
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