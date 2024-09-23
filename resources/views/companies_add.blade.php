<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="https://templates.iqonic.design/cloudbox/html/assets/images/favicon.ico" />

    <!-- Stylesheets -->
    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="../assets/css/backend.css?v=1.0.0">
    <link rel="stylesheet" href="../assets/vendor/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendor/remixicon/fonts/remixicon.css">

    <!-- Viewer Plugin -->
    <link rel="stylesheet" href="../assets/vendor/doc-viewer/include/pdf/pdf.viewer.css">
    <link rel="stylesheet" href="../assets/vendor/doc-viewer/include/PPTXjs/css/pptxjs.css">
    <link rel="stylesheet" href="../assets/vendor/doc-viewer/include/SheetJS/handsontable.full.min.css">
    <link rel="stylesheet" href="../assets/vendor/doc-viewer/include/verySimpleImageViewer/css/jquery.verySimpleImageViewer.css">
    <link rel="stylesheet" href="../assets/vendor/doc-viewer/include/officeToHtml/officeToHtml.css">
</head>

<body>
    <!-- Loader Start -->
    <div id="loading">
        <div id="loading-center"></div>
    </div>
    <!-- Loader END -->

    <!-- Wrapper Start -->
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="iq-sidebar sidebar-default">
            <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
                <a href="index.html" class="header-logo">
                    <img src="https://www.greentickhr.com/assets/img/logo.svg" class="img-fluid rounded-normal light-logo" alt="logo">
                    <img src="https://www.greentickhr.com/assets/img/logo.svg" class="img-fluid rounded-normal darkmode-logo" alt="logo">
                </a>
                <div class="iq-menu-bt-sidebar">
                    <i class="las la-bars wrapper-menu"></i>
                </div>
            </div>
                <div class="data-scrollbar" data-scroll="1">
                    <div class="new-create select-dropdown input-prepend input-append">
                        <div class="btn-group">
                            <div data-toggle="dropdown">
                            <div class="search-query selet-caption"><i class="las la-plus pr-2"></i>Dashboard</div><span class="search-replace"></span>
                            <span class="caret"><!--icon--></span>
                            </div>

                        </div>
                    </div>

                <nav class="iq-sidebar-menu">
                    <ul id="iq-sidebar-toggle" class="iq-menu">


                        <li class="active">
                            <a href="{{route('company')}}">
                                <i class="las la-home iq-arrow-left"></i><span>Companies</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <!-- Sidebar End -->

        <!-- Navbar Start -->
        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <nav class="navbar navbar-expand-lg navbar-light p-0">
                    <div class="iq-navbar-logo d-flex align-items-center justify-content-between">
                        <i class="ri-menu-line wrapper-menu"></i>
                        <a href="index.html" class="header-logo">
                            <img src="../assets/images/logo.png" class="img-fluid rounded-normal light-logo" alt="logo">
                            <img src="../assets/images/logo-white.png" class="img-fluid rounded-normal darkmode-logo" alt="logo">
                        </a>
                    </div>
                    <div class="iq-search-bar">
                        <form>
                            <div class="input-prepend input-append">
                                <input class="search-query text search-input" type="text" placeholder="Search...">
                                <a class="search-link" href="#"><i class="ri-search-line"></i></a>
                            </div>
                        </form>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="change-mode">
                            <div class="custom-control custom-switch custom-control-inline">
                                <input type="checkbox" class="custom-control-input" id="dark-mode">
                                <label class="custom-control-label" for="dark-mode">
                                    <span class="switch-icon-left"><i class="a-left"></i></span>
                                    <span class="switch-icon-right"><i class="a-right"></i></span>
                                </label>
                            </div>
                        </div>
                        <ul class="navbar-nav ml-auto navbar-list align-items-center">
                            <li class="nav-item nav-icon dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="ri-settings-3-line"></i></a>
                                <div class="dropdown-menu">
                                    <div class="card">
                                        <div class="card-body">
                                            <a href="#" class="iq-sub-card"><i class="ri-settings-3-line"></i> Settings</a>
                                            <a href="#" class="iq-sub-card"><i class="ri-keyboard-line"></i> Keyboard Shortcuts</a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item nav-icon dropdown caption-content">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <div class="caption bg-primary line-height">P</div>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="profile-header text-center">
                                                <div class="rounded-circle profile-icon bg-primary">P</div>
                                                <h5><a href="#">Panny Marco</a></h5>
                                                <p>pannymarco@gmail.com</p>
                                                <a href="auth-sign-in.html" class="btn btn-primary">Sign Out</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->

        <!-- Content Start -->

        <div class="content-page">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                           <div class="header-title">
                              <h4 class="card-title"> Add New Company</h4>
                           </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form>
                                    <div class="row">

                                        <div class="form-group col-md-6">
                                            <label for="entity_name">Entity Name:</label>
                                            <input type="text" class="form-control" id="entity_name" placeholder="Entity Name">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="reg_office">Registered Office Address:</label>
                                            <input type="text" class="form-control" id="reg_office" placeholder="Registered Office Address">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="branch_name">Branch Name:</label>
                                            <input type="text" class="form-control" id="branch_name" placeholder="Branch Name">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="branch_code">Branch Code:</label>
                                            <input type="text" class="form-control" id="branch_code" placeholder="Branch Code">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="branch_state">Branch State:</label>
                                            <input type="text" class="form-control" id="branch_state" placeholder="Branch State">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="branch_addr">Branch Address:</label>
                                            <input type="text" class="form-control" id="branch_addr" placeholder="Branch Address">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="branch_password">Branch Password:</label>
                                            <input type="password" class="form-control" id="branch_password" placeholder="Branch Password">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="num_states">Number of States:</label>
                                            <input type="number" class="form-control" id="num_states" placeholder="Number of States">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="num_branches">Number of Branch Offices:</label>
                                            <input type="number" class="form-control" id="num_branches" placeholder="Number of Branch Offices">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="gst_number">GST Number:</label>
                                            <input type="text" class="form-control" id="gst_number" placeholder="GST Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="pf_code">PF Code Number:</label>
                                            <input type="text" class="form-control" id="pf_code" placeholder="PF Code Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="pan">PAN:</label>
                                            <input type="text" class="form-control" id="pan" placeholder="PAN">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="lin">LIN #:</label>
                                            <input type="text" class="form-control" id="lin" placeholder="LIN">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="tan">TAN:</label>
                                            <input type="text" class="form-control" id="tan" placeholder="TAN">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="coi_date">COI Date:</label>
                                            <input type="date" class="form-control" id="coi_date">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="agreement_date">Agreement Effective Date:</label>
                                            <input type="date" class="form-control" id="agreement_date">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="type">Type:</label>
                                            <input type="text" class="form-control" id="type" placeholder="Type">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="category">Category:</label>
                                            <input type="text" class="form-control" id="category" placeholder="Category">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="num_employees">No. of Employees:</label>
                                            <input type="number" class="form-control" id="num_employees" placeholder="No. of Employees">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="num_contractors">Number of Contractors:</label>
                                            <input type="number" class="form-control" id="num_contractors" placeholder="Number of Contractors">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="num_contract_employees">Number of Contract Employees:</label>
                                            <input type="number" class="form-control" id="num_contract_employees" placeholder="Number of Contract Employees">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="nature_of_work">Nature of Work:</label>
                                            <input type="text" class="form-control" id="nature_of_work" placeholder="Nature of Work">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="director_name">Director Name:</label>
                                            <input type="text" class="form-control" id="director_name" placeholder="Director Name">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
         </div>


        <!-- Content End -->

        <!-- Footer Start -->
        <footer class="iq-footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6">
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item"><a href="privacy-policy.html">Privacy Policy</a></li>
                            <li class="list-inline-item"><a href="terms-of-service.html">Terms of Use</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-6 text-right">
                        <span class="mr-1">© <script>document.write(new Date().getFullYear())</script></span> <a href="#">CloudBOX</a>.
                    </div>
                </div>
            </div>
        </footer>
        <!-- Footer End -->
    </div>
    <!-- Wrapper End -->

    <!-- Scripts -->
    <script src="../assets/js/backend-bundle.min.js"></script>
    <script src="../assets/js/customizer.js" defer></script>
    <script src="../assets/js/chart-custom.js" defer></script>
    <script src="../assets/vendor/doc-viewer/include/pdf/pdf.js"></script>
    <script src="../assets/vendor/doc-viewer/include/PPTXjs/js/pptxjs.js"></script>
    <script src="../assets/vendor/doc-viewer/include/SheetJS/xlsx.full.min.js"></script>
    <script src="../assets/js/app.js" defer></script>
    <script src="../assets/js/doc-viewer.js" defer></script>
</body>
</html>
