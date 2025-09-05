<div class="card shadow-lg border-0 rounded-lg">
    <div class="card-header">
        <h4 class="card-title">Edit Salary Details</h4>
    </div>

    <div class="card-body">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('salary.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                {{-- Dynamic Fields --}}
                @foreach($payRegister as $key => $value)
                    @php
                        $label = ucwords(str_replace('_', ' ', $key));
                        $type = 'text';

                        if (preg_match('/date/i', $key)) {
                            $type = 'date';
                        } elseif (preg_match('/month/i', $key)) {
                            $type = 'month';
                        } elseif (preg_match('/(amount|total|salary|basic|hra|days|working|number|count|bonus)/i', $key)) {
                            $type = 'number';
                        }

                        // Hidden fields that should be submitted but not shown
                        $hiddenFields = ['pay_reg_id', 'id', 'branch_entity_id', 'employee_id', 'employee_personal_id'];
                    @endphp

                    @if(in_array($key, $hiddenFields))
                        <input type="hidden" name="emp_details[{{ $key }}]" value="{{ $value }}">
                    @else
                        <div class="form-floating col-md-4 mb-3">
                            <input type="{{ $type }}"
                                class="form-control @error('emp_details.'.$key) is-invalid @enderror"
                                name="emp_details[{{ $key }}]"
                                value="{{ old('emp_details.'.$key, $value) }}"
                                placeholder="{{ $label }}">
                            <label for="emp_details[{{ $key }}]" class="ps-4">{{ $label }}</label>
                            @error('emp_details.'.$key)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                @endforeach
            </div>


            <div class="form-group text-center mt-4">
                <button class="btn btn-primary" type="submit">Update</button>
                <a href="{{ route('salary.showPayRegForm') }}" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('assets/js/payroll.js') }}"></script>
<script src="{{ asset('assets/js/branch-code.js') }}"></script>

@if(isset($companies) && !empty($companies))
    <script>
        const companyData = @json($companies);
    </script>
@endif
