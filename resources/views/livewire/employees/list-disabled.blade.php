<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employees">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employees" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" outline='1' wire:click.prevent="exportExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal"
                wire:click.prevent="exportEmployeesPdf" />
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="#" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-1">

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="email" placeholder="Type to search">
                    <option value="" selected>-- Select Email --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->email }}">{{ $user->email }}</option>
                    @endforeach
                </x-form.select>
            </div>

        </div>
        <div class="row" style="margin-top: 10px;">
            <div class="col-md-12">
                <x-data.table>
                    <x-slot:thead>
                        <th>
                            <input type="checkbox" wire:model="selectAll" wire:click="toggleSelectAll" />
                        </th>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date Disabled</th>
                        <th>Reason</th>
                    </x-slot>
                    <x-slot:tbody>

                        @forelse ($users as $items)
                            <tr>
                                <td>
                                    <input type="checkbox" wire:model="selectedUsers.{{ $items->id }}" value="{{ $items->id }}" wire:click="toggleSelectedEmployees">
                                </td>
                                <td>{{ $items->emp_id }}</td>
                                <td>
                                    {{ $items->name }}
                                </td>
                                <td>{{ $items->email }}</td>

                                <td>{{ $items->deactivated_at }}</td>

                                <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $items->reason_why_disabled }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    No employees were found
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </div>
        </div>
        <x-nav.pagination>
            {{ $users->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
