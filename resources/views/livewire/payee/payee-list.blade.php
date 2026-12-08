<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payee List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payee List" />
        </x-slot>
    </x-layouts.page-header>
    <div class="content container-fluid">
        <div hidden class="form-group">
            <div class="row col-md-8">
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-secondary btn-block"> Refresh </button>
                </div>
                <div class="col-md-2">
                    <button type="reset" class="btn border btn-sm btn-block"> + New </button>
                </div>
                <div class="col-md-2">
                    <button type="reset" class="btn btn-danger btn-sm btn-block"> Delete </button>
                </div>
                <div class="col-md-2">
                    <button type="reset" class="btn border  btn-sm btn-block"> Export </button>
                </div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table datatable">
                        <thead>
                            <tr>
                                <th><label>
                                        <input type="checkbox" name="myCheckbox">
                                    </label></th>
                                <th>Lower Limit</th>
                                <th>Upper Limit</th>
                                <th>Deduction(%)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payees as $payee)
                                <tr>
                                    <td></td>
                                    <td>{{ $payee->lower_limit }}</td>
                                    <td>{{ $payee->upper_limit }}</td>
                                    <td>{{ $payee->deduction }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ url('/payee/edit/' . $payee->id) }}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                <a class="dropdown-item" wire:click="delete({{ $payee->id }})" onclick="return confirm('Are you sure to want to delete it?')"><i
                                                        class="fa fa-trash-o m-r-5"></i> Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $payee->validate_from }}</td>
                                    <td>{{ $payee->validate_to }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.page>
