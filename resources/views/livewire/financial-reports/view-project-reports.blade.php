<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Reports">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Project Reports" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
            </div>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Project</th>
                    <th>Budget</th>
                    <th>Amount used</th>
                    <th>Variance</th>
                    <th>Status</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $project->name }}</td>
                            <td>{{ $project->budget?->amount }}</td>
                            <td>{{ $project->expensePayments->sum('amount') }}</td>
                            <td>{{ $project->expensePayments->sum('amount') - $project->budget }}</td>
                            <td>{{ $project->status }}</td>
                            {{-- <td class="text-end">
                                <a class="dropdown-item" href="{{ route('client.view', $client->id) }}"><i
                                        class="fa-solid fa-eye m-r-5"></i> View</a>
                            </td> --}}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                No projects were found
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>

            <x-nav.pagination>
                {{ $projects->links() }}
            </x-nav.pagination>
        </x-card.base>

</x-layouts.page>
