<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Entitlement">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Entitlement" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('leave.entitlements.view') }}" />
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
                        <x-form.input label="Employee ID" wire:model="emp_id" name="emp_id" />
                        <x-form.select label="Leave Period" type="text" wire:model.live="leave_period" name="leave_period">
                            <option value="-1" disabled>--Select Leave Period--</option>
                            @foreach ($leave_periods as $period)
                                <option value="{{ $period->id }}">
                                    {{ $period->leave_period_name }}
                                </option>
                            @endforeach
                        </x-form.select>
                        <x-form.select label="Leave Type" type="text" wire:model="selected_leave_type" name="selected_leave_type">
                            <option value="-1" disabled>--Select Leave type--</option>
                            @if (!empty($leave_types))
                                @foreach ($leave_types as $leaveType)
                                    <option value="{{ $leaveType }}">{{ $leaveType }}</option>
                                @endforeach
                            @endif
                        </x-form.select>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="row" style="display:flex;margin-bottom:10px">
                                <div class="col-md-6">
                                    {{-- <x-form.select label="Leave Period" type="text" wire:model="leave_period">
                                            <option value="-1" disabled>--Select Leave Period--</option>
                                            @foreach ($leave_periods as $key => $data)
                                            <option value="{{ $data->leave_period_name }}">
                                        {{ $data->leave_period_name }}</option>
                                        @endforeach
                                        </x-form.select> --}}

                                </div>
                                <div class="col-md-6">

                                </div>
                                <div class="col-row" style="margin-top:20px;">
                                    <div class="col-md-12">
                                        <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.live="previous_leave_balance">
                                        <label class="form-check-label" for="exampleCheckbox">
                                            Calculate Previous Leave Balance
                                        </label>
                                    </div>
                                    <div class="col-md-12" style="margin-top:20px;">
                                        <x-form.input type="date" label="Carry Over Expiry Date" wire:model.live="carry_over_expiry_date" min="{{ date('Y-m-d') }}" />
                                    </div>
                                </div>
                            </div>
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
