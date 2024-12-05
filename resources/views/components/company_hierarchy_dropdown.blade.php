@props(['label', 'name', 'options', 'valueKey', 'displayKey', 'defaultOption', 'disabled' => false, 'colSize' => '4', 'oldName'])

<div class="form-group col-md-{{ $colSize }}">
    <label for="{{ $name }}">{{ $label }}:</label>
    <select
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}"
        name="{{ $name }}"
        required
<<<<<<<<< Temporary merge branch 1
        onchange="showEntity({{ json_encode($options) }})"
=========
        @if ($disabled) disabled @endif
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
