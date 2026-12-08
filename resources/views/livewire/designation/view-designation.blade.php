<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Designations">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Designations" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('form/designation/store') }}" title="Add Designation" />
        </x-slot>
    </x-layouts.page-header>

    <!-- Page Content -->
    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table mb-0 datatable">
                        <thead>
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th>Designation </th>
                                <th>Department </th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($designations as $key => $designation)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $designation->name }}</td>
                                    <td>{{ $designation->department?->name ?? '-' }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ url('/designation/designation/edit/' . $designation->id) }}" data-toggle="modal"
                                                    data-target="#edit_designation"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                <button class="dropdown-item" wire:click="confirmDelete({{ $designation->id }})" data-bs-toggle="modal"
                                                    data-bs-target="#deleteDesignation"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        No Designations were found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-card.base>

    <x-layouts.modal id="deleteDesignation" title="Are you sure you want to delete the record?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
