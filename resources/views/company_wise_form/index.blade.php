@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Company Wise Form List</h2>
    <a href="{{ route('company_wise_form.create') }}" class="btn btn-primary mb-3">Add New Form</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Branch</th>
                <th>Form Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($forms as $form)
            <tr>
                <td>{{ $form->id }}</td>
                <td>{{ $form->branch->branch_name ?? '-' }}</td>
                <td>{{ $form->stateWiseForm->form_name ?? '-' }}</td>
                <td>
                    <a href="{{ route('company_wise_form.edit', $form->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('company_wise_form.destroy', $form->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this form?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
