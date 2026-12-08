<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Node">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Partner Regions" href="{{ route('partner.regions') }}" />
            <x-nav.crumbs.active title="Create Node" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('partner.regions') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="col-md-6">
                <x-form.input label="Name" placeholder="Node Name" wire:model="name" name="name" />
                <div style="padding-top: 10px;">
                    <x-action.button text="Submit" type="submit" />
                </div>

            </div>
        </div>
    </form>

    {{-- <div style="padding-top: 40px">
        <div style="padding-bottom: 20px">
            <x-layouts.card-title title="Sub Regional Nodes List" />
        </div>

        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Created At</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($nodes as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown"
                                    aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('partner.edit-node', $item->id) }}"><i
                                            class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    <button class="dropdown-item" data-bs-toggle="modal"
                                        data-bs-target="#delete_project"><i class="fa-regular fa-trash-can m-r-5"></i>
                                        Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </x-slot>

        </x-data.table>
    </div> --}}

    {{-- <div class="modal custom-modal fade" id="delete_project" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="form-header">
                        <h3>Delete Node</h3>
                        <p>Are you sure want to delete?</p>
                    </div>
                    <div class="modal-btn delete-action">
                        <div class="row">
                            <div class="col-6">
                                <a wire:click="delete({{ $item->id }})"
                                    class="btn btn-primary continue-btn">Delete</a>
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
