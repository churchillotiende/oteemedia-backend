@props([
    'label' => null,
    'name' => '',
    'error_override' => ''
])

<div class="form-group has-warning {{ $attributes->get('class') }}">
    <label>{{ $label }}</label>
    <select class="form-control form-select {{ $error_override ? 'is-invalid' : '' }} @if (!empty($name) && $errors->has($name)) is-invalid @endif" {{ $attributes->except('class') }}>
        {{ $slot }}
    </select>

    @if ($error_override)
        <div class="invalid-feedback">
            {{ $error_override }}
        </div>
    @endif
    @if (!empty($name))
        @error($name)
            <div class="invalid-feedback">
                {{ $errors->first($name) }}
            </div>
        @enderror
    @endif

</div>
