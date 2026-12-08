<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employees">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employees" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('bankssettings') }}" title="Add Bank" />
        </x-slot>
    </x-layouts.page-header>

    <!-- Page Content -->
    <div class="content container-fluid">
        <div class="row" style="margin-top: 10px;">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table datatable">
                        <thead>
                            <tr>

                                <th>Bank Name Test</th>
                                <th>Bank Code</th>
                                <th>Branch</th>
                                <th>Branch Code</th>
                                <th class="text-nowrap">Swift</th>
                                <th class="text-right no-sort">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($banks as $bank)
                                <tr>
                                    <td>{{ $bank->bank }}</td>
                                    <td>{{ $bank->bank_code }}</td>
                                    <td>
                                        <ul>
                                            @foreach ($bank->branches as $data)
                                                <li>{{ $data->name }}</li>
                                            @endforeach
                                            <ul>
                                    </td>
                                    <td>
                                        <ul>
                                            @foreach ($bank->branches as $data)
                                                <li>{{ $data->code }}</li>
                                            @endforeach
                                            <ul>
                                    </td>
                                    <td>{{ $bank->swift }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="{{ url('/banks/edit/' . $bank->id) }}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                <a class="dropdown-item" wire:click="delete({{ $bank->id }})" onclick="return confirm('Are you sure to want to delete it?')"><i
                                                        class="fa fa-trash-o m-r-5"></i> Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /Page Content -->
        <!-- </div> -->
        <!-- /Page Wrapper -->
</x-layouts.page>
