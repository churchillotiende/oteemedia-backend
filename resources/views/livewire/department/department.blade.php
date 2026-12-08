<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Departments">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Departments" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('form/department') }}" title="Add Department" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <div>
                    <table class="table table-striped custom-table mb-0 datatable">
                        <thead>
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th>Department Name</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departments as $key => $items)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td hidden class="id">{{ $items->id }}</td>
                                    <td class="department" name="department" wire:model.defer="department">
                                        {{ $items->name }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-bs-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="{{ url('/department/edit/' . $items->id) }}" class="dropdown-item  edit_department" href="#" data-toggle="modal"
                                                    data-target="#edit_department"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                <button class="dropdown-item" wire:click="confirmDelete({{ $items->id }})" data-bs-toggle="modal"
                                                    data-bs-target="#deleteDepartment"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        No Departments were found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-card.base>

    <x-layouts.modal id="deleteDepartment" title="Are you sure you want to delete the department?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>

</x-layouts.page>
