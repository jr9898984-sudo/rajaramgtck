@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Edit Company Wise Register</h2>
    <form action="{{ route('company_wise_register.update', $register->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <!-- Company Dropdown -->
            <div class="form-floating col-md-4 mb-3">
                <select id="company" name="company" class="form-control" onchange="updateEntityDropdown()">
                    <option value="">Select Group</option>
                    <!-- Company options populated by JS -->
                </select>
                <label for="company" class="ps-4">Group Name</label>
            </div>
            <!-- Entity Dropdown -->
            <div class="form-floating col-md-4 mb-3">
                <select id="entity" name="entity" class="form-control" onchange="updateBranchDropdown()">
                    <option value="">Select Entity</option>
                    <!-- Entity options populated by JS -->
                </select>
                <label for="entity" class="ps-4">Entity Name</label>
            </div>
            <!-- Branch Dropdown -->
            <div class="form-floating col-md-4 mb-3">
                <select id="branch_id" name="branch_id" class="form-control" required>
                    <option value="">Select Branch</option>
                    <!-- Branch options populated by JS -->
                </select>
                <label for="branch_id" class="ps-4">Branch Name</label>
            </div>
        </div>
        <div class="mb-3">
            <label for="state_wise_register_option_id" class="form-label">Register Name</label>
            <select name="state_wise_register_option_id" id="state_wise_register_option_id" class="form-control" required>
                <option value="">Select Register</option>
                @foreach($options as $option)
                    <option value="{{ $option->id }}" @if(isset($register) && $register->state_wise_register_option_id == $option->id) selected @endif>{{ $option->register_name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('company_wise_register.index') }}" class="btn btn-secondary">Cancel</a>
        @push('scripts')
        <script>
        // JS logic to populate company/entity/branch dropdowns using AJAX
        // You can copy from state_wise_format.blade.php or reuse its JS
        </script>
        @endpush
    </form>
</div>
@endsection
