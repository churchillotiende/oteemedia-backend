<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Timesheet Report List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Timesheet Projects Reports" href="{{ route('report.timesheet') }}" />
            <x-nav.crumbs.active title="Timesheet Tasks Reports" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' wire:click.prevent="exportPdf" />
            <x-action.back-link href="{{ route('report.timesheet') }}" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row" style="padding-bottom: 20px;">
            <div class="col-3">
                <x-form.select label="Task" wire:model.live="selectedTask">
                    <x-slot:slot>
                        <option value="">-- Select Task --</option>
                        @foreach ($taskNames as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach

                    </x-slot>
                </x-form.select>
            </div>
            <div class="col-3">
                <x-form.input label="Start Date" wire:model.live="start_date" name="start_date" type="date" />
            </div>
            <div class="col-3">
                <x-form.input label="End Date" wire:model.live="end_date" name="end_date" type="date" />
            </div>

        </div>
        <x-data.table>
            <x-slot:thead>
                <th>Task Name</th>
                <th>Total Time Spent</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($tasks as $item)
                    <tr>
                        <td>{{ $item['project_name'] }} {{ $item['name'] }}</td>
                        @php
                            $hours = floor($item['duration'] / 60);
                            $minutes = $item['duration'] % 60;
                        @endphp
                        <td>{{ $hours }}h {{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}m </td>

                    </tr>
                @endforeach
                <tr>
                    <td><strong>Total Duration</strong></td>
                    @php
                        $hours = floor($totalDuration / 60);
                        $minutes = $totalDuration % 60;
                    @endphp
                    <td>{{ $hours }}h {{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}m </td>
                </tr>
            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    {{-- <x-nav.pagination>
      {{ $timesheet->links() }}
    </x-nav.pagination> --}}

    <x-layouts.modal id="sendEmailModal" title="Send Timesheet via Mail" size="lg">
        <form class="row g-2" wire:submit.prevent="sendEmails">
            @foreach ($emails as $key => $email)
                <div class="col-12" key="key">
                    <x-form.input label="Email*" type="email" placeholder="Email Address" wire:model="emails.{{ $key }}" name="emails.{{ $key }}" />
                </div>
            @endforeach
            <div class="col-12">
                <x-action.button outline="1" text="Add Email" icon="fa-solid fa-plus" wire:click="addEmail" />
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Send" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>

</x-layouts.page>
