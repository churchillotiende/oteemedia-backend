<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Currencies">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Currencies" />
        </x-slot>
        <x-slot:actions>
            {{-- TODO::Change currency permissions --}}
            @can('accounts.create')
                <x-action.create-link href="{{ route('currency.edit') }}" />
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Currency</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($currencies as $currency)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $currency->currency }}</td>
                        <td>
                            @if ($currency->status == 'open')
                                <span class="badge bg-inverse-success">MAIN</span>
                            @elseif($currency->status == 'closed')
                                <span class="badge bg-inverse-danger">CLOSED</span>
                            @endif
                        </td>

                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('accounts.update')
                                        <a class="dropdown-item" href="{{ route('currency.edit', $currency->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('accounts.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $currency->id }})" data-bs-toggle="modal" data-bs-target="#deleteCurrency"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            No Currencies were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $currencies->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteCurrency" title="Are you sure you want to delete the currency?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
