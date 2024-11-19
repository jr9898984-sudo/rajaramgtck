

@section('content')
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit Form" : "Add New Form" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ url('forms') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="form_id" value=""> 

                                <div class="row">
                                        
                                    <div class="form-group col-md-4">
                                        <label class="" for="form_name">Form Name<span class="requiredClass">*</span>:</label>
                                        <input type="text"
                                            class="form-control @error('form_name') is-invalid @enderror"
                                            id="form_name" name="form_name" placeholder="form  Name"
                                            value="{{ isset($form) ? $form->form_name : old('form_name') }}"  >
                                           
                                 </div>

                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">
                                            {{ isset($edit) ? "Update" : "Save" }}
                                        </button>
                                        <button type="button" onclick="window.history.go(-1); return false;" class="btn btn-secondary">Cancel</button>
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
@endsection 