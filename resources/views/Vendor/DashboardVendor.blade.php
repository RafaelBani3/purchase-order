<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PCI - PORTAL VENDOR</title>
  <link rel="shortcut icon" type="image/png" href="/AssetVendor/images/logos/favicon.png" />
  <link rel="stylesheet" href="/AssetVendor/css/styles.min.css" />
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
            <a href="" class="text-nowrap logo-img">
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

                <li class="sidebar-item active">
                    <a class="sidebar-link" href="" aria-expanded="false">
                        <iconify-icon icon="solar:widget-add-line-duotone"></iconify-icon>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <li>
                    <span class="sidebar-divider lg"></span>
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
            <div class="row">
              <!-- RFQ Summary Card -->
              <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card w-100">
                  <div class="card-body">
                    <div class="d-flex justify-content-between mb-4">
                      <h5 class="card-title fw-semibold">Total RFQ</h5>
                    </div>
                    <h2 class="fs-8">{{ $totalRFQ ?? 0 }}</h2>
                    <span class="badge bg-success">{{ $rfqIncrease ?? 0 }}% dari bulan lalu</span>
                  </div>
                </div>
              </div>
        
              <!-- Purchase Order Summary Card -->
              <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card w-100">
                  <div class="card-body">
                    <div class="d-flex justify-content-between mb-4">
                      <h5 class="card-title fw-semibold">Total Purchase Order</h5>
                    </div>
                    <h2 class="fs-8">{{ $totalPO ?? 0 }}</h2>
                    <span class="badge bg-info">{{ $poIncrease ?? 0 }}% dari bulan lalu</span>
                  </div>
                </div>
              </div>
        
              <!-- Complaint Summary Card -->
              <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card w-100">
                  <div class="card-body">
                    <div class="d-flex justify-content-between mb-4">
                      <h5 class="card-title fw-semibold">Total Keluhan (Complaint)</h5>
                    </div>
                    <h2 class="fs-8">{{ $totalComplaint ?? 0 }}</h2>
                    <span class="badge bg-danger">{{ $complaintIncrease ?? 0 }}% dari bulan lalu</span>
                  </div>
                </div>
              </div>
            </div>
        
            <!-- Grafik dan Statistik -->
            <div class="row mt-4">
              <div class="col-lg-8">
                <div class="card w-100">
                  <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Statistik RFQ dan Purchase Order</h5>
                    <canvas id="rfq-po-chart"></canvas>
                  </div>
                </div>
              </div>
        
              <div class="col-lg-4">
                <div class="card w-100">
                  <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Ringkasan Keluhan Terbaru</h5>
                    <ul class="list-group">
                      @foreach ($recentComplaints as $complaint)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                          {{ $complaint->judul }}
                          <span class="badge bg-warning">{{ $complaint->status }}</span>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </div>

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

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('rfq-po-chart').getContext('2d');
  const rfqPoChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: @json($chartMonths),
      datasets: [
        {
          label: 'RFQ',
          data: @json($rfqData),
          borderColor: 'rgb(75, 192, 192)',
          tension: 0.1
        },
        {
          label: 'Purchase Order',
          data: @json($poData),
          borderColor: 'rgb(255, 99, 132)',
          tension: 0.1
        }
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } }
    }
  });
</script>


</html>
