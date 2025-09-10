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
                <th>Company</th>
                <th>Entity</th>
                <th>Branch</th>
                <th>Registers</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grouped as $companyName => $entities)
                @foreach($entities as $entityName => $branches)
                    @foreach($branches as $branchId => $branchData)
                        <tr>
                            <td>{{ $companyName }}</td>
                            <td>{{ $entityName }}</td>
                            <td>{{ $branchData['branch_name'] }}</td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewRegistersModal{{ $branchId }}">View Registers</button>
                            </td>
                            <td>
                                <a href="{{ route('company_wise_register.edit', $branchId) }}" class="btn btn-sm btn-warning">Add/Edit Registers</a>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
        </tbody>
    </table>

    @foreach($grouped as $companyName => $entities)
        @foreach($entities as $entityName => $branches)
            @foreach($branches as $branchId => $branchData)
                <div class="modal fade" id="viewRegistersModal{{ $branchId }}" tabindex="-1" aria-labelledby="viewRegistersLabel{{ $branchId }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="viewRegistersLabel{{ $branchId }}">Registers for {{ $branchData['branch_name'] }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <ul>
                                    @forelse($branchData['registers'] as $regName)
                                        <li>{{ $regName }}</li>
                                    @empty
                                        <li>No registers assigned.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach
    @endforeach
</div>
@endsection
