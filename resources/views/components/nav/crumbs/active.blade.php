{{-- @props(['title'])

<li class="breadcrumb-item active" aria-current="page">{{ $title }}</li> --}}

@props(['title'])

@php
    // Get the current URL path
    $currentPath = request()->path();

    // Extract the last part of the path (usually the page title)
    $currentPageTitle = explode('/', $currentPath);
    $currentPageTitle = end($currentPageTitle);
@endphp

{{-- Compare the current page title with the title passed to the component --}}
@if ($title === $currentPageTitle)
    <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
@else
    <li class="breadcrumb-item">{{ $title }}</li>
@endif
