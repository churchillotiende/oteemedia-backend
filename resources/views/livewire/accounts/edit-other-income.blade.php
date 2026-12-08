<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $otherIncome?->reference_number ?? 'Post Other Income' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Other Incomes" href="{{ route('other-incomes.list') }}" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('other-incomes.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input label="Title" placeholder="" wire:model="title" name="title" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" label="Date" placeholder="" wire:model="date" name="date" />
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select2 id="donorSelect" label="Donor" wire:model.live.debounce.750ms="donor_id" name="donor_id">
                                <option value="">Select Donor</option>
                                @foreach ($donors as $donor)
                                    <option value="{{ $donor->id }}">{{ $donor->name }}</option>
                                @endforeach
                            </x-form.select2>
                        </div>
                        <div class="col-md-4">
                            <x-form.select2 id="projectSelect" label="Project" wire:model.live.debounce.750ms="project_id" name="project_id">
                                <option value="">Select Project</option>
                                @if (!empty($projects) && $projects->count() > 0)
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                @endif
                            </x-form.select2>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Budget Line" wire:model="sub_project_id" name="sub_project_id">
                                <option value="">Select Budgetline</option>
                                @if (!empty($subProjects) && $subProjects->count() > 0)
                                    @foreach ($subProjects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                @endif
                            </x-form.select>
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.numeric id="amount" label="Amount" placeholder="0.00" wire:model="amount" name="amount" step="0.01" />
                        </div>

                    </div>
                    <br>
                    <div class="row">

                        <div class="col-md-6">
                            <x-form.select2 id="accountSelect" label="Recognise on Account" wire:model="account_id" name="account_id">
                                <option value="">Select Account</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                            </x-form.select2>
                        </div>
                        <div class="col-md-6">
                            <x-form.select2 id="bankAccountSelect" label="Bank Account" wire:model="bank_account_id" name="bank_account_id">
                                <option value="">Select Bank Account</option>
                                @foreach ($bank_accounts as $bank_account)
                                    <option value="{{ $bank_account->id }}">
                                        {{ $bank_account->name }}
                                    </option>
                                @endforeach
                            </x-form.select2>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Type" wire:model="type" name="type">
                                <option value="" disabled>--Select type--</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="Name" wire:model="system_code_id" name="system_code_id">
                                <option value="-1">Select Name</option>
                                @foreach ($codes as $code)
                                    <option value="{{ $code->id }}">{{ $code->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input label="Class" wire:model="class" name="class" />
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="Conversion rate" wire:model="currency_conversion_rate_id" name="currency_conversion_rate_id" type="number" step="0.001">
                                <option value="-1">--Select Currency Conversion Rate--</option>
                                @foreach ($conversionRates as $rate)
                                    <option value="{{ $rate->id }}">{{ $rate->conversion_rate }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Submit" type="submit" />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>
