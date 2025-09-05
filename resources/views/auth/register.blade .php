<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="https://templates.iqonic.design/cloudbox/html/assets/images/favicon.ico" />

    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="../assets/css/backende209.css?v=1.0.0">

    <link rel="stylesheet" href="../assets/vendor/%40fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendor/remixicon/fonts/remixicon.css">

    <!-- Viewer Plugin -->
    {{-- <link rel="stylesheet" href="../assets/vendor/doc-viewer/include/pdf/pdf.viewer.css"> --}}
    @vite([
        '../assets/vendor/doc-viewer/include/PPTXjs/css/pptxjs.css',
        '../assets/vendor/doc-viewer/include/PPTXjs/css/nv.d3.min.css',
        '../assets/vendor/doc-viewer/include/SheetJS/handsontable.full.min.css',
        '../assets/vendor/doc-viewer/include/verySimpleImageViewer/css/jquery.verySimpleImageViewer.css',
        '../assets/vendor/doc-viewer/include/officeToHtml/officeToHtml.css',
        '../assets/vendor/doc-viewer/include/pdf/pdf.viewer.css'
    ])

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
                            <img src="assets/img/logo.svg" class="mb-3 img-fluid rounded-normal light-logo logo" alt="logo">
                            <p style="color: white;">Admin Panel</p>
                            <h3 class="mb-3" style="color: white;">Sign In</h3>

                            <form action="{{ route('register') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="reg_username" type="text" name="username" placeholder="User Name">
                                            <label for="reg_username">User Name</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="reg_email" type="email" name="email" placeholder="Email">
                                            <label for="reg_email">Email</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="reg_password" type="password" name="password" placeholder="Password">
                                            <label for="reg_password">Password</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="reg_password_confirm" type="password" name="confirm_password" placeholder="Confirm Password">
                                            <label for="reg_password_confirm">Confirm Password</label>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Register</button>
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
    <script src="../assets/vendor/doc-viewer/include/pdf/pdf.js"></script>
    <!--Docs-->
    <script src="../assets/vendor/doc-viewer/include/docx/jszip-utils.js"></script>
    <script src="../assets/vendor/doc-viewer/include/docx/mammoth.browser.min.js"></script>
    <!--PPTX-->
    <script src="../assets/vendor/doc-viewer/include/PPTXjs/js/filereader.js"></script>
    <script src="../assets/vendor/doc-viewer/include/PPTXjs/js/d3.min.js"></script>
    <script src="../assets/vendor/doc-viewer/include/PPTXjs/js/nv.d3.min.js"></script>
    <script src="../assets/vendor/doc-viewer/include/PPTXjs/js/pptxjs.js"></script>
    <script src="../assets/vendor/doc-viewer/include/PPTXjs/js/divs2slides.js"></script>
    <!--All Spreadsheet -->
    <script src="../assets/vendor/doc-viewer/include/SheetJS/handsontable.full.min.js"></script>
    <script src="../assets/vendor/doc-viewer/include/SheetJS/xlsx.full.min.js"></script>
    <!--Image viewer-->
    <script src="../assets/vendor/doc-viewer/include/verySimpleImageViewer/js/jquery.verySimpleImageViewer.js"></script>
    <!--officeToHtml-->
    <script src="../assets/vendor/doc-viewer/include/officeToHtml/officeToHtml.js"></script>
    <!-- app JavaScript -->
    <script src="../assets/js/app.js" defer></script>
    <script src="../assets/js/doc-viewer.js" defer></script>
</body>
</html>
