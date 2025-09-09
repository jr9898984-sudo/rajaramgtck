@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>Company Wise Form List</h2>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>Entity</th>
                    <th>Branch</th>
                    <th>Forms</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($companies as $company)
                    @if (!empty($company['entities']))
                        @foreach($company['entities'] as $entity)
                            @if (!empty($entity['branches']))
                                @foreach($entity['branches'] as $branch)
                                    <tr>
                                        <td>{{ $company['company_name'] }}</td>
                                        <td>{{ $entity['entity_name'] }}</td>
                                        <td>{{ $branch['branch_name'] }}</td>
                                        <td>
                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#viewFormsModal{{ $branch['branch_entity_id'] }}">View Forms</button>
                                        </td>
                                        <td>
                                            <a href="{{ route('company_wise_form.edit', $branch['branch_entity_id']) }}"
                                                class="btn btn-success btn-sm">Add/Edit Forms</a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td>{{ $company['company_name'] }}</td>
                                    <td>{{ $entity['entity_name'] }}</td>
                                    <td colspan="3"><span class="text-muted">No branches found</span></td>
                                </tr>
                            @endif
                        @endforeach
                    @else
                        <tr>
                            <td>{{ $company['company_name'] }}</td>
                            <td colspan="4"><span class="text-muted">No entities found</span></td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
        @foreach($companies as $company)
            @if (!empty($company['entities']))
                @foreach($company['entities'] as $entity)
                    @if (!empty($entity['branches']))
                        @foreach($entity['branches'] as $branch)
                            <div class="modal fade" id="viewFormsModal{{ $branch['branch_entity_id'] }}" tabindex="-1"
                                aria-labelledby="viewFormsLabel{{ $branch['branch_entity_id'] }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="viewFormsLabel{{ $branch['branch_entity_id'] }}">Forms for
                                                {{ $branch['branch_name'] }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <ul>
                                                @forelse($branch['forms'] as $form)
                                                    <li>{{ $form['form_name'] }}</li>
                                                @empty
                                                    <li>No forms assigned.</li>
                                                @endforelse
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>
@endsection
