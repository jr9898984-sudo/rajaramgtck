@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Company Wise Register List</h2>
    <a href="{{ route('company_wise_register.create') }}" class="btn btn-primary mb-3">Add New Register</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Branch</th>
                <th>Register Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registers as $register)
            <tr>
                <td>{{ $register->id }}</td>
                <td>{{ $register->branch->branch_name ?? '-' }}</td>
                <td>{{ $register->stateWiseRegisterOption->register_name ?? '-' }}</td>
                <td>
                    <a href="{{ route('company_wise_register.edit', $register->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('company_wise_register.destroy', $register->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this register?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
