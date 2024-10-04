<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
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
                                                    <input type="text" class="form-control @error('company') is-invalid @enderror"  id="company" name="company"
                                                        placeholder="Company Name" value="{{ isset($companyData)?$companyData->company_name:old('company')}}">
                                                </div>
                                                <div class="form-group col-md-12 position-relative">
                                                    <label for="entity_name">Company registered Address:</label>
                                                    <input type="text" class="form-control @error('company_address') is-invalid @enderror"  id="company_address"
                                                        name="company_address" placeholder="Company Address"value="{{ isset($companyData)?$companyData->company_address:old('company_address')}}">
                                                </div>
                                                <div class="form-group col-md-12 position-relative">
                                                    <label for="entity_name">Company registered Date:</label>
                                                    <input type="date" class="form-control"  id="company_registered_date"
                                                        name="company_registered_date" placeholder="01-01-1990"value="{{ isset($companyData)?$companyData->company_registered_date:old('company_registered_date')}}">
                                                </div>
                                                <div class="form-group col-md-12 position-relative">
                                                        <label for="companyshortform">Company Short Form:</label>
                                                        <input type="text" {{isset($companyData)?"readonly":""}} min="4" max="4"  class="form-control @error('prefix') is-invalid @enderror" id="prefix"
                                                                name="prefix" placeholder="XYZ"
                                                                value="{{ isset($companyData) ? $companyData->prefix : old('prefix') }}" onchange="checkShortForm()">
                                                                

                                                    </div>
                                                <div class="col-md-12 text-center"><button type="submit" class="btn btn-primary" >{{isset($edit)?"Update":"Save"}}</button><button type="button" onclick="window.history.go(-1); return false;" class="btn btn-primary">Cancel</button></div>
                                            </div>
                                            <div class="col-md-3"></div>
                                            </div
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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
    function checkShortForm() {
        var shortForm = $('#companyshortform').val();
        var companyId = $('#company_id').val();

        if (shortForm.length > 0) {
            $.ajax({
                url: '{{ route("check.shortcode") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    companyshortform: shortForm,
                    company_id: companyId
                },
                success: function(response) {
                    if (response.exists) {
                        // If the short form exists, alert the user and disable the submit button
                        alert('This short form already exists. Please choose another.');
                        $('button[type="submit"]').prop('disabled', true);
                    } else {
                        // If the short form does not exist, enable the submit button
                        $('button[type="submit"]').prop('disabled', false);
                    }
                }
            });
        } else {
            // Enable the submit button if the short form field is empty
            $('button[type="submit"]').prop('disabled', false);
        }
    }

    // Bind the form submission event to prevent submission if the short form is invalid
    $('form').on('submit', function(event) {
        var submitButton = $('button[type="submit"]');
        if (submitButton.prop('disabled')) {
            // Prevent form submission if the submit button is disabled
            event.preventDefault();
            alert('Please provide a valid and unique short form before submitting.');
        }
    });
</script>

