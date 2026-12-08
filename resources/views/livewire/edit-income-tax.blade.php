<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payee Settings">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payee Settings" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('income-taxes') }}" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <form class="row gap-1" wire:submit.prevent="update">
        <x-card.base>
            <!-- Section 1: Maximum Allowable Deductions -->
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="col-12 col-md-12">
                        <x-form.input type="number" label="First Band Threshold" placeholder="First Band Threshold" wire:model="first_band_threshold" name="pension_fund" />
                    </div>
                    <div class="col-12 col-md-12">
                        <x-form.input type="number" label="Second Band Threshold" placeholder="Second Band Threshold" wire:model="second_band_threshold"
                            name="home_ownership_savings_plan" />
                    </div>
                    <div class="col-12 col-md-12">
                        <x-form.input type="number" label="Third Band Threshold" placeholder="Third Band Threshold" wire:model="third_band_threshold"
                            name="home_ownership_savings_plan" />
                    </div>
                    <div class="col-12 col-md-12">
                        <x-form.input type="number" label="Fourth Band Threshold" placeholder="Fourth Band Threshold" wire:model="fourth_band_threshold"
                            name="allowable_owner_occupier_intereset_december" />
                    </div>

                    <div class="col-12 col-md-12">
                        <x-form.input type="number" label="Excess Band Threshold" placeholder="Excess Band Threshold" wire:model="excess_band_threshold"
                            name="allowable_owner_occupier_intereset_december" />
                    </div>
                    <h4>Relief</h4>
                    <!-- Other relief sections go here -->
                    <div class="col-12 col-md-12">
                        <x-form.input type="number" label="Personal Relief" placeholder="Personal Relief" wire:model="personal_relief" />
                    </div>
                    <div hidden class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <h4>Insurance Relief</h4>
                            </div>
                            <div class="col-md-6">
                                <div class="col-12 col-md-12">
                                    <x-form.input type="number" label="Max Allowed" placeholder="Max Allowed" wire:model="max_allowed_relief" />
                                </div>
                                <div class="col-12 col-md-12">
                                    <x-form.input type="number" label="NHIF Relief" placeholder="NHIF Relief" wire:model="nhif_relief" name="nhif_relief" />
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="col-md-6">
                    <x-form.input type="number" label="First Band Percentage %" placeholder="First Band Percentage" wire:model="first_band_percentage" />
                    <x-form.input type="number" label="Second Band Percentage %" placeholder="Second Band Percentage" wire:model="second_band_percentage" />
                    <x-form.input type="number" label="Third Band Percentage %" placeholder="Third Band Percentage" wire:model="third_band_percentage" />
                    <x-form.input type="text" label="Fourth Band Percentage %" placeholder="Fourth Band Percentage" wire:model="fourth_band_percentage" />
                    <x-form.input type="number" label="Excess Band Percentage %" placeholder="Excess Band Percentage" wire:model="excess_band_percentage" />

                </div>

                <!-- Section 2: Market Interest Rates -->
                <div hidden class="col-md-6">
                    <h4>Market Interest Rates</h4>
                    <div class="col-12 col-md-12">
                        <x-form.input type="number" label="January to March" placeholder="January to March" wire:model="january_to_march" name="january_to_march" />
                    </div>
                    <div class="form-group">
                        <div class="col-12 col-md-12">
                            <x-form.input type="number" label="April to June" placeholder="April to June" wire:model="april_to_june" name="april_to_june" />
                        </div>

                    </div>

                    <div class="form-group">
                        <div class="form-group">
                            <div class="col-12 col-md-12">
                                <x-form.input type="number" label="July to September" placeholder="July to September" wire:model="july_to_september" name="july_to_september" />
                            </div>

                        </div>
                        <div class="form-group">
                            <div class="form-group">
                                <div class="col-12 col-md-12">
                                    <x-form.input type="number" label="December" placeholder="December" wire:model="december_mkir" name="december_mkir" />
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
                <x-card.base>
                    <x-action.button text="Save" type="submit" />
                </x-card.base>
        </x-card.base>
    </form>
    {{-- @endforeach --}}

</x-layouts.page>
