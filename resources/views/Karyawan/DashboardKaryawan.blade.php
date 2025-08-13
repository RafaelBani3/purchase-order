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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        #prComparisonChart {
            width: 500px !important;
            height: 500px !important;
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
                    <img src="../Asset/images/logo.svg" class="me-2" alt="logo" />
                </a>
                {{-- Mini Logo --}}
                <a class="navbar-brand brand-logo-mini" href="index.html">
                    <img src="../Asset/images/logo-mini.svg" alt="logo" />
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
            
                            @foreach($notifications as $notification)
                                <a class="dropdown-item preview-item">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon {{ $notification->Status_PR == 'Disetujui' ? 'bg-success' : 'bg-danger' }}">
                                            <i class="ti-{{ $notification->Status_PR == 'Disetujui' ? 'check' : 'close' }} mx-0"></i>
                                        </div>
                                    </div>
                                    <div class="preview-item-content">
                                        <h6 class="preview-subject font-weight-normal">
                                            {{ $notification->Status_PR == 'Disetujui' ? 'PR Disetujui' : 'PR Ditolak' }} oleh Manager
                                        </h6>
                                        <p class="font-weight-light small-text mb-0 text-muted">
                                            {{ \Carbon\Carbon::parse($notification->updated_at)->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
            
                        </div>
                    </li>

                    <li class="nav-item nav-profile dropdown">
                        
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">
                            <img src="../Asset/images/faces/face28.jpg" alt="profile" />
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
                <li class="nav-item active">
                    <a class="nav-link" href="{{ route('Karyawan.dashboard') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/app-store.svg') }}" width="20px" height="20px">

                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                
                {{-- Purchase Request Button --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('Karyawan.PRPage') }}">
                        <img style="margin-right: 1rem" src="{{ asset('icon/shopping-cart-2.svg') }}" width="20px" height="20px">
                        <span class="menu-title">Purchase Request</span>
                    </a>
                </li>
            </ul>
        </nav>

        {{-- CONTENT SECTION --}}
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="row">
                    <div class="col-md-12 grid-margin">
                        <div class="row">
                        
                            {{-- Welcome Message --}}
                            <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                                <h3 class="font-weight-bold">Welcome {{ Auth::user()->Nama_Karyawan }}</h3>
                                <h6 class="font-weight-normal mb-0">"Hari ini adalah kesempatan untuk menjadi lebih baik dari kemarin. Jangan sia-siakan!"</h6>
                            </div>
                            
                            {{-- <div class="col-12 col-xl-4">
                                <div class="justify-content-end d-flex">
                                    <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                                       
                                        <button class="btn btn-sm btn-light bg-white dropdown-toggle" type="button" id="dropdownMenuDate2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="mdi mdi-calendar"></i> Today (10 Jan 2021) 
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuDate2">
                                            <a class="dropdown-item" href="#">January - March</a>
                                            <a class="dropdown-item" href="#">March - June</a>
                                            <a class="dropdown-item" href="#">June - August</a>
                                            <a class="dropdown-item" href="#">August - November</a>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
                {{-- Weather / Cuaca --}}
                <div class="row">
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card tale-bg">
                            <div class="card-people mt-auto">
                                {{-- Background Image --}}
                                <img src="../Asset/images/dashboard/people.svg" alt="people">
                                {{-- ISI CONTENT --}}
                                <div class="weather-info">
                                    <div class="d-flex">
                                        <div>
                                            <h2 class="mb-0 font-weight-normal"><i class="icon-sun me-2"></i>31<sup>C</sup></h2>
                                        </div>
                                        <div class="ms-2">
                                            <h4 class="location font-weight-normal">Pondok Indah</h4>
                                            <h6 class="font-weight-normal">Jakarta Selatan</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- CONTENT SEBELAH CUACA --}}
                    
                    <div class="col-md-6 grid-margin transparent">
                        {{-- TOP LEFT --}}
                        <div class="row">
                            <div class="col-md-6 mb-4 stretch-card transparent">
                                <div class="card card-tale">
                                    <div class="card-body">
                                        <p class="mb-4">Total Purchase Requests Submitted</p>
                                        <p class="fs-30 mb-2">{{ $totalPR }}</p>
                                        @if ($previousTotalPR > 0)
                                            @if ($totalPR > 0)
                                                <p>{{ round(($totalPR - $previousTotalPR) / $previousTotalPR * 100, 2) }}% more than last month</p>
                                            @else
                                                <p>No Purchase Requests data for this month.</p>
                                            @endif
                                        @else
                                            <p>No Purchase Requests data for last month.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                    
                            {{-- TOP RIGHT --}}
                            <div class="col-md-6 mb-4 stretch-card transparent">
                                <div class="card card-dark-blue">
                                    <div class="card-body">
                                        <p class="mb-4">Purchase Requests Waiting for Approval</p>
                                        <p class="fs-30 mb-2">{{ $prMenunggu }}</p>
                                        <p>Average waiting time: {{ round($averageApprovalTime, 2) }} days</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                        {{-- BOTTOM --}}
                        <div class="row">
                            {{-- BOTTOM LEFT --}}
                            <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                                <div class="card card-light-blue">
                                    <div class="card-body">
                                        <p class="mb-4">Approved Purchase Requests</p>
                                        <p class="fs-30 mb-2">{{ $prDisetujui }}</p>
                                        <p>Total approved cost: Rp{{ number_format($totalApprovedCost, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                    
                            {{-- BOTTOM RIGHT --}}
                            <div class="col-md-6 stretch-card transparent">
                                <div class="card card-light-danger">
                                    <div class="card-body">
                                        <p class="mb-4">Rejected Purchase Requests</p>
                                        <p class="fs-30 mb-2">{{ $prDitolak }}</p>
                                        @if (count($rejectionReasons) > 0)
                                            <ul>
                                                @foreach ($rejectionReasons as $reason)
                                                    <li>{{ $reason }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p>No rejection reasons recorded.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>

                {{-- CHART --}}
                <div class="row">
                    {{-- CONTENT CHART SEBELAH KIRI --}}
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-title">Perbandingan PR Disetujui vs Ditolak</p>
                                <p class="font-weight-500">Grafik ini menunjukkan perbandingan jumlah Purchase Request (PR) yang disetujui dan ditolak dalam periode yang ditentukan.</p>
                                
                                <div class="d-flex flex-wrap mb-5">
                                    <div class="me-5 mt-3">
                                        <p class="text-muted">PR Disetujui</p>
                                        <h3 class="text-primary fs-30 font-weight-medium">{{ $approvedCount }} PR</h3>
                                    </div>
                                    <div class="me-5 mt-3">
                                        <p class="text-muted">PR Ditolak</p>
                                        <h3 class="text-primary fs-30 font-weight-medium">{{ $rejectedCount }} PR</h3>
                                    </div>
                                </div>
                    
                                <!-- Menampilkan pesan jika tidak ada PR yang disetujui atau ditolak -->
                                @if($approvedCount == 0 && $rejectedCount == 0)
                                    <p class="text-muted">Tidak ada PR yang disetujui atau ditolak dalam periode ini.</p>
                                @else
                                    <canvas id="prComparisonChart" style="width: 5px; height: 5px;"></canvas>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    {{-- CONTENT CHART SEBELAH KANAN --}}
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-title">Perbandingan PR per Status per Bulan</p>
                                <p class="font-weight-500">Grafik ini menunjukkan perbandingan jumlah Purchase Request (PR) berdasarkan status di setiap bulan dalam periode yang ditentukan.</p>
                    
                                <canvas id="prChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Riwayat Purchase Request (PR)</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Kode PR</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prHistory as $pr)
                                    <tr>
                                        <td>{{ $pr->Kode_PR }}</td>
                                        <td>{{ \Carbon\Carbon::parse($pr->Tanggal_Dibuat)->format('d/m/Y') }}</td>
                                        <td>
                                            @if($pr->Status_PR == 'Menunggu Approval')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($pr->Status_PR == 'DiSetujui')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif($pr->Status_PR == 'Pending')
                                                <span class="badge bg-primary">Pending</span>
                                            @elseif($pr->Status_PR == 'DiProses')
                                                <span class="badge bg-info text-dark">DiProses</span>
                                            @elseif($pr->Status_PR == 'Terdapat Keluhan')
                                                <span class="badge bg-danger">Terdapat Keluhan</span>
                                            @elseif($pr->Status_PR == 'Ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif($pr->Status_PR == 'In Shipping')
                                                <span class="badge bg-warning text-dark">In Shipping</span>
                                            @elseif($pr->Status_PR == 'Goods have arrived')
                                                <span class="badge bg-success">Goods have arrived</span>
                                            @elseif($pr->Status_PR == 'Selesai')
                                                <span class="badge bg-secondary">Selesai</span>
                                            @else
                                                <span class="badge bg-secondary">Status Tidak Diketahui</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('DetailPR', ['id' => $pr->Kode_PR]) }}" class="btn btn-info btn-sm">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
                
            {{-- footer --}}
            {{-- <footer class="footer">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023. Premium <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap admin template</a> from BootstrapDash. All rights reserved.</span>
                    <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="ti-heart text-danger ms-1"></i></span>
                </div>
            </footer> --}}
            {{-- END FOOTER --}}
        </div>
        {{-- END CONTENT --}}
      </div>
    </div>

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

    <script>
        // Mengecek apakah elemen canvas ada
        window.onload = function () {
            var ctx = document.getElementById('prComparisonChart').getContext('2d');
            
            // Jika ada data PR yang disetujui atau ditolak, buat chart
            if({{ $approvedCount }} > 0 || {{ $rejectedCount }} > 0) {
                var prComparisonChart = new Chart(ctx, {
                    type: 'doughnut', // Jenis grafik: doughnut
                    data: {
                        labels: ['Disetujui', 'Ditolak'], // Label untuk grafik
                        datasets: [{
                            label: 'Jumlah PR',
                            data: [{{ $approvedCount }}, {{ $rejectedCount }}], // Data dari backend
                            backgroundColor: ['#28a745', '#dc3545'], // Warna untuk masing-masing bagian doughnut
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top', // Menampilkan legend di atas grafik
                            },
                            tooltip: {
                                enabled: true, // Menampilkan tooltip saat hover
                            }
                        }
                    }
                });
            }
            // CHART BAR (CHART KE 2)
        }
    </script>
    
    <script>
        var prData = @json($prPerMonth); // Mendapatkan data dari controller
    
        var labels = prData.map(function(item) {
            return item.month + '/' + item.year; // Format bulan/tahun
        });
    
        var totalPr = prData.map(function(item) {
            return item.total; // Total PR
        });
    
        var prDitolak = prData.map(function(item) {
            return item.ditolak; // PR Ditolak
        });
    
        var prDisetujui = prData.map(function(item) {
            return item.disetujui; // PR Disetujui
        });
    
        // Membuat chart bar
        var ctx = document.getElementById('prChart').getContext('2d');
        var prChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total PR',
                    data: totalPr,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }, {
                    label: 'PR Ditolak',
                    data: prDitolak,
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }, {
                    label: 'PR Disetujui',
                    data: prDisetujui,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('Asset/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ asset('Asset/vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('Asset/vendors/datatables.net/jquery.dataTables.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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