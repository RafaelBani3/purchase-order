<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>PCI Procurement - Dashboard Manager</title>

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

    {{-- CSS POP UP --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                            <a class="dropdown-item" href="{{ route('Manager.ProfilePage') }}">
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
                        <a class="nav-link" href="{{ route('Manager.dashboard') }}">
                            <i class="mdi mdi-view-dashboard menu-icon"></i>

                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                    
                    {{-- Purchase Request Button --}}
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                            <i class="mdi mdi-clipboard-check menu-icon"></i>
                            <span class="menu-title">Procurement<br>Approval</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse" id="ui-basic">
                            <ul class="nav flex-column sub-menu">
                                <li class="nav-item"> 
                                    <a class="nav-link" href="{{ route('Manager.PRApprovalPage') }}">
                                        PR Approval
                                    </a>
                                </li>   

                                <li class="nav-item"> 
                                    <a class="nav-link" href="{{ route('Manager.POApprovalPage') }}">
                                        PO Approval
                                    </a>
                                </li>  

                                <li class="nav-item"> 
                                    <a class="nav-link" href="{{ route('Manager.Asset') }}">
                                        Asset Disposal Approval
                                    </a>
                                </li> 
                        </div>
                    </li>

                    {{-- Laporan PO Button --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('Manager.LaporanPO') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/file-text-2.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Laporan</br>Purchase Orders</span>
                        </a>
                    </li>

                    {{-- Employee Management Button --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('Manager.DataKaryawan') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/users.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Employee</br>Management</span>
                        </a>
                    </li>
    
                    {{-- Employee Management Button --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('Manager.DataKaryawan') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/users.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Employee</br>Management</span>
                        </a>
                    </li>

                    {{-- Vendor Management Button --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('Manager.VendorPage') }}">
                            <img style="margin-right: 1rem" src="{{ asset('icon/office-3.svg') }}" width="20px" height="20px">
                            <span class="menu-title">Vendor</br>Management</span>
                        </a>
                    </li>

                </ul>
            </nav>

            {{-- CONTENT SECTION --}}
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="container-fluid">
                
                        <!-- Budget Input Card -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4 class="card-title">Input Anggaran Perbulan</h4>
                            </div>
                            <div class="card-body">
                                <form id="budgetForm">
                                    @csrf
                
                                    <div class="form-group">
                                        <label for="Department">Department</label>
                                        <div class="input-group">
                                            <select class="form-control" id="Department" name="Department">
                                                <option value="Human Resource">Human Resources</option>
                                                <option value="Accounting">Accounting</option>
                                                <option value="IT">Information Technology</option>
                                                <option value="Trading">Trading</option>
                                                <option value="Operations">Operations</option>
                                                <option value="HealthSafety">Health and Safety</option>
                                                <option value="Environmental">Environmental</option>
                                                <option value="Engineering">Engineering</option>
                                                <option value="Geology">Geology</option>
                                                <option value="Maintenance">Maintenance</option>
                                                <option value="TaxLegal">Tax and Legal</option>
                                            </select>
                                        </div>
                                    </div>
                
                                    <div class="form-group">
                                        <label for="Budget_Amount">Jumlah Anggaran (Rp)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="text" class="form-control" id="Budget_Amount" required>
                                            <input type="hidden" id="Budget_Amount_Hidden" name="Budget_Amount">
                                        </div>
                                    </div>
                
                                    <button type="submit" class="btn btn-primary">Simpan Anggaran</button>
                                </form>
                            </div>
                        </div>
                
                        <hr>
                
                        <!-- Budget Table Card -->
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Anggaran yang Telah Digunakan Per Departemen</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Kode Budget Departemen</th>
                                                <th>Departemen</th>
                                                <th>Jumlah Anggaran (Rp)</th>
                                                <th>Anggaran Digunakan (Rp)</th>
                                                <th>Sisa Anggaran (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($budgets as $budget)
                                            <tr>
                                                <td>{{ $budget->Kode_Budget_Departement }}</td>
                                                <td>{{ $budget->Departement }}</td>
                                                <td>{{ number_format($budget->Budget_Amount, 0, ',', '.') }}</td>
                                                <td>{{ number_format($budget->Used_Amount, 0, ',', '.') }}</td>
                                                <td>{{ number_format($budget->Budget_Amount - $budget->Used_Amount, 0, ',', '.') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Custom Pagination -->
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <div class="text-muted">
                                        Showing <strong>{{ $budgets->firstItem() }}</strong> - <strong>{{ $budgets->lastItem() }}</strong> of <strong>{{ $budgets->total() }}</strong> entries
                                    </div>
                                    <nav>
                                        <ul class="pagination mb-0">
                                            <!-- Previous Button -->
                                            <li class="page-item @if($budgets->onFirstPage()) disabled @endif">
                                                <a class="page-link" href="{{ $budgets->previousPageUrl() }}" aria-label="Previous">
                                                    <i class="fa fa-angle-left"></i>
                                                </a>
                                            </li>

                                            <!-- Page Numbers -->
                                            @foreach($budgets->getUrlRange(1, $budgets->lastPage()) as $page => $url)
                                                <li class="page-item @if($page == $budgets->currentPage()) active @endif">
                                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                </li>
                                            @endforeach

                                            <!-- Next Button -->
                                            <li class="page-item @if(!$budgets->hasMorePages()) disabled @endif">
                                                <a class="page-link" href="{{ $budgets->nextPageUrl() }}" aria-label="Next">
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
            {{-- END CONTENT --}}



        </div>
    </div>

    <script>
       document.getElementById('Budget_Amount').addEventListener('input', function (e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        e.target.value = new Intl.NumberFormat('id-ID').format(value);
        document.getElementById('Budget_Amount_Hidden').value = value;
    });

    document.getElementById('budgetForm').addEventListener('submit', function (event) {
        event.preventDefault();

        let department = document.getElementById('Department').value;
        let budgetAmount = document.getElementById('Budget_Amount_Hidden').value;

        fetch("{{ route('Manager.SimpanBudget') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ Department: department, Budget_Amount: budgetAmount })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'exists') {
                Swal.fire({
                    title: 'Konfirmasi',
                    text: data.message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Update',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch("{{ route('Manager.SimpanBudget') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ Department: department, Budget_Amount: budgetAmount, update: true })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'updated') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Budget berhasil diperbarui!',
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'OK'
                                }).then(() => location.reload());
                            }
                        });
                    }
                });
            } else if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat menghubungkan ke server.',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        });
    });
    </script>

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="{{ asset('Asset/js/jquery.cookie.js') }}"></script>
    <script src="{{ asset('Asset/js/dashboard.js') }}"></script>
    <!-- <script src="assets/js/Chart.roundedBarCharts.js"></script> -->
    <!-- End custom js for this page-->
  </body>
</html>