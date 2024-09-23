<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />

    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="../assets/css/backende209.css?v=1.0.0">



    <!-- Viewer Plugin -->
    {{-- <link rel="stylesheet" href="../assets/vendor/doc-viewer/include/pdf/pdf.viewer.css"> --}}


    <!-- Custom Styles -->
    <style>
        body {
            background-color: #152440;
        }

    </style>
</head>
<body>
    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
        </div>
    </div>
    <!-- loader END -->


    <div class="wrapper">
        <section class="login-content">
            <div class="container h-100">
                <div class="row justify-content-center align-items-center height-self-center">
                    <div class="col-md-5 col-sm-12 col-12 align-self-center">
                        <div class="sign-user_card" style = "border: 2px solid white;">

                            <img src="https://www.greentickhr.com/assets/img/logo.svg" class="mb-3 img-fluid rounded-normal light-logo logo" alt="logo">
                            <p style="color: white;">Admin Panel</p>
                            @if (session('error'))
                            <div class="alert alert-info" role="alert">
                                <div class="iq-alert-icon">
                                   <i class="ri-information-line"></i>
                                </div>
                                <div class="iq-alert-text">{{ session('error') }}</div>
                            </div>
                            @endif

                            <h3 class="mb-3" style="color: white;">Sign In</h3>


                            <form action="{{ url('/login') }}" method="POST">
                                @csrf <!-- CSRF token for security -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="floating-label form-group">
                                            <input class="floating-input form-control" name="email" type="email" placeholder=" " required>
                                            <label>Email</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="floating-label form-group">
                                            <input class="floating-input form-control" name="password" type="password" placeholder=" " required>
                                            <label>Password</label>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Sign In</button>
                            </form>


                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Backend Bundle JavaScript -->
    <script src="../assets/js/backend-bundle.min.js"></script>
    <!-- Chart Custom JavaScript -->
    <script src="../assets/js/customizer.js" defer></script>
    <script src="../assets/js/chart-custom.js" defer></script>
    <!--PDF-->
   
    <script src="../assets/js/app.js" defer></script>
    <script src="../assets/js/doc-viewer.js" defer></script>
</body>
</html>
