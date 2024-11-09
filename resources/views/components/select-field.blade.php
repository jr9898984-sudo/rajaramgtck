@props(['id', 'name', 'label', 'options' => [], 'placeholder' => '', 'selected' => ''])

<div class="form-group col-md-3">
    <label for="{{ $id }}">{{ $label }}</label>
    <select class="form-control @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" {{ $attributes }}>
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" {{ old($name, $selected) == $value ? 'selected' : '' }}>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
