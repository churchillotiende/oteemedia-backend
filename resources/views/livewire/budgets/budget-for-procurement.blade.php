<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Budgets">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Budgets" />
        </x-slot>
        <x-slot:actions>
            @can('budgets.create')
                <x-action.create-link href="{{ route('budget.edit') }}" />
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>

        <div class="row">
            <div class="col-md-3">
                <x-form.input label="Search" wire:model.live.debounce.750ms="search" placeholder="Type to search" />
            </div>
            <div class="col-md-3">
                <x-form.select label="Filter by department" wire:model.live.debounce.750ms="department_id">
                    <x-slot:slot>
                        <option>-- Select department --</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </x-slot>
                </x-form.select>
            </div>
            <div class="col-md-3">
                <x-form.select label="Filter by project" wire:model.live.debounce.750ms="project_id">
                    <x-slot:slot>
                        <option>-- Select project --</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </x-slot>
                </x-form.select>
            </div>
            <div class="col-md-3">
                <x-form.select label="Filter by status" wire:model.live.debounce.750ms="status">
                    <x-slot:slot>
                        <option>-- Select Status --</option>
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                        <option value="cancelled">Cancelled</option>
                    </x-slot>
                </x-form.select>
            </div>
        </div>

        <div class="py-2"></div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Budget No</th>
                <th>Department</th>
                <th>Project</th>
                <th>Budget Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($budgets as $budget)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $budget->reference_number }}</td>
                        <td>{{ $budget->department?->name }}</td>
                        <td>{{ $budget->project?->name }}</td>
                        <td>{{ $budget->date }}</td>
                        <td>{{ numberFormat($budget->amount) }}</td>
                        <td>
                            @if ($budget->approved_by_directors)
                                <span class="badge bg-inverse-success">approved</span>
                            @else
                                <span class="badge bg-inverse-warning">pending</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    {{-- @if ($budget->department)
                                        @can('budgets.update')
                                            <a class="dropdown-item" href="{{ route('budget.edit', $budget->id) }}"><i
                                                    class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                        @endcan
                                    @endif --}}
                                    @can('budgets.view')
                                        <a class="dropdown-item" href="{{ route('procurement-budgets.view', $budget->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    {{-- @can('budgets.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $budget->id }})"
                                            data-bs-toggle="modal" data-bs-target="#deleteBudget"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan --}}
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            No budgets were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $budgets->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteBudget" title="Are you sure you want to delete this budget?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
