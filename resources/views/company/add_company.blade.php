<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> {{isset($edit)?"Edit Company":"Add New Company"}}</h4>
                               
                            </div>
                         
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{'/company'}}" method="{{'post'}}">
                                    <div class="row">
                                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                                        <div class="col-md-12">
                                            <div class="row">
                                            <div class="col-md-3"></div>
                                            <div class="col-md-6">
                                            <input type="hidden" class="form-control" id="company_id" name="company_id"
                                            placeholder="Company Name" value="{{ isset($companyData)?$companyData->company_id:'0'}}">
                                                <div class="form-group col-md-12 position-relative">
                                                    <label for="entity_name">Company Name:</label>
                                                    <input type="text" class="form-control" id="company" name="company"
                                                        placeholder="Company Name" value="{{ isset($companyData)?$companyData->company_name:''}}">
                                                </div>
                                                <div class="form-group col-md-12 position-relative">
                                                    <label for="entity_name">Company registered Address:</label>
                                                    <input type="text" class="form-control" id="company_address"
                                                        name="company_address" placeholder="Company Address" value="{{ isset($companyData)?$companyData->company_address:''}}">
                                                </div>
                                                <div class="form-group col-md-12 position-relative">
                                                    <label for="entity_name">Company registered Date:</label>
                                                    <input type="date" class="form-control" id="company_registered_date"
                                                        name="company_registered_date" placeholder="01-01-1990" value="{{ isset($companyData)?$companyData->company_registered_date:''}}" >
                                                </div>
                                                <div class="form-group col-md-12 position-relative">
                                                    <label for="entity_name">Company Short Form:</label>
                                                    <input type="text" class="form-control" id="companyshortform"
                                                        name="companyshortform" placeholder="XYZ" value="{{ isset($companyData)?$companyData->prefix:''}}">
                                                </div>
                                                <div class="col-md-12 text-center"><button od = "updateShortForm" type="submit" class="btn btn-primary">Submit</button><button type="button" onclick="window.history.go(-1); return false;" class="btn btn-primary">Cancel</button></div>
                                            </div>
                                            <div class="col-md-3"></div>
                                            </div>
                                        </div>


                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
      // Listen for input changes in the text field
      $('#myInput').on('keyup', function() {
        let inputData = $(this).val();

        // Only perform the check if there is some input
        if (inputData.length > 0) {

          // Get the CSRF token from the meta tag (required for Laravel)
          const csrfToken = $('meta[name="csrf-token"]').attr('content');

          $.ajax({
            url: '{{ route("check.data") }}',  // Laravel route to handle the check
            type: 'POST',
            data: {
              dataToCheck: inputData,
              _token: csrfToken // Include CSRF token in the request
            },
            success: function(response) {
              if (response.exists) {
                $('#result').html('Data exists in the database!');
              } else {
                $('#result').html('Data not found in the database.');
              }
            },
            error: function() {
              $('#result').html('An error occurred while checking the data.');
            }
          });
        } else {
          // Clear the result if the input is empty
          $('#result').html('');
        }
      });
    });
  </script>
