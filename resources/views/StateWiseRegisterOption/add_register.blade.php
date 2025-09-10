<div class="content-page"><div class="container-fluid">
@if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="row"><div class="col-sm-12"><div class="card shadow-lg border-0 rounded-lg mt-5">
 <div class="card-header d-flex justify-content-between">
  <h4 class="card-title">{{ isset($row) && $row ? 'Edit Register Option' : 'Add Register Option' }}</h4>
 </div>
 <div class="card-body">
  <form action="{{ isset($row) ? route('statewise-register-option.storeOrUpdate',$row->id) : route('statewise-register-option.storeOrUpdate') }}" method="POST">@csrf
   @if(isset($row))<input type="hidden" name="id" value="{{ $row->id }}">@endif
   <div class="row">
    <div class="form-floating col-md-4 mt-3">
      <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id">
        <option value="0" {{ old('state_id', $row->state_id ?? '')==0 ? 'selected':'' }}>All States</option>
        @foreach($states as $s)
        <option value="{{ $s->id }}" {{ old('state_id',$row->state_id ?? '')==$s->id ? 'selected':'' }}>{{ $s->state_name }}</option>
        @endforeach
      </select>
      <label for="state_id" class="ps-4">State Scope</label>
      @error('state_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('register_name') is-invalid @enderror" id="register_name" name="register_name" value="{{ old('register_name',$row->register_name ?? '') }}" placeholder="Register Name">
      <label for="register_name" class="ps-4">Register Name</label>
      @error('register_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('register_prefix') is-invalid @enderror" id="register_prefix" name="register_prefix" value="{{ old('register_prefix',$row->register_prefix ?? '') }}" placeholder="Register Prefix">
      <label for="register_prefix" class="ps-4">Register Prefix</label>
      @error('register_prefix')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('html_form_name') is-invalid @enderror" id="html_form_name" name="html_form_name" value="{{ old('html_form_name',$row->html_form_name ?? '') }}" placeholder="HTML Form Name">
      <label for="html_form_name" class="ps-4">HTML Form Name</label>
      @error('html_form_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('directory_name') is-invalid @enderror" id="directory_name" name="directory_name" value="{{ old('directory_name',$row->directory_name ?? '') }}" placeholder="Directory Name">
      <label for="directory_name" class="ps-4">Directory Name</label>
      @error('directory_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('view_file_name') is-invalid @enderror" id="view_file_name" name="view_file_name" value="{{ old('view_file_name',$row->view_file_name ?? '') }}" placeholder="View File Name">
      <label for="view_file_name" class="ps-4">View File Name</label>
      @error('view_file_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('function_url_name') is-invalid @enderror" id="function_url_name" name="function_url_name" value="{{ old('function_url_name',$row->function_url_name ?? '') }}" placeholder="Function URL Name">
      <label for="function_url_name" class="ps-4">Function URL Name</label>
      @error('function_url_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('bulkss3pdfsave_functions') is-invalid @enderror" id="bulkss3pdfsave_functions" name="bulkss3pdfsave_functions" value="{{ old('bulkss3pdfsave_functions',$row->bulkss3pdfsave_functions ?? '') }}" placeholder="Bulk PDF Save Function">
      <label for="bulkss3pdfsave_functions" class="ps-4">Bulk PDF Save Function</label>
      @error('bulkss3pdfsave_functions')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-4 mt-3" style="margin-bottom:15px;">
      <select class="form-control @error('occurrence') is-invalid @enderror" id="occurrence" name="occurrence">
        <option value="">Select Occurrence</option>
        @php $occ = old('occurrence', $row->occurrence ?? ''); @endphp
        <option value="monthly" {{ $occ==='monthly' ? 'selected':'' }}>Monthly</option>
        <option value="quarterly" {{ $occ==='quarterly' ? 'selected':'' }}>Quarterly</option>
        <option value="half_yearly" {{ $occ==='half_yearly' ? 'selected':'' }}>Half Yearly</option>
        <option value="yearly" {{ $occ==='yearly' ? 'selected':'' }}>Yearly</option>
      </select>
      <label for="occurrence" class="ps-4">Occurrence</label>
      @error('occurrence')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-floating col-md-8 mt-3" style="margin-bottom:15px;">
      <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description',$row->description ?? '') }}" placeholder="Description (optional)">
      <label for="description" class="ps-4">Description (optional)</label>
      @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
   </div>
   <br>
   <div class="col-md-12 text-center mb-3">
     <button class="btn btn-primary bg-dark" type="submit">{{ isset($row)?'Update':'Save' }}</button>
     <a href="{{ route('statewise-register-option.index') }}" class="btn btn-danger mx-2">Cancel</a>
   </div>
  </form>
 </div>
</div></div></div></div></div>
<script>
document.addEventListener('DOMContentLoaded', function(){
  let prefixInput=document.getElementById('register_prefix');
  if(prefixInput){ prefixInput.addEventListener('input', function(){ this.value=this.value.toUpperCase(); }); }
});
</script>
