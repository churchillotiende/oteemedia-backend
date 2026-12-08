<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employment Types">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employment Types" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('type-of-employment.edit') }}" />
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
                                <th>Employment Type</th>
                                <th class="text-right no-sort">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($type_of_employments as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->name }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ route('type-of-employment.edit', $data->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                                <button class="dropdown-item" wire:click="confirmDelete({{ $data->id }})" data-bs-toggle="modal"
                                                    data-bs-target="#deleteTypeOfEmployment"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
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

    <x-layouts.modal id="deleteTypeOfEmployment" title="Are you sure you want to delete the employment type?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>

</x-layouts.page>
