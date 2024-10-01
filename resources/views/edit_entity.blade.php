
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Update Company</h4>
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

