@php
    // Fields to show as read-only with blue styling
    $blueReadonlyFields = ['employee_id', 'BRANCH_CODE'];
@endphp

<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-header">
        <h4 class="card-title">Edit Unpaid Accumulations</h4>
    </div>

    <div class="card-body">
        {{-- Flash Messages --}}
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('unpaid.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Only hidden field for unpaid_accumulation_id --}}
            <input type="hidden" name="unpaid_accumulation_id" value="{{ $unpaid_accumulation_id }}">

            <div class="row">
                @foreach ($unpaidacc as $field => $value)
                    @php
                        $type = 'text';
                        if (stripos($field, 'date') !== false) {
                            $type = 'date';
                            if ($value) {
                                try {
                                    $value = \Carbon\Carbon::parse($value)->format('Y-m-d');
                                } catch (\Exception $e) {}
                            }
                        } elseif (is_numeric($value)) {
                            $type = 'number';
                        }

                        $isBlueReadonly = in_array($field, $blueReadonlyFields);
                    @endphp

                    <div class="form-floating col-md-4 mb-3">
                        <input
                            type="{{ $type }}"
                            class="form-control @error('emp_details.' . $field) is-invalid @enderror
                                {{ $isBlueReadonly ? 'text-primary border-primary' : '' }}"
                            name="emp_details[{{ $field }}]"
                            value="{{ old('emp_details.' . $field, $value) }}"
                            placeholder="{{ ucwords(str_replace('_', ' ', strtolower($field))) }}"
                            {{ $isBlueReadonly ? 'readonly' : '' }}
                        >
                        <label class="ps-4">{{ ucwords(str_replace('_', ' ', strtolower($field))) }}</label>

                        @error('emp_details.' . $field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="form-group text-center mt-4">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('unpaid-accumulations-list') }}" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
</div>
