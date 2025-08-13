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
                <a href="{{ route('Vendor.Dashboard') }}" class="text-nowrap logo-img">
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
                    <!-- RFQ Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="mt-3 mb-0">Data Request For Quotation</h4>

                                    <!-- Filter Section -->
                                    <div class="d-flex gap-3">
                                        <!-- Filter Dropdown for Status -->
                                        <div>
                                            <select id="statusFilter" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option value="Pending">Pending</option>
                                                <option value="Accepted">Accepted</option>
                                                <option value="Rejected">Rejected</option>
                                            </select>
                                        </div>

                                        <!-- Filter Dropdown for Date -->
                                        <div>
                                            <select id="dateFilter" class="form-select">
                                                <option value="">Semua Tanggal</option>
                                                <option value="01">Januari</option>
                                                <option value="02">Februari</option>
                                                <option value="03">Maret</option>
                                                <option value="04">April</option>
                                                <option value="05">Mei</option>
                                                <option value="06">Juni</option>
                                                <option value="07">Juli</option>
                                                <option value="08">Agustus</option>
                                                <option value="09">September</option>
                                                <option value="10">Oktober</option>
                                                <option value="11">November</option>
                                                <option value="12">Desember</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered mb-0">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th class="text-center" style="width: 170px">Kode RFQ</th>
                                                    <th class="text-center">Status RFQ</th>
                                                    <th class="text-center">Detail Barang</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($rfqs as $index => $rfq)
                                                    <tr>
                                                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                                                        <td class="text-center align-middle">{{ $rfq->Kode_RFQ }}</td>
                                                        @php
                                                            $vendorStatus = $rfq->vendors->firstWhere('Kode_Vendor', $vendorSession['Kode_Vendor']);
                                                        @endphp

                                                        <td class="text-center align-middle">
                                                            @if ($vendorStatus)
                                                                <span class="badge text-white
                                                                    {{ $vendorStatus->Status_RFQ_Vendor == 'Pending' ? 'bg-warning text-dark' : 
                                                                    ($vendorStatus->Status_RFQ_Vendor == 'Accepted' ? 'bg-success' : 'bg-danger') }}">
                                                                    {{ $vendorStatus->Status_RFQ_Vendor }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">Waiting for Offer</span>
                                                            @endif
                                                        </td>
                                                        <td class="align-middle">
                                                            <table class="table table-sm table-bordered mb-0">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="text-center align-middle">Nama Barang</th>
                                                                        <th class="text-center align-middle">Jumlah</th>
                                                                        <th class="text-center align-middle">Satuan</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($rfq->details as $detail)
                                                                        <tr>
                                                                            <td class="align-middle" style="width: max-content;">{{ $detail->Nama_Barang }}</td>
                                                                            <td class="text-center align-middle">{{ $detail->Jumlah_Barang }}</td>
                                                                            <td class="text-center align-middle">{{ $detail->Satuan }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <a href="{{ route('Vendor.DetailRFQ', $rfq->Kode_RFQ) }}" class="btn btn-primary btn-sm">
                                                                Detail
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center align-middle">Tidak ada data RFQ</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Custom Pagination -->
                                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                        <div>
                                            Showing <span id="showingFrom">{{ $rfqs->firstItem() }}</span> to 
                                            <span id="showingTo">{{ $rfqs->lastItem() }}</span> of 
                                            <span id="totalEntries">{{ $rfqs->total() }}</span> entries
                                        </div>
                                        <nav aria-label="Page navigation example">
                                            <ul class="pagination pagination-sm mb-0">
                                                <!-- Previous Button -->
                                                <li class="page-item @if($rfqs->onFirstPage()) disabled @endif">
                                                    <a class="page-link" href="{{ $rfqs->previousPageUrl() }}" aria-label="Previous">
                                                        <i class="fa fa-angle-left"></i>
                                                    </a>
                                                </li>
                                                <!-- Page Numbers -->
                                                @foreach ($rfqs->getUrlRange(1, $rfqs->lastPage()) as $page => $url)
                                                    <li class="page-item @if ($page == $rfqs->currentPage()) active @endif">
                                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                    </li>
                                                @endforeach
                                                <!-- Next Button -->
                                                <li class="page-item @if(!$rfqs->hasMorePages()) disabled @endif">
                                                    <a class="page-link" href="{{ $rfqs->nextPageUrl() }}" aria-label="Next">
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
                    <!-- END RFQ Table -->

                    {{-- TABLE PO --}}
                    <div class="row justify-content-center">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="mt-2">Purchase Order Data</h4>
                                    <div class="d-flex gap-3">
                                        <!-- Status Filter Dropdown -->
                                        <div>
                                            <select id="statusFilterPO" class="form-select" aria-label="Status Filter">
                                                <option value="">All Status</option>
                                                <option value="DiProses">In Progress</option>
                                                <option value="Selesai">Completed</option>
                                                <option value="Dibatalkan">Cancelled</option>
                                            </select>
                                        </div>

                                        <!-- Date Filter Dropdown -->
                                        <div>
                                            <select id="dateFilterPO" class="form-select" aria-label="Date Filter">
                                                <option value="">All Dates</option>
                                                <option value="01">January</option>
                                                <option value="02">February</option>
                                                <option value="03">March</option>
                                                <option value="04">April</option>
                                                <option value="05">May</option>
                                                <option value="06">June</option>
                                                <option value="07">July</option>
                                                <option value="08">August</option>
                                                <option value="09">September</option>
                                                <option value="10">October</option>
                                                <option value="11">November</option>
                                                <option value="12">December</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="poTable">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>PO Code</th>
                                                    <th>Grand Total</th>
                                                    <th>PO Status</th>
                                                    <th>Item Details</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $approvedPOs = $purchaseOrders->filter(function ($po) use ($vendorSession) {
                                                        return $po->Kode_Vendor === $vendorSession['Kode_Vendor'];
                                                    });
                                                @endphp

                                                @forelse($approvedPOs as $index => $po)
                                                    <tr class="po-row" data-status="{{ $po->Status_PO }}">
                                                        <td>{{ $index + 1 }}</td>
                                                        <td><strong>{{ $po->Kode_PO }}</strong></td>
                                                        <td>Rp {{ number_format($po->Grand_Total, 0, ',', '.') }}</td>
                                                        <td>
                                                            <span class="badge bg-success">{{ $po->Status_PO }}</span>
                                                        </td>
                                                        <td>
                                                            <ul class="list-unstyled">
                                                                @foreach($po->details as $detail)
                                                                    <li>
                                                                        <i class="bi bi-box"></i> {{ $detail->Nama_Barang }} 
                                                                        ({{ $detail->Jumlah_Barang }} unit) - 
                                                                        Rp {{ number_format($detail->Total_Harga, 0, ',', '.') }}
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('Vendor.DetailPO', ['kode_po' => $po->Kode_PO]) }}" class="btn btn-primary btn-sm">
                                                                <i class="bi bi-eye"></i> Detail
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center">No Purchase Orders Available</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Custom Pagination -->
                                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                    <div>
                                        Showing <span id="showingFrom">{{ $purchaseOrders->firstItem() }}</span> to 
                                        <span id="showingTo">{{ $purchaseOrders->lastItem() }}</span> of 
                                        <span id="totalEntries">{{ $purchaseOrders->total() }}</span> entries
                                    </div>
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination pagination-sm mb-0">
                                            <!-- Previous Button -->
                                            <li class="page-item @if($purchaseOrders->onFirstPage()) disabled @endif">
                                                <a class="page-link" href="{{ $purchaseOrders->previousPageUrl() }}" aria-label="Previous">
                                                    <i class="fa fa-angle-left"></i>
                                                </a>
                                            </li>

                                            <!-- Page Numbers -->
                                            @foreach ($purchaseOrders->getUrlRange(1, $purchaseOrders->lastPage()) as $page => $url)
                                                <li class="page-item @if ($page == $purchaseOrders->currentPage()) active @endif">
                                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                </li>
                                            @endforeach

                                            <!-- Next Button -->
                                            <li class="page-item @if(!$purchaseOrders->hasMorePages()) disabled @endif">
                                                <a class="page-link" href="{{ $purchaseOrders->nextPageUrl() }}" aria-label="Next">
                                                    <i class="fa fa-angle-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                    

                    {{-- END TABLE PO --}}
                </div>
            </div>
        </div>
    </div>

    {{-- filter table orders --}}
    <script>
        document.getElementById('statusFilter').addEventListener('change', function() {
            let selectedStatus = this.value;
            document.querySelectorAll('.po-row').forEach(row => {
                if (!selectedStatus || row.dataset.status === selectedStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>

    {{-- Filter Table PO --}}
    <script>
        document.getElementById('statusFilterPO').addEventListener('change', function() {
            filterTable();
        });

        document.getElementById('dateFilterPO').addEventListener('change', function() {
            filterTable();
        });

        function filterTable() {
            let status = document.getElementById('statusFilterPO').value;
            let date = document.getElementById('dateFilterPO').value;
            let rows = document.querySelectorAll('#poTable tbody tr');

            rows.forEach(row => {
                let rowStatus = row.getAttribute('data-status');
                let rowDate = row.querySelector('td:nth-child(2)').innerText;

                let statusMatch = status ? rowStatus === status : true;
                let dateMatch = date ? rowDate.includes(date) : true;

                if (statusMatch && dateMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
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
