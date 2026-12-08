<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Projects">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Projects List" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Thematic Area</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($projects as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        {{-- <td>
                            <ul>
                                @foreach ($item->donors as $donor)
                                    <li>{{ $donor->name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->partners as $partner)
                                    <li>{{ $partner->name }}</li>
                                @endforeach
                            </ul>
                        </td> --}}
                        <td>
                            <ul>
                                @foreach ($item->thematicAreas as $thematicArea)
                                    <li>{{ $thematicArea->title }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $item->start_date }}</td>
                        <td>{{ $item->end_date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    <a class="dropdown-item" href="{{ route('partner.task-list', $item->id) }}"><i class="fa-solid fa-eye m-r-5"></i> Tasks</a>
                                    <a class="dropdown-item" href="{{ route('partner.milestone', $item->id) }}"><i class="fa-solid fa-eye m-r-5"></i>Milestone</a>

                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $projects->links() }}
    </x-nav.pagination>

</x-layouts.page>
