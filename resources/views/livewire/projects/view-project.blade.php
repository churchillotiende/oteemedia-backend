<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="View Project">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Project List" href="{{ route('project.list') }}" />
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            {{-- <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printPage" /> --}}
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" id="printButton" />
        </x-slot>

    </x-layouts.page-header>

    <main class="row gap-1">
        <x-card.base>
            <h4>Project Details</h4>
            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Name
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $project->name }}
                </div>
            </div>
            @if (isset($project->donors))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Donor(s)
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        <ul>
                            @foreach ($project->donors as $donor)
                                <li>{{ $donor->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (isset($project->partners))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Partner(s)
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        <ul>
                            @foreach ($project->partners as $partner)
                                <li>{{ $partner->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
            @foreach ($project->employees as $employee)
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Employees:
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $employee->name }}
                    </div>
                </div>
            @endforeach
            @if (isset($project->thematicAreas))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Thematic Area
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        <ul>
                            @foreach ($project->thematicAreas as $thematicArea)
                                <li>{{ $thematicArea->title }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (isset($project->start_date))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Start Date
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $project->start_date }}
                    </div>
                </div>
            @endif
            @if (isset($project->end_date))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        End Date
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $project->end_date }}
                    </div>
                </div>
            @endif

        </x-card.base>

    </main>

</x-layouts.page>
