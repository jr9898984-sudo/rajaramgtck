<!doctype html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />
    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css?v=1">
    <link rel="stylesheet" href="../assets/css/backende209.css?v=1.0.0">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
</head>

<body>
    <div class="wrapper">

        @extends('admin-top-view')


        @extends($page)

    </div>
    <!-- Wrapper End-->
    <!-- Backend Bundle JavaScript -->
    <script src="../assets/js/backend-bundle.min.js"></script>
    <!-- Chart Custom JavaScript -->
    <script src="../assets/js/customizer.js" defer></script>
    <!-- Chart Custom JavaScript -->
    <script src="../assets/js/chart-custom.js" defer></script>
    <script src="../assets/js/block-code.js"></script>
    <script>
        function setCityData()
        {
            if($('#branch_city')!=undefined)
            $('#branch_city').val({{old('branch_city')}})
        }
    </script>

</body>

</html>
