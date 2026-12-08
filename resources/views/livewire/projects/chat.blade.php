<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Chat">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Chat" />
        </x-slot>

    </x-layouts.page-header>

    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Thematic Area</th>
                            <th>Start Date</th>
                            <th>End Date</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($projects))
                            @foreach ($projects as $item)
                                <tr wire:click="discuss({{ $item->id }})" style="cursor: pointer;">
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->description }}</td>
                                    @foreach ($item->thematicAreas as $t_a)
                                        <td>{{ $t_a->title }}</td>
                                    @endforeach
                                    <td>{{ $item->start_date }}</td>
                                    <td>{{ $item->end_date }}</td>

                                </tr>
                            @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.page>
