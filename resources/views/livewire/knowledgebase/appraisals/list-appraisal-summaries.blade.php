<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Appraisals">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Appraisals List" />
        </x-slot>
        <x-slot:actions>
            {{-- <x-action.create-link href="{{ route('knowledgebase.summary.edit') }}" title="New" /> --}}
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Desired Deadline</th>

                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td> {{ $record->id }} </td>
                        <td>{{ $record->subject }}</td>
                        <td>{!! nl2br(substr($record->description, 0, 20)) !!}...</td>
                        <td>{{ $record->desired_deadline }}</td>
                        <x-data.td-action-dropdown>

                            {{-- @can('do-supervisor-actions') --}}
                            {{-- <x-data.td-action-link icon="fa-solid fa-eye" title="View"
                                href="{{ route('appraisal.show', $record->id) }}" /> --}}
                            {{-- @endcan
                                @can('do-employee-actions') --}}
                            <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('knowledgebase.summary.edit', $record->id) }}" />
                            {{-- @endcan --}}

                            {{-- <x-data.td-action-link icon="fa-solid fa-bin" title="Delete"
                                href="{{ route('appraisal.show', $record->id) }}" /> --}}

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
