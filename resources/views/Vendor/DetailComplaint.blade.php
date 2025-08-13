<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PCI - PORTAL VENDOR</title>
    <link rel="shortcut icon" type="image/png" href="/AssetVendor/images/logos/favicon.png" />
    <link rel="stylesheet" href="/AssetVendor/css/styles.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
       {{-- CSS POP UP --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

    /* Breadcrumbs */
    .breadcrumb {
        background-color: #106faf;  /* Subtle light background */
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
                    <h2>Detail Complaint Orders</h2>
                
                    {{-- Pages --}}
                    <div class="container-breadcrumb">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">Detail Complaint Orders</li>
                            </ol>
                        </nav>
                    </div>
                
                    <a href="{{ route('Vendor.Complaint') }}" class="btn btn-primary mb-4">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>

                    
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h4 class="font-weight-bold">Complaint Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <h5 class="text-muted">Complaint Information</h5>
                                    <p><strong>Complaint Code:</strong> {{ $complaint->Kode_Complaint_Log }}</p>
                                    <p><strong>PO Code:</strong> {{ $complaint->Kode_PO }}</p>
                                    <p><strong>Complaint Type:</strong> {{ $complaint->Tipe_Keluhan }}</p>
                                    <p><strong>Description:</strong> {{ $complaint->Keluhan }}</p>
                                </div>
                    
                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <h5 class="text-muted">Additional Information</h5>
                                    <p><strong>Status:</strong> 
                                        <span class="badge 
                                            {{
                                                $complaint->Status_Keluhan == 'Menunggu Tindakan' ? 'badge-warning' :
                                                ($complaint->Status_Keluhan == 'Dalam Proses' ? 'badge-info' : 'badge-success')
                                            }}">
                                            {{ $complaint->Status_Keluhan }}
                                        </span>
                                    </p>
                                    <p><strong>Follow-Up:</strong> 
                                        {{ $complaint->Tindak_Lanjut ?? 'No follow-up provided.' }}
                                    </p>
                                    <p><strong>Submitted On:</strong> 
                                        {{ \Carbon\Carbon::parse($complaint->Tanggal_Keluhan)->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            <hr>
                            <!-- Evidence Section -->
                            <div class="mt-3">
                                <h5 class="text-muted">Evidence</h5>
                                @if ($complaint->Bukti) <!-- Assuming you have $complaint instead of $log -->
                                    @php
                                        $buktiFiles = json_decode($complaint->Bukti, true); // Decode the JSON array
                                    @endphp
                                    @foreach ($buktiFiles as $bukti)
                                        @php
                                            $fileExtension = pathinfo($bukti, PATHINFO_EXTENSION); // Get the file extension
                                        @endphp
                                        @if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'svg'])) <!-- For image files -->
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#fileModal" data-src="{{ asset($bukti) }}" data-type="image">
                                                <img src="{{ asset($bukti) }}" alt="Evidence" class="img-thumbnail" style="max-width: 50px; cursor: pointer;">
                                            </a>
                                        @elseif (in_array($fileExtension, ['mp4', 'mov', 'avi', 'mkv'])) <!-- For video files -->
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#fileModal" data-src="{{ asset($bukti) }}" data-type="video">
                                                <img src="{{ asset('icon/video-file.svg') }}" alt="Video Evidence" class="img-fluid" style="max-width: 50px; cursor: pointer;">
                                            </a>
                                        @else <!-- For document files -->
                                            <a href="{{ asset($bukti) }}" target="_blank">
                                                <img src="{{ asset('icon/file-download.svg') }}" alt="File Bukti" class="img-fluid" style="max-width: 50px; cursor: pointer;">
                                            </a>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-danger">No evidence available.</span> <!-- Fallback when no evidence is available -->
                                @endif
                            </div>
                            
                            
                            </div>
                        </div>
                        <!-- Footer with Action -->
                        <div class="card-footer text-right">
                            @if($complaint->Status_Keluhan == 'Menunggu Tindakan')
                                <a href="#" 
                                    class="btn btn-success btn-lg text-white btn-accept" 
                                    data-url="{{ route('Admin.AcceptComplaint', ['kode_po' => $complaint->Kode_PO]) }}">
                                    <i class="fas fa-check"></i> Accept
                                </a>
                            @endif
                        </div>

                            {{-- <a href="#" 
                                class="btn btn-danger btn-sm text-white btn-reject" 
                                data-url="{{ route('Admin.RejectComplaint', ['kode_po' => $complaint->Kode_PO]) }}">
                                <i class="fas fa-times"></i> Reject
                            </a> --}}

                    </div>
                
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for displaying image/video/document -->
    <div class="modal fade" id="fileModal" tabindex="-1" aria-labelledby="fileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fileModalLabel">Evidence</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Content will be dynamically inserted here -->
                    <div id="fileContent"></div>
                </div>
            </div>
        </div>
    </div>

<script>
    // Event listener for modal opening
    document.addEventListener('DOMContentLoaded', function () {
        $('#fileModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var src = button.data('src'); // Extract the file source
            var type = button.data('type'); // Extract the file type (image, video, document)

            var fileContent = document.getElementById('fileContent');

            // Check file type and load accordingly
            if (type === 'image') {
                // Display image in modal
                fileContent.innerHTML = `<img src="${src}" alt="Evidence" class="img-fluid">`;
            } else if (type === 'video') {
                // Display video in modal
                fileContent.innerHTML = `<video controls class="w-100"><source src="${src}" type="video/mp4">Your browser does not support the video tag.</video>`;
            } else {
                // Display document link
                fileContent.innerHTML = `<a href="${src}" target="_blank">Download Document</a>`;
            }
        });
    });
</script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Accept Button
            document.querySelectorAll('.btn-accept').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = this.getAttribute('data-url');
    
                    Swal.fire({
                        title: 'Accept Complaint?',
                        text: "Once you confirm, the status will change to 'In Process' and cannot be changed.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Proceed',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Enter Follow-Up Form',
                                input: 'textarea',
                                inputLabel: 'Vendor Follow-Up',
                                inputPlaceholder: 'Enter follow-up plan...',
                                inputAttributes: {
                                    'aria-label': 'Enter follow-up plan'
                                },
                                showCancelButton: true,
                                confirmButtonText: 'Submit',
                                cancelButtonText: 'Cancel'
                            }).then((result) => {
                                if (result.value) {
                                    // Send follow-up data to the server using fetch
                                    fetch(url, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: JSON.stringify({ tindak_lanjut: result.value })
                                    }).then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            Swal.fire(
                                                'Success!',
                                                'Complaint accepted and follow-up saved.',
                                                'success'
                                            ).then(() => {
                                                window.location.href = "{{ route('Vendor.Complaint') }}"; // Redirect to complaints page
                                            });
                                        } else {
                                            Swal.fire(
                                                'Failed!',
                                                'There was an error saving the data.',
                                                'error'
                                            );
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            });
    
            // Reject Button
            document.querySelectorAll('.btn-reject').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = this.getAttribute('data-url');
    
                    Swal.fire({
                        title: 'Reject Complaint?',
                        text: "The complaint will be rejected and you cannot go back!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Reject',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Send rejection request to server
                            fetch(url, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            }).then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire(
                                        'Rejected!',
                                        'Complaint has been rejected.',
                                        'success'
                                    ).then(() => {
                                        window.location.reload(); // Refresh the page
                                    });
                                } else {
                                    Swal.fire(
                                        'Failed!',
                                        'There was an error rejecting the complaint.',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                });
            });
        });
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
