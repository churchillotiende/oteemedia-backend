<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employee Salaries">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employee Salaries" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row" style="display:flex;justify-content:space-between">
            <div class="pb-2 col-md-8 col-xl-3">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3" style="margin-right:-140px;">
                <x-action.button text="Email all" wire:click.prevent="sendEmailToAll" />
            </div>
        </div>

        <div class="row" style="margin-top: 10px;">
            <div class="col-md-12">
                <x-data.table>
                    <x-slot:thead>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Birth Day</th>
                        <th class="text-nowrap">Gender</th>
                        <!-- <th>Role</th> -->
                        <th class="text-right no-sort">Action</th>
                    </x-slot>
                    <x-slot:tbody>

                        @forelse ($payroll_data as $items)
                            <tr>
                                <td>{{ $items->employee?->emp_id }}</td>
                                <td>
                                    <h2 class="table-avatar">
                                        <a href="{{ url('/employees/all/employee/view/profile/' . $items?->id) }}">{{ $items->employee?->name }}<span></span></a>
                                    </h2>
                                </td>
                                <td>{{ $items->employee?->email }}</td>
                                <td>{{ $items->employee?->birthDate }}</td>
                                <td>{{ $items->employee?->gender?->name }}</td>
                                <td class=""><a href="{{ url('/payroll/salary-view/' . $items->id) }}">View
                                        Payslip</a>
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
            {{ $payroll_data->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
