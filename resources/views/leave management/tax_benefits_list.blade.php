<!-- Wrapper Start -->
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            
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
                                <h4 class="card-title">Tax Benefits List</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-between">
                                <div class="col-sm-8 col-md-12">
                                    <div id="user_list_datatable_info" class="dataTables_filter">
                                        

                                   
                                            <!-- Button container with flexbox to align buttons side by side -->
                                            <div class="user-list-files d-flex">
                                        <a class="bg-primary" href="{{ route('taxbenefits.create') }}">Add Tax Benefits</a>
                                    </div>

                                        </div>
                                    
                                    </div>
                                </div>
                            </div><br>
                       

                        <div class="card-body">
                            <!-- DataTable -->
                            <div class="table-responsive">
                                <table id="user-list-table" class="table table-striped table-bordered mt-4">
                                    <thead>
                                        <tr>
                                            <th>company Name </th>
                                            <th>Tax name</th>
                                            <th>Rate</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($taxbenefits) && $taxbenefits->isNotEmpty())
                                            @foreach($taxbenefits as $tax)
                                                <tr>
                                                <td> {{ optional($tax->company)->company_name ?? 'No company' }}</td>
                                                    <td>{{ $tax->tax_name ?? 'N/A' }}</td>
                                                    <td>{{ $tax->rate ? $tax->rate . '%' : 'N/A' }}</td>

                                                    
                                                    <td>
                                                        <!-- Edit button -->
                                                        <a href="{{ route('taxbenefits.create', ['tax_id' => $tax->tax_id]) }}" class="btn btn-warning btn-sm">Edit</a>

                                                        <!-- Delete button -->
                                                         
                                                        <!-- <button type="button" class="btn btn-danger btn-sm" onclick="deletetax({{ $tax->tax_id }})">                                                        Delete
                                                         </button> -->
                                                         <button type="button" class="btn btn-danger btn-sm" onclick="deletetax({{ $tax->tax_id }}, '{{ $tax->tax_name }}')">
                                                        Delete
                                                         </button>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No leave management available.</td>
                                            </tr>
                                        @endif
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


<script>

$(document).ready(function() {
        $('#user-list-table').DataTable({
            // Optional: You can customize the DataTable options here
            "paging": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            "pageLength": 10,
        });
    });
    var deletetaxbenefitsUrl = "{{ url('/delete-taxbenefits') }}";

   
   </script>