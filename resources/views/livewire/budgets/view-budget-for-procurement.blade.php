<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Budgets">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Budget" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('budgets.index') }}" />
            <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal" data-bs-target="#changeBudgetStatus" />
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
                            {{ $budget->department?->name }}
                        </div>
                    </div>
                    @if ($budget->project_id != null)
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Project
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $budget->project?->name }}
                            </div>
                        </div>
                    @endif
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
                            {{ numberFormat($budget->amount) }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Created On
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $budget->created_at->toDateTimeString() }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Status
                        </div>
                        <div class="col-8 col-md-8 py-2">

                            @if ($budget->approved_by_directors)
                                <span class="badge bg-inverse-success">Approved</span>
                            @else
                                <span class="badge bg-inverse-warning">Pending</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>

        <div class="py-2"></div>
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
        <div class="py-2"></div>

        <x-card.base>
            <h4>Budget Items</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Item </th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Sub Total</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($budget->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['item'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ $item['unit_price'] }}</td>
                            <td>{{ $item['quantity'] * $item['unit_price'] }}</td>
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
        <div class="py-2"></div>

        <x-card.base>
            <h4>Approvals</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>User</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Notes</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($budget->approvals as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->approvedBy?->first_name }} {{ $item->approvedBy?->surname }}</td>
                            <td>{{ $item->department }}</td>
                            <td>

                                @if ($item->status == 'approved')
                                    <span class="badge bg-inverse-success">Approved</span>
                                @else
                                    <span class="badge bg-inverse-danger">Rejected</span>
                                @endif
                                {{ $item->created_at->toDateTimeString() }}
                            </td>
                            <td>{{ $item->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                This Purchase Order has not been approved.
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>

        <x-layouts.modal id="changeBudgetStatus" title="Approve Budget" size="lg">
            <form class="" wire:submit.prevent="changeBudgetStatus">
                <div class="row hidden">
                    <div class="col-md-12">
                        <x-form.input label="Budget Id" wire:model="budget_id" disabled />
                    </div>
                </div>
                <br>
                <div class="row">
                    <x-form.select label="Status" wire:model="status" name="status">
                        <option value="">Select Status</option>
                        <option value="approved">Approve</option>
                        <option value="rejected">Reject</option>
                    </x-form.select>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <x-form.textarea label="Notes" placeholder="notes" wire:model="status_notes" name="status_notes" />
                    </div>
                </div>
                <br>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                    <x-action.button text="Submit" icon="fa-solid fa-paper-plane" type="submit" />
                </div>
            </form>
        </x-layouts.modal>
</x-layouts.page>
