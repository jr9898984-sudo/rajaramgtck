<!doctype html>
<html lang="en">

<!-- Mirrored from templates.iqonic.design/cloudbox/html/backend/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 04 Apr 2024 16:50:29 GMT -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />

    <link rel="stylesheet" href="../assets/css/backend-plugin.min.css?v=1">
    <link rel="stylesheet" href="../assets/css/backende209.css?v=1.0.0
    ">

</head>

<body>


        @extends('admin-top-view')

       


<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Update Entity</h4>
                            </div>
                        </div>



                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{'/company'}}" method="post">
                                    <div class="row">
                                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                                        <div class="form-group col-md-6 position-relative">
                                            <label for="company_name">Company Name:</label>
                                            <input type="text" class="form-control" id="entity" name="entity"
                                                placeholder="company Name">
                                                <label for="entity_name">Location:</label>
                                            <input type="text" class="form-control" id="location" name="Location"
                                                placeholder="Location">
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
    </div>
</div>

@extends('admin-footer-view')