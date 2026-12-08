@props([
    'label' => null,
    'placeholder' => null,
    'type' => 'text',
    'name' => '',
    'error_override' => ''
])

<div class="form-group has-warning {{ $attributes->get('class') }}">
    <label>{{ $label }}</label>

    <textarea class="form-control {{ $error_override ? 'is-invalid' : '' }} @if (!empty($name)) @error($name) 'is-invalid' @enderror @endif"
        placeholder="{{ $placeholder ?? $label }}" {{ $attributes->except('class') }}></textarea>

    @if ($error_override)
        <div class="invalid-feedback">
            {{ $error_override }}
        </div>
    @endif
    @if (!empty($name))
        @error($name)
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    @endif

</div>
