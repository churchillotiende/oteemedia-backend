<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Budget Report List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Budget Reports" />
        </x-slot>
        <x-slot:actions>
            {{-- <x-action.button class="btn-sm" text="Send Email" icon="fa-regular fa-envelope" outline='1'
                wire:click.prevent="exportExcel" /> --}}
            <x-action.button class="btn-sm" text="Send Email" icon="fa-regular fa-envelope" outline='1' wire:click.prevent="sendEmail" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal"
                wire:click.prevent="exportPdf" />
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" id="printButton" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row" style="padding-bottom: 20px;">
            <div class="col">
                <x-form.select label="Project" wire:model.live="selectedProject">
                    <x-slot:slot>
                        <option value="">-- Select Project --</option>
                        @foreach ($projectNames as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
            <div class="col">
                <x-form.select label="Reference Number" wire:model.live="selectedReferenceNo">
                    <x-slot:slot>
                        <option value="">-- Select Reference Number --</option>
                        @foreach ($existingReferenceNo as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>

        </div>
        <x-data.table>
            <x-slot:thead>
                <th>Project Name</th>
                <th>Reference Number</th>
                <th>Amount</th>

                <th>Date</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($budgets as $item)
                    <tr>
                        <td>{{ $item->project->name }}</td>
                        <td>
                            {{ $item->reference_number }}
                        </td>
                        <td>
                            {{ $item->amount }}
                        </td>

                        <td>{{ $item->date }}</td>

                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $budgets->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteProject" title="Are you sure you want to delete the Project?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
