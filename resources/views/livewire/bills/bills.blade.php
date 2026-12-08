<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Bills">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Bills" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('bill.edit') }}" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Reference No</th>
                <th>Supplier</th>
                <th>Note</th>
                <th>Amount</th>
                <th>OutStanding</th>
                <th>Date</th>
                <th>Due Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                {{-- @forelse ($clients as $client)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->contact_person }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone_number }}</td>
                        <td>{{ $client->tax_id }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown"
                                    aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('client.edit', $client->id) }}"><i
                                            class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    <a class="dropdown-item" href="{{ route('client.view', $client->id) }}"><i
                                            class="fa-solid fa-eye m-r-5"></i> View</a>
                                    <button class="dropdown-item" wire:click="delete({{ $client->id }})"><i
                                            class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No clients were found
                        </td>
                    </tr>
                @endforelse --}}
            </x-slot:tbody>
        </x-data.table>

        {{-- <x-nav.pagination>
            {{ $clients->links() }}
        </x-nav.pagination> --}}

    </x-card.base>
</x-layouts.page>
