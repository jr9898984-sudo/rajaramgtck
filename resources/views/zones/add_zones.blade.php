<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Zone</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Zone</li>
            </ol>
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
                                <h4 class="card-title">{{ isset($edit) ? "Edit Zone" : "Add New Zone" }}</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="{{ '/zones' }}" method="post">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0' }}">

                                    <input type="hidden" name="id" value="{{ isset($zoneData) ? $zoneData->id : '0' }}">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-floating col-md-4 mb-md-3">
                                                
                                                <input type="text" class="form-control @error('zone_name') is-invalid @enderror" id="zone_name" name="zone_name"
                                                    placeholder="Zone Name" value="{{ isset($zoneData) ? $zoneData->zone_name : old('zone_name') }}">
                                                    <label for="zone_name" >Zone Name<span class="requiredClass">*</span></label>
                                            </div>
                                            
                                            <div class="col-md-12 ">
                                                <button type="submit" class="btn btn-primary">{{ isset($edit) ? "Update" : "Save" }}</button>
                                                <button type="button" onclick="window.history.go(-1); return false;" class="btn btn-danger">Cancel</button>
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
<style>
.requiredClass{
    color: red;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>