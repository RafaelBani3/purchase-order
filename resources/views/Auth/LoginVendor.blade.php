<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('AuthAsset/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('AuthAsset/img/favicon.png') }}">

  <title> Login Portal Vendor</title>

  <!-- Fonts and icons -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  {{-- CSS POP UP --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset('AuthAsset/css/argon-dashboard.css?v=2.1.0') }}" rel="stylesheet" />


</head>

<body class="">
    <main class="main-content mt-0">
        <section>
            <div class="page-header min-vh-100 position-relative" style="background-image: url('../AuthAsset/img/background.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="mask bg-gradient-dark opacity-6 position-absolute top-0 start-0 end-0 bottom-0"></div>
    
                <div class="container h-100 d-flex align-items-center justify-content-center">
                    <div class="row w-100 justify-content-center">
                        <!-- Bagian Form Login -->
                        <div class="col-xl-5 col-lg-6 col-md-7">
                            <div class="card card-plain shadow-lg p-4 mb-5 bg-white rounded">
                                <!-- Header -->
                                <div class="card-header pb-0 text-start">
                                    <h3 class="text-primary text-gradient text-center">PCI - Portal Vendor</h3>
                                    <h4 class="font-weight-bolder text-center">Login</h4>
                                    <p class="mb-0 text-center text-muted">Enter your email and password to login</p>
                                </div>
    
                                <!-- Form Login -->
                                <div class="card-body">
                                    <form action="{{ route('Login.Vendor') }}" method="POST">
                                        @csrf 
                                        <div class="mb-3">
                                            <input type="email" class="form-control form-control-lg" name="email" placeholder="Your Email" aria-label="Email" required>
                                        </div>
                                        <div class="mb-3">
                                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" aria-label="Password" required>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-lg w-100 mt-4 mb-3">
                                                Login
                                            </button>
                                        </div>
                                    </form>
                                </div>
    
                                <!-- Footer -->
                                <div class="card-footer text-center pt-0">
                                    <p class="mb-2 text-sm mx-auto text-muted">
                                        Welcome to PCI Vendor Portal, Your Trusted Procurement Platform.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <!--   Core JS Files   -->
    <script src="{{ asset('AuthAsset/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('AuthAsset/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('AuthAsset/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('AuthAsset/js/plugins/smooth-scrollbar.min.js') }}"></script>
    
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
        damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>

    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('AuthAsset/js/argon-dashboard.min.js?v=2.1.0') }}"></script>

    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000 
        });
    </script>
    @endif

</body>
</html>