@props(['text' => '', 'border' => false])
<td class="px-2 py-2 text-xs whitespace-nowrap font-light text-left {{ $border ? 'border border-black/50' : 'first:rounded-l-lg last:rounded-r-lg' }} {{ $attributes->get('class') }}"
    {{ $attributes->except('class') }}>
    {{ $text }}
</td>
