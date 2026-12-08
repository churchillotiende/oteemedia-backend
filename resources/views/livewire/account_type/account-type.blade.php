<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Account Types">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Account Types" />
        </x-slot>
        <x-slot:actions>
            {{-- <x-action.create-link href="{{ route('account-type.create') }}" title="Create Account Type" /> --}}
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
                <th>Category</th>
                {{-- <th>Has Opening Balance</th> --}}
                {{-- <th class="text-end">Actions</th> --}}
            </x-slot>
            <x-slot:tbody>
                @forelse ($accountTypes as $accountType)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $accountType->name }}</td>
                        <td>{{ $accountType->category }}</td>
                        {{-- <td>{{ $accountType->category }}</td> --}}
                        {{-- <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown"
                                    aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('account-type.edit', $accountType->id) }}"><i
                                            class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    <button class="dropdown-item" wire:click="delete({{ $accountType->id }})"><i
                                            class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td> --}}
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            No Account Types were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $accountTypes->links() }}
        </x-nav.pagination>

    </x-card.base>

</x-layouts.page>
