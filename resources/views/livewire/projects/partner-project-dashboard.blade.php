<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Project">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Project Home" />
        </x-slot>

    </x-layouts.page-header>

    <div class="row">
        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="card dash-widget">
                <div class="card-body">
                    <span class="dash-widget-icon"><i class="fa-solid fa-cubes"></i></span>
                    <div class="dash-widget-info">
                        <h3>{{ $active_projects }}</h3>
                        <span>Active Projects</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="card dash-widget">
                <div class="card-body">
                    <span class="dash-widget-icon"><i class="fa-solid fa-dollar-sign"></i></span>
                    <div class="dash-widget-info">
                        <h3>{{ $completed_projects }}</h3>
                        <span>Completed Projects</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="card dash-widget">
                <div class="card-body">
                    <span class="dash-widget-icon"><i class="fa-solid fa-user"></i></span>
                    <div class="dash-widget-info">
                        <h3>{{ $inactive_projects }}</h3>
                        <span>Inactive Projects</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
            <div class="card dash-widget">
                <div class="card-body">
                    <span class="dash-widget-icon"><i class="fa-regular fa-gem"></i></span>
                    <div class="dash-widget-info">
                        <h3>{{ $open_tasks }}</h3>
                        <span>Open Tasks</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Donor</th>
                <th>Partner</th>
                <th>Thematic Area</th>
                <th>Status</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($projects as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>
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
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->thematicAreas as $thematicArea)
                                    <li>{{ $thematicArea->title }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $item->status }}</td>
                    </tr>
                @endforeach
            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $projects->links() }}
    </x-nav.pagination>

</x-layouts.page>
