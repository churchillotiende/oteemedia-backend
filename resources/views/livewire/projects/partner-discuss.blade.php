<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Chat">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Chat" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Description</th>
                <th>Thematic Area</th>
                <th>Start Date</th>
                <th>End Date</th>
            </x-slot>
            <x-slot:tbody>
                @if (isset($projects))
                    @foreach ($projects as $item)
                        <tr wire:click="discuss({{ $item->id }})" style="cursor: pointer;">
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>
                                <ul>
                                    @foreach ($item->thematicAreas as $thematicArea)
                                        <li>{{ $thematicArea->title }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>{{ $item->start_date }}</td>
                            <td>{{ $item->end_date }}</td>

                        </tr>
                    @endforeach
                @endif

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>

</x-layouts.page>
