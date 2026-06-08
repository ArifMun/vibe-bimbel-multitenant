@props(['name', 'label', 'value' => null, 'placeholder' => null, 'rows' => 4])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }} @if ($attributes->has('required'))<span class="text-danger">*</span>@endif</label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
