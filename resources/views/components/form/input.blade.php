@props([
    'label' => null,
    'placeholder' => null,
    'type' => 'text',
    'name' => '',
    'error_override' => ''
])

<div class="form-group has-warning {{ $attributes->get('class') }}">
    @if (!empty($label))
        <label class="text-capitalize w-100">{{ $label }}</label>
    @endif
    <input type="{{ $type }}" class="form-control {{ $error_override ? 'is-invalid' : '' }} @if (!empty($name)) @error($name) is-invalid @enderror @endif"
        placeholder="{{ $placeholder }}" {{ $attributes->except('class') }}>

    @if ($error_override)
        <div class="invalid-feedback">
            {{ $error_override }}
        </div>
    @endif
    @if (!empty($name))
        @error($name)
            <div class="text-danger text-xs mt-1">
                {{ $errors->first($name) }}
            </div>
        @enderror
    @endif

</div>
