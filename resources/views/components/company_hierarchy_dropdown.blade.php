@props([
    'label', 
    'name', 
    'options', 
    'valueKey', 
    'displayKey', 
    'defaultOption', 
    'disabled' => false, 
    'colSize' => '4', 
    'oldName',
    'preselect' => null  // New property for preselect
])

<div class="form-group col-md-{{ $colSize }}">
    <label for="{{ $name }}">{{ $label }}:</label>
    <select
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}"
        name="{{ $name }}"
        required
       
        @if ($disabled) disabled @endif
        data-preselect="{{ old($name, $oldName) }}"  
    >
        <option value="">{{ $defaultOption }}</option>
        @foreach ($options as $option)
            @if(isset($option[$valueKey]) && isset($option[$displayKey]))
                <option value="{{ $option[$valueKey] }}"
                    {{ old($name, $oldName) == $option[$valueKey] ? 'selected' : '' }}>
                    {{ $option[$displayKey] }}
                </option>
            @endif
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
