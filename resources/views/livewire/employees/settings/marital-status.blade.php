<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Marital Status">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Marital Status" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('marital-status.edit') }}" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table datatable">
                        <thead>
                            <tr>
                                <th class="text-right no-sort">ID</th>
                                <th>Marital Status</th>
                                <th class="text-right no-sort">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($marital_statuses as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->name }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ route('marital-status.edit', $data->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                                <button class="dropdown-item" wire:click="confirmDelete({{ $data->id }})" data-bs-toggle="modal"
                                                    data-bs-target="#deleteMaritalStatus"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-card.base>

    <x-layouts.modal id="deleteMaritalStatus" title="Are you sure you want to delete the marital status?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>

</x-layouts.page>
