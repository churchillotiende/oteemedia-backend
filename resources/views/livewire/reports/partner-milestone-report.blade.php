<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Milestone Report">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Milestone Report" />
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
                <x-form.select label="Milestone" wire:model.live="selectedMilestone">
                    <x-slot:slot>
                        <option value="">-- Select Milestone --</option>
                        @foreach ($existingMilestones as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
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

            {{-- <div class="col">
                <x-form.select label="Status" wire:model.live="selectedStatus">
                    <x-slot:slot>
                        <option value="">-- Select Status --</option>
                        @foreach ($existingStatus as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
        @endforeach

        </x-slot>
        </x-form.select>
      </div> --}}

        </div>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Description</th>
                <th>Project</th>
                <th>Start Date</th>
                <th>End Date</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($milestones as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>
                            {{ $item->description }}
                        </td>
                        <td>
                            {{ $item->project->name }}
                        </td>
                        <td>{{ $item->start_date }}</td>
                        <td>{{ $item->end_date }}</td>

                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $milestones->links() }}
    </x-nav.pagination>

</x-layouts.page>
