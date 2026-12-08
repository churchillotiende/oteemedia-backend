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
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" outline='1' wire:click.prevent="exportExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal"
                wire:click="exportSalariesPdf" />
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="exportSalariesPdf" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
        </div>
        <div class="row" style="margin-top: 10px;">
            <div class="col-md-12">
                <x-data.table>
                    <x-slot:thead>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Basic Salary </th>
                        <th>Gross Salary</th>
                        <th>Payee Amount</th>
                        <th>Net Salary</th>
                    </x-slot>
                    <x-slot:tbody>

                        @forelse ($users as $items)
                            <tr>
                                <td>{{ $items?->emp_id }}</td>
                                <td>
                                    {{ $items->employee_name }}
                                </td>
                                <td>{{ $items?->basic_salary }}</td>
                                <td>{{ $items?->gross_salary }}</td>
                                <td>{{ $items?->payee_amount }}</td>
                                <td>{{ $items?->net_pay }}</td>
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
