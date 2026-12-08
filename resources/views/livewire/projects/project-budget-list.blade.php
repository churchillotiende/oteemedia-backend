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
            <x-action.create-link href="{{ route('project.budget-create') }}" title="Create Budget" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>Budget No</th>
                <th>Budget Date</th>
                <th>Amount</th>
                <th>Project Name</th>
                <th>Status By</th>
                {{-- <th>Tax ID</th> --}}
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($budgets as $budget)
                    <tr>
                        <td>{{ $budget->reference_number }}</td>
                        <td>{{ $budget->date }}</td>
                        <td>{{ $budget->amount }}</td>
                        <td>{{ $budget->project->name }}</td>
                        <td>
                            @if ($budget->status == 'approved')
                                {{ $budget->approvedBy->first_name }} {{ $budget->approvedBy->surname }}
                            @elseif($budget->status == 'rejected')
                                {{ $budget->rejectedBy->first_name }} {{ $budget->rejectedBy->surname }}
                            @else
                                {{ 'N/A' }}
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('project.budget-edit', $budget->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    <a class="dropdown-item" href="{{ route('project.budget-view', $budget->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    <button class="dropdown-item" wire:click="delete({{ $budget->id }})"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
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
</x-layouts.page>
