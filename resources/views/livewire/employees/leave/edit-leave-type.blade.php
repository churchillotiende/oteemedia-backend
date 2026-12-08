<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Types">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Leave Types" href="{{ route('leave.types.view') }}" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('leave.types.view') }}" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <x-card.base>

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form action="{{ route('nssfsettings.store') }}" method="POST">
                @csrf
                <x-card.base>
                    <div class="row g-2">
                        {{-- <div hidden class="col-md-6">
                                <div class="form-group">
                                    <div class="row" style="display:flex">
                                        <div class="col-md-12 mb-3">
                                            <x-form.input label="Name of Leave Type" type="text" wire:model="name_of_leave_type" name="name_of_leave_type" />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <x-form.input label="Maximum Consecutive Days Taken" type="number" wire:model="maximum_consecutive_days_taken" name="maximum_consecutive_days_taken" />
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <x-form.textarea label="Notes" placeholder="Notes" wire:model="notes" name="notes" />
                                    </div>
                                    <div class="col-md-12">
                                        <x-form.select label="Leave Period" wire:model="leave_period" name="leave_period">
                                            <option value="-1" disabled>--Select Leave Period--</option>
                                            @foreach ($leave_periods as $key => $data)
                                            <option value="{{ $data->leave_period_name }}">
                            {{ $data->leave_period_name }}</option>
                            @endforeach
                            </x-form.select>
                        </div>
            </div>
            </div> --}}
                        <div class="col-md-6">
                            <div class="col-md-12 mb-3">
                                <x-form.input label="Name of Leave Type" type="text" wire:model="name_of_leave_type" name="name_of_leave_type" />
                            </div>
                            <div class="col-md-12">
                                <x-form.select label="Leave Period" wire:model="leave_period_id" name="leave_period_id">
                                    <option value="-1" disabled>--Select Leave Period--</option>
                                    @foreach ($leave_periods as $key => $data)
                                        <option value="{{ $data->id }}">
                                            {{ $data->leave_period_name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="col-md-12 mb-3">
                                <x-form.input label="Maximum Consecutive Days Taken" type="number" wire:model="maximum_consecutive_days_taken"
                                    name="maximum_consecutive_days_taken" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="col-row">
                                <div class="col-md-12 mb-2 mt-3">
                                    <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox"
                                        wire:model.defer="allow_multiple_entitlements_for_the_same_period">
                                    <label class="form-check-label" for="exampleCheckbox">
                                        Allow Multiple Entitlements for the same Leave Period
                                    </label>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.defer="treat_holidays_as_leaves">
                                    <label class="form-check-label" for="exampleCheckbox">
                                        Treat All Holidays as Leaves
                                    </label>
                                </div>
                                <div hidden class="col-md-12 mb-3" style="display:flex">

                                    <span class="mt-2">Request to be Submitted</span>
                                    <x-form.input class="sm mr-2 ml-2" wire:model="before_start_date" type="number" />
                                    <span class="mt-2 ml-2">Before Start Date</span>

                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div style="padding-top: 10px;">
                                <x-action.button text="Submit" type="submit" wire:click.prevent="store" />
                            </div>
                        </div>
                    </div>
                </x-card.base>

        </div>
        </form>

        </div>
        </div>
    </x-card.base>

</x-layouts.page>
