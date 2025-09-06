<!-- Wrapper Start -->
<div class="wrapper">

        <div class="container-fluid px-4">
            <!-- Welcome Section -->
            <h1 class="mt-4">Group of Companies</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Group of Companies</li>
            </ol>

            <div class="content-page">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


            @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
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
                                <h2 class="card-title "> Group of Companies List</h2>

                            </div>
                        </div>
                    <div class = "card-body">
                        <div class="row justify-content-between">

                                <div class="d-flex justify-content-end w-100 mb-4">
                                    <a class="btn btn-primary" href="{{ '/companies/create' }}"> Add New Group</a>
                                </div>
                            </div>


                            <div class="table-responsive">
                                <table id="companyTable" data-datatable class="table table-striped table-bordered mt-4"
                                    role="grid" aria-describedby="user-list-page-info">
                                    <thead>
                                        <tr>
                                            <th scope="col">S.No</th>
                                            <th scope="col">Group Name</th>
                                            <th scope="col">Registered Address</th>

                                            <th scope="col">Group Short Name</th>
                                            <th scope="col">Entity Count</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($companies as $company)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ isset($company['company_name']) ? $company['company_name'] : '-' }}</td>
                                                <td>
                                                    {{ isset($company['company_address']) ? $company['company_address'] : '-' }},
                                                    {{ isset($company['city']['city_name']) ? $company['city']['city_name'] : '-' }},
                                                    {{ isset($company['state']['state_name']) ? $company['state']['state_name'] : '-' }}
                                                    {{ isset($company['pincode']) ? $company['pincode'] : '' }}
                                                </td>
                                                <td>{{ isset($company['prefix']) ? strtoupper($company['prefix']) : '-' }}</td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="{{ url('company-entity?company_id=' . (isset($company['company_id']) ? $company['company_id'] : '')) }}">
                                                        <i class="ri-eye-line"></i> {{ isset($company['entities_count']) ? $company['entities_count'] : '0' }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-around">
                                                        <a class="btn btn-primary btn-sm" href="{{ url('/companies/' . (isset($company['company_id']) ? $company['company_id'] : '')) }}" aria-label="Edit Company">
                                                            <i class="ri-pencil-line"></i> Edit Group
                                                        </a>
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            data-delete-url="/delete-companies/{{ $company['company_id'] ?? '' }}"
                                                            data-item-label="Group"
                                                            data-item-name="{{ $company['company_name'] ?? '' }}"
                                                            data-entity-count="{{ $company['entities_count'] ?? 0 }}"
                                                            data-redirect="/companies"
                                                            aria-label="Delete Company">Delete</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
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


@push('scripts')
<script>
// Enhance company delete buttons to block deletion when entities exist
document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-delete-url][data-entity-count]');
    if(!btn) return;
    const count = parseInt(btn.getAttribute('data-entity-count')||'0',10);
    if(count>0){
        e.preventDefault();
        if(window.Swal){
            Swal.fire({
                title:'Deletion not allowed',
                html:`The group "<span style=\"color:red;\">${btn.getAttribute('data-item-name')||''}</span>" contains <span style=\"color:red;\">${count}</span> entities so it can't be deleted.`,
                icon:'warning',
                showCancelButton:true,
                showConfirmButton:false,
                cancelButtonColor:'#3085d6',
                cancelButtonText:'Okay'
            });
        }
        return;
    }
    // Let swal-helpers.js handle the normal delete flow (progressive enhancement)
});
</script>
@endpush
