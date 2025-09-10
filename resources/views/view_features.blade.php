@extends('layouts.app')
@section('content')
<div class="container" style="margin-top: 20px;">
    <h2>Features for Branch: {{ $branch->branch_name }}</h2>
    <div class="row mb-4">
        <div class="col-md-6">
            <h4>Registers</h4>
            @forelse($registers as $register)
                @if($register->view_file_name)
                    <a href="/{{ $register->view_file_name.'?branch_id='.$branch->branch_entity_id }}" target="_blank" class="btn btn-outline-primary mb-2">
                        {{ $register->register_name ?? $register->register_name }}
                    </a>
                @else
                    <button type="button" class="btn btn-outline-secondary mb-2" disabled>
                        {{ $register->register_name ?? $register->register_name }} (No file)
                    </button>
                @endif
            @empty
                <p>No registers found.</p>
            @endforelse
        </div>
        <div class="col-md-6">
            <h4>Forms</h4>
            <form>
                @forelse($forms as $form)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="{{ $form->id }}" id="formCheck{{ $form->id }}">
                        <label class="form-check-label" for="formCheck{{ $form->id }}">
                            {{ $form->form_name ?? $form->form_name }}
                        </label>
                    </div>
                @empty
                    <p>No forms found.</p>
                @endforelse
            </form>
        </div>
    </div>
</div>
@endsection
