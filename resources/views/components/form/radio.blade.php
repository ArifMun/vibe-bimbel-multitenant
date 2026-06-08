@props(['name', 'label', 'value', 'checked' => false])

<div class="form-check">
    <input type="radio" id="{{ $name }}-{{ $value }}" name="{{ $name }}" value="{{ $value }}" @checked(old($name) === $value || $checked) {{ $attributes->class(['form-check-input', 'is-invalid' => $errors->has($name)]) }}>
    <label class="form-check-label" for="{{ $name }}-{{ $value }}">{{ $label }} @if ($attributes->has('required'))<span class="text-danger">*</span>@endif</label>
</div>
