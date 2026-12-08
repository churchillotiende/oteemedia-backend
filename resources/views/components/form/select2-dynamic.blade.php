@props(['id', 'label' => null, 'description' => null, 'name' => '', 'error_override' => ''])

<div class="form-group has-warning {{ $attributes->get('class') }}" wire:key="{{ strval(Str::uuid()) }}">
    <label>{{ $label }}</label>
    @isset($description)
        <div style="font-size: small;">{{ $description }}</div>
    @endisset
    <select id="{{ $id }}" class="form-control form-select {{ $error_override ? 'is-invalid' : '' }} @if (!empty($name) && $errors->has($name)) is-invalid @endif"
        x-data="" x-init="jQuery('#{{ $id }}').select2({ tags: true });
        jQuery('#{{ $id }}').on('change', function(e) {
            let data = $('#{{ $id }}').select2('val');
            @this.set('{{ $name }}', data);
        });" {{ $attributes->except('class') }}>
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
