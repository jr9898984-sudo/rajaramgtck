@foreach($modelPopFiles as $file)
    @include($file)
@endforeach
<div class="wrapper">
    <div class="content-page">
    <div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Skilled Wages List </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Skilled Wages List  </li>
            </ol>
            <!-- Success and Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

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
                                <h4 class="card-title">Skilled Wages List</h4>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-3 w-100 mb-4">
                                <a href="{{ route('new-skills.create') }}" class="btn btn-primary">Add Skills Wages</a>
                                <button class="btn bg-success text-white" id="uploadFileButton" data-toggle="modal" data-target="#uploadSkillsButton">
                                        Upload File
                                    </button>

                            </div>
                            

                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Date of New Notification</th>
                                            <th>Highly Skilled Wages</th>
                                            <th>Skilled Wages</th>
                                            <th>Semi Skilled Wages</th>
                                            <th>UnSkilled</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i = 1; ?>
                                    @foreach($skills as $skill)
                                                <tr>
                                                <td>{{ $i++ }}</td>
                                                    <td>{{ $skill->state_name ?? 'N/A' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($skill->notification_date)->format('d M, Y') ?? 'N/A' }}</td>
                                                    <td>{{ $skill->highly_skilled ?? 'N/A' }}</td>
                                                    <td>{{ $skill->skilled ?? 'N/A' }}</td>
                                                    <td>{{ $skill->semi_skilled ?? 'N/A' }}</td>
                                                    <td>{{ $skill->unskilled ?? 'N/A' }}</td>
                                                    <td>
                                                       
                                                        <!-- Edit button -->
                                                        <a href="{{ route('new-skills.create', ['new_notification_id' => $skill->new_notification_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteSkillWages({{ $skill->new_notification_id }})">
                                                        Delete
                                                         </button>
                    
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
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>window.addEventListener('DOMContentLoaded', event => {
    
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>
<script>
    var deleteSkillsUrl = "{{ url('/delete-new-skills')}}";

    function deleteSkillWages(skillId) {
    // Check if the policy has restrictions (optional - add logic if needed)
    Swal.fire({
            title: 'Are you sure?',
            html: `Do you really want to deactivate the Skills Wages?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `${deleteSkillsUrl}/${skillId}`;

                
            }
        });
    }
</script>