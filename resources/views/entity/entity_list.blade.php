<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Entity List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-6 col-md-6">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        <form class="mr-3 position-relative">
                                            <div class="form-group mb-4">
                                                <!-- <input type="search" class="form-control" id="exampleInputSearch"
                                                    placeholder="Search" aria-controls="user-list-table"> -->
                                            
                                            <label for="company_id">Select Company:</label>
                                            <select id="company_id" name="company_id" class="form-control">
                                                <option value="">Select Company</option>
                                                <!-- This will be populated with the entities -->
                                            </select>
                                      
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{'/company-entity/create'}}">
                                            Add Entity
                                            </a>

                                    </div>
                                    </div>
                                    </div>
                                    <div class="card-body">
                                    <div class="row justify-content-between">

                                    <div class="table-responsive">
                                        <table id="user-list-table" class="table table-striped table-bordered mt-4 "
                                            role="grid" aria-describedby="user-list-page-info">
                                            <thead>
                                                <tr>
                                                    <th scope="col">S.No</th>
                                                    <th scope="col">Entity Name</th>
                                                    <th scope="col">View</th>

                                                </tr>
                                            </thead>
                                            <tr>
                                                <td>1</td>
                                                <td>GreenTick HR Solutions</td>

                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                    <button class="btn btn-primary btn-sm"> <i
                                                                class="ri-eye-line"></i>
                                                        </button>


                                                        <button class="btn btn-secondary btn-sm"><a href="update-entity"><i class="ri-pencil-line"></i></button></a>
                                                    </div>
                                                </td>
                                            </tr>




                                            </tbody>
                                        </table>
                                    </div>


                                </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
$(document).ready(function () {
    $.ajax({
        url: '/get-all-companies', 
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    $('#company_id').append('<option value="' + value.company_id + '">' + value.company_name + '</option>');
                });
            } else {
                alert('We don\'t have any entity names available.');
            }
        },
        error: function () {
            alert('Error retrieving company entities.');
        }
    });
});
</script>  
    <!-- Wrapper End-->
    @extends('admin-footer-view')

    <!-- End Footer -->


