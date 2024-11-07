@props(['id', 'name', 'label', 'placeholder' => '', 'value' => '', 'style' => '', 'type' => 'text'])

<div class="form-group col-md-3">
    <label for="{{ $id }}">{{ $label }}</label>

    @if($type === 'textarea')
        <textarea class="form-control @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" placeholder="{{ $placeholder }}" style="{{ $style }}">{{ old($name, $value) }}</textarea>
    @elseif($type === 'date')
        <input type="date" class="form-control @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" style="{{ $style }}">
    @elseif($type === 'number')
        <input type="number" class="form-control @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" style="{{ $style }}">
    @else
        <input type="{{ $type }}" class="form-control @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" style="{{ $style }}">
    @endif

    @error($name)
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
