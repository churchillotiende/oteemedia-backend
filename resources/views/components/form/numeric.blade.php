@props(['id', 'label' => null, 'placeholder' => null, 'name' => '', 'error_override' => ''])

<div class="form-group has-warning {{ $attributes->get('class') }}" wire:key="{{ strval(Str::uuid()) }}">
    @if (!empty($label))
        <label class="text-capitalize w-100">{{ $label }}</label>
    @endif
    <input type="text" id="{{ $id }}"
        class="form-control {{ $error_override ? 'is-invalid' : '' }} @if (!empty($name)) @error($name) is-invalid @enderror @endif" placeholder="{{ $placeholder }}"
        {{ $attributes->except('class') }} x-data="{ value: $wire.entangle('{{ $name }}'), autonumeric: undefined }" x-init="const elem = document.querySelector('#{{ $id }}');
        autonumeric = new AutoNumeric(elem);" x-on:input="value = autonumeric.getNumber();">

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
