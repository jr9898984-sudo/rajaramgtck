@extends('layouts.app')

@section('content')

<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid px-4">
            <!-- Welcome Section -->
            <h1 class="mt-4">Employee Assigned Leave Policies</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard / Employee Assigned Leave Policies</li>
            </ol>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center bg-light">
                            <div class="header-title">
                                <h4 class="card-title mb-0">Employee Assigned Leave Policies</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col text-end">
                                    <a href="{{ route('assign-branch-leave.create') }}" class="btn btn-success mb-3">Assign Leave Policy</a>
                                </div>
                            </div>


                              <form action="{{ url('employee-assigned-leave') }}" method="GET">
                                <div class="row">
                                <div class="form-floating col-md-4 mb-3">
                                        <select id="company" name="company" class="form-control @error('company') is-invalid @enderror" onchange="updateEntityDropdown()">
                                            <option value="">Select Group</option>
                                            <!-- Company options will be populated by JavaScript -->
                                        </select>
                                        <label for="company"  class="ps-4">Group Name</label>
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="entity" name="entity" class="form-control @error('entity') is-invalid @enderror" onchange="updateBranchDropdown()">
                                            <option value="">Select Entity</option>
                                            <!-- Entity options will be populated based on selected company -->
                                        </select>
                                        <label for="entity"  class="ps-4">Entity Name</label>
                                        @error('entity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-floating col-md-4 mb-3">
                                        <select id="branch" name="branch" class="form-control @error('branch') is-invalid @enderror">
                                            <option value="">Select Branch</option>
                                            <!-- Branch options will be populated based on selected entity -->
                                        </select>
                                        <label for="branch"  class="ps-4">Branch Name</label>
                                        @error('branch')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>                  </div>

                                <div class="mb-4">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    {!! request()->has('branch') ? '<a href="'.url('employee-assigned-leave').'" class="btn btn-dark ms-2">List All</a>' : '' !!}
                                    </div>
                                </form>



                            <div class="table-responsive">
                                <table id="employeeAssignedLeaveTable" data-datatable class="table table-striped table-bordered align-middle"
                                    role="grid" aria-describedby="employee-assigned-leave-page-info">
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
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
        </div>
    </div>
</div>



<!-- Pass PHP variables to JavaScript -->
@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif

@include('partials.selected-hierarchy')

<script src="{{ asset('assets/js/select-compines.js') }}"></script>


@endsection
