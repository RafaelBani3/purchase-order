<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PCI - PORTAL VENDOR</title>
  <link rel="shortcut icon" type="image/png" href="/AssetVendor/images/logos/favicon.png" />
  <link rel="stylesheet" href="/AssetVendor/css/styles.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                        {{-- TABLE COMPLAINT --}}
                        <div class="card mt-5">
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <h4 class="font-weight-bold text-primary">Purchase Order Complaint Confirmation</h4>
                            </div>
    
                            <div class="table-responsive mt-4">
                                <table class="table align-items-center table-flush" id="complaintLogsTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-center">Complaint ID</th>
                                            <th class="text-center">PO Code</th>
                                            <th class="text-center">Complaint Date</th>
                                            <th class="text-center">Complaint Description</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($complaintLogs as $complaint)
                                            <tr>
                                                <td class="text-center">{{ $complaint->Kode_Complaint_Log }}</td>
                                                <td class="text-center">{{ $complaint->Kode_PO }}</td>
                                                <td class="text-center">{{ \Carbon\Carbon::parse($complaint->Tanggal_Keluhan)->format('d-m-Y') }}</td>
                                                <td class="text-center">{{ $complaint->Keluhan }}</td>
                                                <td class="text-center">
                                                   <!-- Display status with badge -->
                                                    <span class="badge 
                                                    {{ $complaint->Status_Keluhan == 'Menunggu Tindakan' ? 'bg-info' : 
                                                    ($complaint->Status_Keluhan == 'Selesai' ? 'bg-success' : 
                                                    ($complaint->Status_Keluhan == 'Dalam Proses' ? 'bg-warning' : 'bg-secondary')) }}">
                                                    {{ $complaint->Status_Keluhan }}
                                                    </span>

                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('Vendor.DetailComplaint', ['Kode_Complaint' => $complaint->Kode_Complaint_Log]) }}" class="btn btn-danger btn-sm text-white">
                                                        <i class="fas fa-info-circle"></i> View Details
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No Complaints Available</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                
                            </div>
    
                            {{-- Custom Pagination for Complaints --}}
                            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                <div>
                                    Showing <span id="showingFromComplaints">{{ $complaintLogs->firstItem() }}</span> to 
                                    <span id="showingToComplaints">{{ $complaintLogs->lastItem() }}</span> of 
                                    <span id="totalEntriesComplaints">{{ $complaintLogs->total() }}</span> entries
                                </div>
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination pagination-sm mb-0">
                                        <li class="page-item @if($complaintLogs->onFirstPage()) disabled @endif">
                                            <a class="page-link" href="{{ $complaintLogs->previousPageUrl() }}" aria-label="Previous">
                                                <i class="fa fa-angle-left"></i>
                                            </a>
                                        </li>
                                        @foreach ($complaintLogs->getUrlRange(1, $complaintLogs->lastPage()) as $page => $url)
                                            <li class="page-item @if ($page == $complaintLogs->currentPage()) active @endif">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endforeach
                                        <li class="page-item @if(!$complaintLogs->hasMorePages()) disabled @endif">
                                            <a class="page-link" href="{{ $complaintLogs->nextPageUrl() }}" aria-label="Next">
                                                <i class="fa fa-angle-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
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

</html>
