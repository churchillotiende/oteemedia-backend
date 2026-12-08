<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Nhif Settings">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Nhif Settings" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('nhifsettings') }}" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <input type="checkbox" class="custom-control-input" id="firstLowerLimitCheckbox" wire:model.live="activated">
        <label class="custom-control-label mb-2" for="firstLowerLimitCheckbox">Activate Amount Deduction</label>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table datatable">
                        <thead>
                            <tr>
                                <th class="text-right no-sort">ID</th>
                                <th>Lower Limit</th>
                                <th>Upper Limit</th>
                                <th class="text-nowrap">Deduction</th>
                                <th class="text-right no-sort">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($nhifs as $nhif)
                                @foreach ($nhif->fields as $field)
                                    <tr>
                                        <td>{{ $field->id }}</td>
                                        <td>{{ $field->lower_limit }}</td>
                                        <td>{{ $field->upper_limit }}</td>
                                        <td>{{ $field->monthly_premium }}</td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-action">
                                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="material-icons">more_vert</i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="{{ url('/payrollsettings/edit-nhif/' . $nhif->id) }}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                    <a class="dropdown-item" wire.click="#" onclick="return confirm('Are you sure to want to delete it?')"><i
                                                            class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-card.base>
    <x-card.base>
        <div class="col-md-6">
            <x-form.input label="Deduction Percent" type="number" step=".01" wire:model.live="deduction_percent" />
        </div>
    </x-card.base>

</x-layouts.page>
