<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $template->name }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Proposal Templates" href="{{ route('proposals.templates') }}" />
            <x-nav.crumbs.active title="#{{ $template->id }}" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('proposals.templates') }}" />
            @can('proposal_templates.update')
                <x-action.edit-link href="{{ route('proposals.templates.edit') }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <div class="row g-1">
        <div class="col-12 col-md-6 col-xl-3">
            <x-dashboard.summary-card title="Proposals" icon="fa-solid fa-file-lines" value="{{ $proposalCount }}" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-dashboard.summary-card title="Target Budget" icon="fa-solid fa-bullseye" value="{{ number_format($template->budget, 2) }}" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-dashboard.summary-card title="Average Budget" icon="fa-solid fa-coins" value="{{ number_format($avgBudget, 2) }}" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-dashboard.summary-card title="Top Budget" icon="fa-solid fa-up-long" value="{{ number_format($topBudget, 2) }}" />
        </div>
    </div>

    <x-card.base>
        <div class="row g-1 d-flex align-items-end">

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="thematic_area_id" placeholder="Type to search">
                    <option value="" selected>-- Select thematic area --</option>
                    @foreach ($thematicAreas as $thematicArea)
                        <option value="{{ $thematicArea['id'] }}">{{ $thematicArea['title'] }}</option>
                    @endforeach
                </x-form.select>
            </div>
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Title</th>
                <th>Thematic Area</th>
                <th>Partner</th>
                <th class="text-end">
                    <div class="d-flex gap-2 justify-content-end" style="cursor:pointer;">
                        <span>Budget</span>
                        <span wire:click="toggleOrderingByBudget">
                            @if (!$this->order_by_budget)
                                <i class="fa-solid fa-arrows-up-down"></i>
                            @elseif($this->order_by_budget == 'ASC')
                                <i class="fa-solid fa-arrow-up-short-wide"></i>
                            @elseif($this->order_by_budget == 'DESC')
                                <i class="fa-solid fa-arrow-down-short-wide"></i>
                            @endif
                        </span>
                    </div>
                </th>
                <th>Budget Variance</th>
                <th>Status</th>
                <th>Created At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->title }}</td>
                        <td>{{ $record->thematicArea }}</td>
                        <td>{{ $record->partner }}</td>
                        <td class="text-end">{{ number_format($record->budget, 2) }}</td>
                        <td>
                            @if ($record->overBudget)
                                <span class="badge bg-inverse-danger">
                                    Over Budget: {{ number_format($record->variance, 2) }}
                                </span>
                            @else
                                <span class="badge bg-inverse-success">
                                    Under Budget: {{ number_format($record->variance, 2) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if ($record->deactivated_at)
                                <span class="badge bg-inverse-danger">disabled</span>
                            @else
                                <span class="badge bg-inverse-success">active</span>
                            @endif
                        </td>
                        <td>{{ $record->created_at }}</td>
                        <x-data.td-action-dropdown>
                            @can('proposals.update')
                                <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('proposals.show', $record->id) }}" />
                            @endcan
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $records->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
