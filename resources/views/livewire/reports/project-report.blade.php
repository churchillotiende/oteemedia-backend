<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Project Report List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Project Reports" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal"
                wire:click.prevent="exportPdf" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row" style="padding-bottom: 20px;">
            <div class="col">
                <x-form.select label="Project" wire:model.live="selectedProject">
                    <x-slot:slot>
                        <option value="">-- Select Project --</option>
                        @foreach ($existingProjects as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
            <div class="col">
                <x-form.select label="Donor" wire:model.live="selectedDonor">
                    <x-slot:slot>
                        <option value="">-- Select Donor --</option>
                        @foreach ($donorNames as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
            <div class="col">
                <x-form.select label="Partner" wire:model.live="selectedPartner">
                    <x-slot:slot>
                        <option value="">-- Select Partner --</option>
                        @foreach ($partnerNames as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
            <div class="col">
                <x-form.select label="Thematic Area" wire:model.live="selectedThematicArea">
                    <x-slot:slot>
                        <option value="">-- Select Thematic Area--</option>
                        @foreach ($thematicAreaNames as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
            <div class="col">
                <x-form.select label="Status" wire:model.live="selectedStatus">
                    <x-slot:slot>
                        <option value="">-- Select Status --</option>
                        @foreach ($existingStatus as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>

        </div>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Donor</th>
                <th>Partner</th>
                <th>Thematic Area</th>
                <th>Status</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($projects as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>
                            <ul>
                                @foreach ($item->donors as $donor)
                                    <li>{{ $donor->name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->partners as $partner)
                                    <li>{{ $partner->name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->thematicAreas as $thematicArea)
                                    <li>{{ $thematicArea->title }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $item->status }}</td>
                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $projects->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteProject" title="Are you sure you want to delete the Project?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
