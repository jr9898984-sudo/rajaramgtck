@props([
    'label', 
    'name', 
    'options', 
    'valueKey', 
    'displayKey', 
    'defaultOption' => 'Select an option', 
    'disabled' => false, 
    'colSize' => '4', 
    'oldName' => null, 
    'preselect' => null // Optional property for default selection
])

    <select
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $disabled ? 'disabled' : '' }}
    >
        <!-- Default option -->
        <option value="">{{ $defaultOption }}</option>

        <!-- Iterate through options -->
        @foreach ($options as $option)
            @if (isset($option[$valueKey]) && isset($option[$displayKey]))
                <option value="{{ $option[$valueKey] }}"
                    {{ old($name, $preselect ?? $oldName) == $option[$valueKey] ? 'selected' : '' }}>
                    {{ $option[$displayKey] }}
                </option>
            @endif
        @endforeach
    </select>

    <!-- Error message -->
    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
