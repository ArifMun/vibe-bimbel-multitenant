@props(['name', 'label', 'options' => [], 'value' => null])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }} @if ($attributes->has('required'))<span class="text-danger">*</span>@endif</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}>
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
