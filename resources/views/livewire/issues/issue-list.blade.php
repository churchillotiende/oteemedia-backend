<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Issues List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Issues List" />
        </x-slot>
        <x-slot:actions>
            <div class="col">
                <x-form.select label="Status" wire:model.live="selectedStatus">
                    <x-slot:slot>
                        <option>-- Select Status --</option>
                        <option value="Created">Created</option>
                        <option value="Resolved">Resolved</option>
                        <option value="Read">Read</option>
                    </x-slot>
                </x-form.select>
            </div>
            <div class="col" style="margin-top: 25px;">
                <x-action.create-link href="{{ route('project.issues-create') }}" title="Submit Issue" />
            </div>

        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Project Name</th>
                <th>Issue Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Priority</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($issues as $item)
                    <tr>
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $item->project?->name }}</td>
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $item->name }}</td>
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $item->description }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->priority }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('project.issues-create', $item->id) }}"><i class="fa-solid fa-pencil m-r-5"></i>
                                        Edit</a>
                                    <button class="dropdown-item" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteIssue"><i
                                            class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $issues->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteIssue" title="Are you sure you want to delete the Issue?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
