<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Timesheet Report List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Timesheet Reports" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' wire:click.prevent="exportPdf" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row" style="padding-bottom: 20px;">
            <div class="col-md-4">
                <x-form.select label="Employee" wire:model.live="selectedEmployee">
                    <x-slot:slot>
                        <option value="">-- Select Employee --</option>
                        @foreach ($employeeNames as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                    </x-slot>
                </x-form.select>
            </div>
            <div class="col-md-4">
                <x-form.select label="Project" wire:model.live="selectedProject">
                    <x-slot:slot>
                        <option value="">-- Select Project --</option>
                        @foreach ($projectNames as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                    </x-slot>
                </x-form.select>
            </div>
            <div class="col-md-4">
                <x-form.input label="Start Date" type="date" wire:model.live="startDate" />
            </div>
            <div class="col-md-4">
                <x-form.input label="End Date" type="date" wire:model.live="endDate" />
            </div>
        </div>
        <x-data.table>
            <x-slot:thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Project Name</th>
                    <th>Total Time Spent</th>
                </tr>
            </x-slot>
            <x-slot:tbody>
                @foreach ($timesheet->groupBy('user_name') as $userName => $projects)
                    @foreach ($projects as $index => $project)
                        <tr onclick="window.location='{{ route('report.timesheet.tasks', ['id' => $project['project_id'], 'user_id' => $project['user_id']]) }}'"
                            style="cursor: pointer;">
                            @if ($index === 0)
                                <td rowspan="{{ $projects->count() }}">{{ $userName }}</td>
                            @endif
                            <td>{{ $project['project_name'] }}</td>
                            <td>
                                @php
                                    // Assuming $project->total_duration is in minutes
                                    $hours = floor($project['total_duration'] / 60);
                                    $minutes = $project['total_duration'] % 60;
                                    $formattedDuration = sprintf('%02d:%02d', $hours, $minutes);
                                @endphp
                                {{ $formattedDuration }}
                            </td>

                        </tr>
                    @endforeach
                @endforeach
            </x-slot:tbody>
        </x-data.table>
    </x-card.base>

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
