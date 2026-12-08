<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Budgets">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Budget List" href="{{ route('project.budget') }}" />
            <x-nav.crumbs.active title="View Budget" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" wire:click="approveBudget({{ $budget->id }})" />
        </x-slot>
    </x-layouts.page-header>
    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Budget Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $budget->reference_number }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Department
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $budget->reference_number }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $budget->date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $budget->amount }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
        @if ($budget->notes)
            <x-card.base>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Notes
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $budget->notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.base>
        @endif
        <x-card.base>
            <h4>Budget Items</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Item </th>
                    <th>Amount</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($budget->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['item'] }}</td>
                            <td>{{ $item['unit_price'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                No budget item were found
                            </td>
                        </tr>
                    @endforelse

                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
        <x-card.base>
            <h4>Approvals</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Approved By </th>
                    <th>Department</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($budget->approvals as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->approvedBy?->first_name }} {{ $item->approvedBy?->surname }}</td>
                            <td>{{ 'Department' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                This budget has not been approved.
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
</x-layouts.page>
