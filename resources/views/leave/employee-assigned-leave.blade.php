@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Employee Assigned Leave Policies</h2>
    <a href="{{ route('assign-branch-leave.create') }}" class="btn btn-success mb-3">Assign Leave Policy</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered" id="employeeAssignedLeaveTable">
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Employee Name</th>
                <th>Branch</th>
                <th>Policy Group</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $emp)
                <tr>
                    <td>{{ $emp->employee_id }}</td>
                    <td>{{ $emp->employee_name }}</td>
                    <td>{{ $emp->branch_name }}</td>
                    <td>{{ $emp->policy_group_name ?? 'Not Assigned' }}</td>
                    <td>
                        <a href="{{ route('employee-assigned-leave.edit', $emp->employee_personal_id) }}" class="btn btn-sm btn-primary">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <script>
        $(document).ready(function() {
            $('#employeeAssignedLeaveTable').DataTable({
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                ordering: true,
                searching: true,
                responsive: true
            });
        });
    </script>
</div>
@endsection
