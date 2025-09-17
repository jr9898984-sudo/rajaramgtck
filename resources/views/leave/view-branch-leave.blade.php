@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Branch: {{ $branch->name }}</h2>
    <h4>Employees Grouped by Leave Policy</h4>
    @foreach($grouped as $policyId => $data)
        <div class="card mb-4">
            <div class="card-header">
                <strong>Policy:</strong> {{ $data['policy']->leave_type }} (ID: {{ $data['policy']->id }})
            </div>
            <div class="card-body">
                @if($data['employees']->count())
                    <ul>
                        @foreach($data['employees'] as $employee)
                            <li>{{ $employee->employee_name }} (ID: {{ $employee->employee_id }})</li>
                        @endforeach
                    </ul>
                @else
                    <em>No employees assigned to this policy.</em>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
