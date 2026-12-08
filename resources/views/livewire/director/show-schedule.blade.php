<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $schedule?->title }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="schedule" href="{{ route('schedules.index') }}" />
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('schedules.index') }}" />
            @can('schedules.update')
                <x-action.edit-link href="{{ route('schedule.edit', $schedule->id) }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <main class="row gap-1">
        <x-card.base>
            <h4>Base Data</h4>
            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Schedule
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $schedule->title }}
                </div>
            </div>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Department
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $schedule->department?->name }}
                </div>
            </div>
            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Time
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $schedule->time }}
                </div>
            </div>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Description
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {!! $schedule->description !!}
                </div>
            </div>
        </x-card.base>

        @if ($media_path)
            <div class="row g-2">
                <object style="width: 100%; height: 90vh" type="application/pdf" data="{{ \Storage::url($media_path) }}"></object>
            </div>
        @endif

    </main>
</x-layouts.page>
