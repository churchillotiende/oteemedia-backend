@props(['title', 'breadcrumbs', 'actions'])

<div class="page-header">
    <div class="row align-items-center">
        <section class="col">
            <h3 class="page-title text-capitalize">{{ $title }}</h3>
            @isset($breadcrumbs)
                <x-nav.crumbs.wrapper>
                    {{ $breadcrumbs }}
                </x-nav.crumbs.wrapper>
            @endisset
        </section>
        @if (!empty($actions))
            <div class="col-auto float-end ms-auto">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>

<x-alerts.from-session />
