<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Period">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Period" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('leave.periods.view') }}" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <x-card.base>

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form action="{{ route('nssfsettings.store') }}" method="POST">
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="row" style="display:flex">
                                <div class="col-md-6">
                                    <x-form.input label="Leave Period Name" type="text" wire:model="leave_period_name" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Start Date" type="date" wire:model="leave_period_start_date" name="leave_period_start_date" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <x-form.input label="End Date" type="date" wire:model="leave_period_end_date" name="leave_period_end_date" />
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="col-row">
                            <x-form.select label="Status" wire:model="leave_period_status">
                                <option value="Open">Open</option>
                                <option value="Closed">Closed</option>
                            </x-form.select>
                        </div>

                    </div>

                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Submit" type="submit" wire:click.prevent="store" />
                        </div>
                    </div>
                </div>

        </div>
        </form>

        </div>
        </div>
    </x-card.base>

</x-layouts.page>
