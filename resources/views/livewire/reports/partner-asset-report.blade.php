<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Asset Report List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Asset Reports" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Send Email" icon="fa-regular fa-envelope" outline='1' wire:click.prevent="sendEmail" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal"
                wire:click.prevent="exportPdf" />
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" id="printButton" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row" style="padding-bottom: 20px;">
            <div class="col">
                <x-form.select label="Asset" wire:model.live="selectedAsset">
                    <x-slot:slot>
                        <option value="">-- Select Asset --</option>
                        @foreach ($existingAssets as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
            <div class="col">
                <x-form.select label="Model Number" wire:model.live="selectedModelNumber">
                    <x-slot:slot>
                        <option value="">-- Select Model Number --</option>
                        @foreach ($existingModelNumbers as $item)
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
                <th>Model Number</th>
                <th>Purchase Date</th>
                <th>Warranty</th>
                <th>Warranty End</th>
                <th>Amount</th>
                <th>Status</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($assets as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->model }}</td>
                        <td>{{ $item->purchase_date }}</td>
                        <td>{{ $item->warrenty_duration }}</td>
                        <td>{{ $item->warrenty_end_date }}</td>
                        <td>{{ $item->purchase_amount }}</td>
                        <td>{{ $item->status }}</td>

                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $assets->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteProject" title="Are you sure you want to delete the Project?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
