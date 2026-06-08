@props(['name', 'label', 'checked' => false])

<div class="form-check mb-3">
    <input type="checkbox" id="{{ $name }}" name="{{ $name }}" value="1" @checked(old($name, $checked)) {{ $attributes->class(['form-check-input', 'is-invalid' => $errors->has($name)]) }}>
    <label class="form-check-label" for="{{ $name }}">{{ $label }} @if ($attributes->has('required'))<span class="text-danger">*</span>@endif</label>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
