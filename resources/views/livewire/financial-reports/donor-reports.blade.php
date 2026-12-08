<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Donors">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Donors" />
        </x-slot>
        <x-slot:actions>

        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Name</th>
                <th>Total Grants</th>
                <th>Projects</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($donors as $donor)
                    <tr onclick="window.location='{{ route('donor-account', $donor->id) }}'" style="cursor: pointer">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $donor->name }}</td>
                        <td>{{ $donor->grants->sum('amount') }}</td>
                        <td>{{ count($donor->projects) }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    @can('donors.view')
                                        <a class="dropdown-item" href="{{ route('donor-account', $donor->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan

                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No donors were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $donors->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
