@props(['href' => '#deleteRecordModal', 'icon' => 'fa-solid fa-trash', 'title' => 'Delete'])

<a class="dropdown-item text-danger" href="{{ $href }}" data-bs-target="{{ $href }}" data-bs-toggle="modal" {{ $attributes->except('class') }}>
    <i class="{{ $icon }} m-r-5"></i>
    {{ $title }}
</a>
