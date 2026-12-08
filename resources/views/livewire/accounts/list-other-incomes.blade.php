<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Post Other Income">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Other Income" />
        </x-slot>
        <x-slot:actions>
            @can('other_incomes.create')
                <x-action.create-link href="{{ route('other-income.edit') }}" />
            @endcan
            @can('other_incomes.export')
                <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" outline='1' wire:click.prevent="exportExcel" />
                <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' wire:click.prevent="exportPdf" />
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-1">

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to Search" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="Start Date" wire:model.live="startDate" name="startDate" type="date" />
            </div>

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="End Date" wire:model.live="endDate" name="endDate" type="date" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Project" wire:model.live="projectId" name="projectId" type="number">
                    <option value="-1">--Select Project --</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project?->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Donor" wire:model.live="donorId" name="donorId" type="number">
                    <option value="-1">--Select Donor --</option>
                    @foreach ($donors as $donor)
                        <option value="{{ $donor->id }}">{{ $donor?->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Income No</th>
                <th>Amount</th>
                <th>Donor</th>
                <th>Project</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($otherIncomes as $otherIncome)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td onclick="window.location='{{ route('other-income.edit', $otherIncome->id) }}'" style="cursor: pointer">{{ $otherIncome->reference_number }}</td>
                        <td>{{ numberFormat($otherIncome->amount) }}</td>
                        <td>{{ $otherIncome->donor?->name }}</td>
                        <td>{{ $otherIncome->project ? $otherIncome->project->name : '' }}</td>
                        <td>{{ $otherIncome->date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    @can('other_incomes.update')
                                        <a class="dropdown-item" href="{{ route('other-income.edit', $otherIncome->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('other_incomes.view')
                                        <a class="dropdown-item" href="{{ route('other-income.view', $otherIncome->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('other.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $otherIncome->id }})" data-bs-toggle="modal" data-bs-target="#deleteOtherIncome"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No incomes were found
                        </td>
                    </tr>
                @endforelse

                @if ($otherIncomes->isNotEmpty())
                    <tr>
                        <td colspan="2" class="text-lg font-weight-bold">Grand Total</td>
                        <td>{{ numberFormat($totalAmount) }}</td>
                        <td colspan="4"></td>
                    </tr>
                @endif

            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $otherIncomes->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteOtherIncome" title="Are you sure you want to delete the income?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
