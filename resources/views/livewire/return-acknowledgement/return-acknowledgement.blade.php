<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Return Acknowledgement">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Return Acknowledgement" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('return-acknowledgement.create') }}" title="Create Return Acknowledgement" />
        </x-slot>

    </x-layouts.page-header>

    @if (session()->has('success'))
        <x-alerts.success title="Node:" text="{{ session()->get('success') }}" />
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>Account No</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Balance</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        {{-- @forelse ($accountTypes as $accountType)
                            <tr>
                                <td>{{ $accountType->name }}</td>
                                <td>{{ $accountType->category }}</td>
                                <td class="text-end">
                                    <div class="dropdown dropdown-action">
                                        <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown"
                                            aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item"
                                                href="{{ route('account-type.edit', $accountType->id) }}"><i
                                                    class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                            <button class="dropdown-item" wire:click="delete({{ $accountType->id }})"><i
                                                    class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                        </div>
                                    </div>
                                </td>


                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    No Account Types were found
                                </td>
                            </tr>
                        @endforelse --}}

                        {{-- <tr>
                            <td>Name</td>
                            <td>Category</td>
                            <td class="text-end">
                                <div class="dropdown dropdown-action">
                                    <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown"
                                        aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i>
                                            Edit</a>
                                        <a class="dropdown-item" href="#"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr> --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.page>
