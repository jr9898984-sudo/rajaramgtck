<!doctype html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />
    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css?v=1">
    <link rel="stylesheet" href="../assets/css/backende209.css?v=1.0.1">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
</head>

<body>
    <div class="wrapper">

        @extends('admin-top-view')


        @extends($page)     

    </div>
    
    <!-- company-hierarchy-->
    @if(isset($companies) && !empty($companies))
        <script>
            const companyData = @json($companies);
        </script>
    @endif
    @if(isset($statesandcitiesandzones) && !empty($statesandcitiesandzones))
    <script>
        const statesandcitiesandzones = @json($statesandcitiesandzones);
    </script>
@endif

    
    <script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>




    <!-- Backend Bundle JavaScript -->
    <script src="../assets/js/backend-bundle.min.js"></script>
    <!-- Chart Custom JavaScript -->
    <script src="../assets/js/customizer.js" defer></script>
    <!-- Chart Custom JavaScript -->
    <script src="../assets/js/chart-custom.js" defer></script>
   
    <script src="../assets/js/block-code.js?v=5"></script>

     


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include jQuery Mask Plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- jQuery Mask Plugin -->



    <script>
       
    

        function setCityData() {
            if ($('#branch_city') != undefined)
                $('#branch_city').val({{old('branch_city')}})
        }
    </script>

</body>

</html>
