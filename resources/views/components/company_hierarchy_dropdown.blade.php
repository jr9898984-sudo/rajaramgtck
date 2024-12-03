<!-- resources/views/components/company_hierarchy_dropdown-->

@props(['label', 'name', 'options', 'valueKey', 'displayKey', 'defaultOption'])

<div class="form-group col-md-4">
    <label for="{{ $name }}">{{ $label }}:</label>
    <select class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" required onchange="showEntity({{ json_encode($options) }})">
        <option value="">{{ $defaultOption }}</option>
        @foreach ($options as $option)
            @if(isset($option[$valueKey]) && isset($option[$displayKey]))  <!-- Check if key exists -->
                <option value="{{ $option[$valueKey] }}">
                    {{ $option[$displayKey] }}
                </option>
            @endif
        @endforeach
    </select>
</div>
