@props(['text' => '', 'wrap' => false, 'border' => false])
<th class="px-2 py-2 text-xs {{ $wrap ? 'whitespace-normal' : 'whitespace-nowrap' }} font-normal text-left {{ $border ? 'border border-black/50' : 'first:rounded-l-lg last:rounded-r-lg' }} {{ $attributes->get('class') }}"
    {{ $attributes->except('class') }}>
    {{ $text }}
</th>
