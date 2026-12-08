<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employee P9 Forms">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employee P9 Forms" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <div class="row" style="margin-top: 10px;">
            <div class="col-md-12">
                <x-data.table>
                    <x-slot:thead>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Birth Day</th>
                        <th class="text-nowrap">Join Date</th>
                        <!-- <th>Role</th> -->
                        <th class="text-right no-sort">Action</th>
                    </x-slot>
                    <x-slot:tbody>

                        @forelse ($users as $items)
                            <tr>
                                <td>{{ $items->emp_id }}</td>
                                <td>

                                    {{ $items->name }}

                                </td>
                                <td>{{ $items->email }}</td>
                                <td>{{ $items->birthDate }}</td>
                                <td>{{ $items->created_at }}</td>
                                <td class="btn btn-secondary btn-sm"><a href="{{ url('/payroll-p9/view/' . $items->id) }}">View P9</a>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    No employees were found
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </div>
        </div>
        <x-nav.pagination>
            {{ $users->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
