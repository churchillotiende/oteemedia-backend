<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Banks">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Bank" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('banks.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Bank Name
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $bank->name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Code
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $bank->code }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Swift
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $bank->swift }}
                        </div>
                    </div>

                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <h4>Branches</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Branch Name </th>
                    <th>Branch Code </th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($bank->bankBranches as $branch)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $branch->branch_name }}</td>
                            <td>{{ $branch->branch_code }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                No branches were found
                            </td>
                        </tr>
                    @endforelse

                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
    </main>
</x-layouts.page>
