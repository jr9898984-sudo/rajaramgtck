<!doctype html>
<html lang="en">


<head>
    <style>
        /* Responsive sidebar: when sidebar is hidden, content goes full width */
        #layoutSidenav_content {
            margin-left: 250px;
            transition: margin-left 0.2s;
            padding-top: 56px;
        }
        #layoutSidenav_content.sidebar-collapsed {
            margin-left: 0 !important;
        }
        @media (max-width: 991.98px) {
            #layoutSidenav_content {
                margin-left: 0;
            }
        }
        #fixed-footer {
            position: fixed;
            left: 250px;
            bottom: 0;
            width: calc(100% - 250px);
            z-index: 1000;
            background: #fff;
            box-shadow: 0 -1px 4px rgba(0,0,0,0.04);
        }
        #fixed-footer.sidebar-collapsed {
            left: 0;
            width: 100%;
        }
        @media (max-width: 991.98px) {
            #fixed-footer {
                left: 0;
                width: 100%;
            }
        }
    </style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />
    <!-- SweetAlert2 (centralized include) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.css" />
    <!-- <link rel="stylesheet" href="../assets/css/backend-plugin.min.css?v=1"> -->
    <link href="../assets/css/sb-admin-2.min.css?v=1.5" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet"
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
        @livewireStyles
</head>

<body class="sb-nav-fixed">
    @include('admin-nav-side-bar.navbar')
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            @include('admin-nav-side-bar.sidebar')
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    @include($page)
                </div>
            </main>
            <div id="fixed-footer">
                @include('admin-nav-side-bar.footer')
            </div>
        </div>
    </div>
    <script>
        // Sidebar toggle logic: add/remove sidebar-collapsed class
        $(document).ready(function () {
            // Assume you have a button with id #sidebarToggle for toggling
            $('#sidebarToggle').on('click', function () {
                $('#layoutSidenav_content').toggleClass('sidebar-collapsed');
                $('#fixed-footer').toggleClass('sidebar-collapsed');
            });
        });

    </script>



    <!-- company-hierarchy-->

    @if(isset($statesandcitiesandzones) && !empty($statesandcitiesandzones))
        <script>
            const statesandcitiesandzones = @json($statesandcitiesandzones);
        </script>
    @endif




    <!-- Backend Bundle JavaScript -->
    <script src="../assets/js/sb-admin-2.min.js"></script>
    <script src="../assets/js/common-js.js"></script>
    <!-- Chart Custom JavaScript -->
    <!-- <script src="../assets/js/customizer.js" defer></script> -->





    <!-- SweetAlert2 JS centralized -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Only one jQuery include is needed -->
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <!-- simple-datatables -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS -->

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Font Awesome JS (optional, for icons) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>


    <script>



        function setCityData() {
            if ($('#branch_city') != undefined)
                $('#branch_city').val({{old('branch_city')}})
        }
    </script>
 @livewireScripts
</body>

<style>
    /* Prevent content from overlapping the fixed navbar */
    #layoutSidenav_content {
        padding-top: 56px;
        padding-bottom: 56px; /* Adjust if your navbar height is different */
    }

    /* Prevent main content from overlapping sidebar */
    #layoutSidenav_content {
        margin-left: 250px;
        transition: margin-left 0.2s;
    }
    #fixed-footer {
        position: fixed;
        left: 250px;
        bottom: 0;
        width: calc(100% - 250px);
        z-index: 1000;
        background: #fff;
        box-shadow: 0 -1px 4px rgba(0,0,0,0.04);
    }
    @media (max-width: 991.98px) {
        #layoutSidenav_content {
            margin-left: 0;
        }
        #fixed-footer {
            left: 0;
            width: 100%;
        }
    }
</style>
