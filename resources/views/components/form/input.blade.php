@props(['name', 'label', 'type' => 'text', 'value' => null, 'placeholder' => null])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }} @if ($attributes->has('required'))<span class="text-danger">*</span>@endif</label>
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        @if ($type !== 'file') value="{{ old($name, $value) }}" @endif
        placeholder="{{ $placeholder }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
    >
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
