@props([
    'label' => null,
    'name' => '',
    'error_override' => ''
])

<div>
    <div class="col-12 pt-2 col-md-4 col-lg-3 d-flex">
        <label class="custom_check">
            <input type="checkbox" {{ $attributes->except('class') }} />
            <span class="checkmark"></span>
        </label>
        <div class="px-3 pt-1 text-nowrap d-flex flex-column">
            <span>{{ $label }}</span>
        </div>
    </div>
    @if (!empty($name))
        @error($name)
            <div class="text-danger text-xs mt-1">
                {{ $errors->first($name) }}
            </div>
        @enderror
    @endif
    @if ($error_override)
        <div class="text-danger text-xs mt-1">
            {{ $error_override }}
        </div>
    @endif
</div>
