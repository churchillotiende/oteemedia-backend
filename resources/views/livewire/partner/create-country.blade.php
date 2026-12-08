<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Country">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Partner Regions" href="{{ route('partner.regions') }}" />
            <x-nav.crumbs.active title="Create Country" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('partner.regions') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="col-md-6">
                <x-form.input label="Name" placeholder="Country Name" wire:model="name" name="name" />
                <div style="padding-top: 10px;">
                    <x-action.button text="Submit" type="submit" />
                </div>

            </div>
        </div>
    </form>

    <div style="padding-top: 40px">
        <div style="padding-bottom: 20px">
            <x-layouts.card-title title="Countries List" />
        </div>

        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Created At</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>

                @foreach ($countries as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('partner.edit-country', $item->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    <a class="dropdown-item" href="#" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal"
                                        data-bs-target="#deleteCountry"><i class="fa-regular fa-trash-can m-r-5"></i>
                                        Delete</a>
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </x-slot>

        </x-data.table>
    </div>

    <x-layouts.modal id="deleteCountry" title="Are you sure you want to delete the country?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
            {{-- <a wire:click="delete" class="btn btn-primary continue-btn">Delete</a> --}}
        </div>

    </x-layouts.modal>

    {{-- <div class="modal custom-modal fade" id="delete_project" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="form-header">
                        <h3>Delete Country</h3>
                        <p>Are you sure want to delete?</p>
                    </div>
                    <div class="modal-btn delete-action">
                        <div class="row">
                            <div class="col-6">
                                <a wire:click="delete" class="btn btn-primary continue-btn">Delete</a>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-bs-dismiss="modal"
                                    class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

</x-layouts.page>
