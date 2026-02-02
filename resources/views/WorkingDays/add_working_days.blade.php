<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">

            <h1 class="mt-4">Working Days</h1>

            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Working Days</li>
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
                                <h4 class="card-title">
                                    {{ isset($edit) ? "Edit Working Days" : "Add New Working Days" }}
                                </h4>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="new-user-info">

                                <form action="{{ route('working-days.store') }}" method="POST">
                                    <meta name="csrf-token" content="{{ csrf_token() }}">
                                    @csrf

                                    <input type="hidden" name="user_id" value="{{ isset($userDetails) ? $userDetails->id : '0'}}">
                                    <input type="hidden" name="workingDays_id" value="{{ isset($workingDays) ? $workingDays->workingDays_id : '0' }}">

                                    <div class="row">

                                        <!-- Group -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <select id="company" name="company"
                                                class="form-control @error('company') is-invalid @enderror"
                                                onchange="updateEntityDropdown()">
                                                <option value="">Select Group</option>
                                            </select>

                                            <label for="company" class="ps-4">
                                                Group Name <span class="requiredClass">*</span>
                                            </label>

                                            @error('company')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Entity -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <select id="entity" name="entity"
                                                class="form-control @error('entity') is-invalid @enderror"
                                                onchange="updateBranchDropdown()">
                                                <option value="">Select Entity</option>
                                            </select>

                                            <label for="entity" class="ps-4">
                                                Entity Name <span class="requiredClass">*</span>
                                            </label>

                                            @error('entity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Branch -->
                                        <div class="form-floating col-md-4 mb-3">
                                            <select id="branch" name="branch"
                                                class="form-control @error('branch') is-invalid @enderror">
                                                <option value="">Select Branch</option>
                                            </select>

                                            <label for="branch" class="ps-4">
                                                Branch Name <span class="requiredClass">*</span>
                                            </label>

                                            @error('branch')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Working Days -->
                                        <div class="form-floating col-md-4 mb-3">

                                            <select
                                            class="form-select @error('working_days') is-invalid @enderror"
                                            id="working_days"
                                            name="working_days">

                                            <option value="">-- Select Working Days --</option>

                                            <option value="5"
                                                {{ (old('working_days', $workingDays ?? '') == 5) ? 'selected' : '' }}>
                                                5 Days
                                            </option>

                                            <option value="6"
                                                {{ (old('working_days', $workingDays ?? '') == 6) ? 'selected' : '' }}>
                                                6 Days
                                            </option>

                                            </select>

                                            <label for="working_days" class="ps-4">
                                            Working Days <span class="requiredClass">*</span>
                                            </label>

                                            @error('working_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror

                                            </div>


                                        <!-- Buttons -->
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary">
                                                {{ isset($edit) ? "Update" : "Save" }}
                                            </button>

                                            <button type="button"
                                                onclick="window.history.go(-1); return false;"
                                                class="btn btn-secondary">
                                                Cancel
                                            </button>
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
    color:red;
}
</style>

<script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>
<script src="{{ asset('assets/js/company-entity-branch.js') }}"></script>

@php
    $selectedCompanyId = old('company', isset($workingDays) ? $workingDays->company_id : '');
    $selectedEntityId = old('entity', isset($workingDays) ? $workingDays->company_entity_id : '');
    $selectedBranchId = old('branch', isset($workingDays) ? $workingDays->branch_entity_id : '');
@endphp

@include('partials.selected-hierarchy')
@include('company.select_company_details')
