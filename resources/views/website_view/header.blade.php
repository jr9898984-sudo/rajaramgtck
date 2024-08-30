<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <title>GreenTick HR Solutions</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="GreenTick HR Solutions" name="HR Solutions">
    <meta content="GreenTick HR Solutions" name="GreenTick HR Solutions">

    <!-- Favicon -->
    <link href="assets/img/logo.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
        
    <!-- Icon Font Stylesheet -->
    <link href="vendor/bladewind/css/animate.min.css" rel="stylesheet" />
    <link href="vendor/bladewind/css/bladewind-ui.min.css" rel="stylesheet" />
    <link href="assets/img/css/style.css?v=1" rel="stylesheet"/>
    <script src="vendor/bladewind/js/helpers.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/lib/owlcarousel/assets/owl.carousel.min.css', 'resources/css/bootstrap.min.css', 'resources/css/bootstrap.min.css'])
    <!-- Libraries Stylesheet -->

@livewireStyles


</head>

<body>
    <?php $url = explode("/",url()->current());
    ?>
<x-top-bar/>
<?php if(sizeof($url)==3) { ?>
    <x-home-view/>
    <?php } else if (sizeof($url)>3 && $url[3]=="about-us"){ ?>
        <x-main-about-us/>
        <?php } else if (sizeof($url)>3 && $url[3]=="service"){ ?>
        <x-main-service-view/>
        <?php } else if (sizeof($url)>3 && $url[3]=="contact"){ ?>
        <x-main-contact-view/>
        <?php } else if (sizeof($url)>3 && $url[3]=="calender"){ ?>
           
            <livewire:DropdownComponent />

        <?php } ?>
        <x-footer-view/>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/lib/easing/easing.min.js','resources/lib/waypoints/waypoints.min.js','resources/lib/owlcarousel/owl.carousel.min.js','resources/js/main.js'])
@livewireScripts
</body>

</html>