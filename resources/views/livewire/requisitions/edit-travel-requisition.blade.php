<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $requisition?->reference_number ?? 'Create Travel Requisition' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Travel Requisition" href="{{ route('travel-requisitions.index') }}" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('travel-requisitions.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row mb-3">
                        {{-- TODO::Change programme to reference number when its added. --}}
                        <div class="col-md-6">
                            <x-form.select label="Reference Number" wire:model.live="travel_id" name="travel_id">
                                <option value="-1" disabled>Reference Number</option>
                                @forelse ($travel_lists as $travel_list)
                                    <option value="{{ $travel_list->id }}">{{ $travel_list->reference_no }}</option>
                                @empty
                                    <option value="">Reference Number</option>
                                @endforelse
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" label="Travel Date" wire:model="departure_date" name="departure_date" />

                        </div>

                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <x-form.input label="Hotel" wire:model="hotel_name" name="hotel_name" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" label="Expected Return Date" wire:model="return_date" name="return_date" />
                        </div>
                    </div>
                    <br>
                    <div class="row">

                        <div class="col-md-6">
                            <x-form.select label="Country" wire:model="country_id" name="country_id">
                                <option value="-1" disabled>Select Country</option>
                                @forelse ($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @empty
                                    <option value="">No countries were found.</option>
                                @endforelse
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="City" label="City" wire:model="city" name="city" />
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 col-md-12 pt-2">
                            <div class="col-12 col-md-4 col-lg-3 d-flex">
                                <label class="custom_check">
                                    <input type="checkbox" wire:model.live="per_diem" />
                                    <span class="checkmark"></span>
                                </label>
                                <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                                    <span>Per Diem</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row col-md-12 mt-3 mb-3">
                        <div class="col-md-6">
                            <x-form.input label="Number of Days" wire:model.live="travel_duration" name="travel_duration" :disabled="$per_diem"
                                class="{{ $per_diem ? 'bg-gray-300' : '' }}" type="number" />
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select label="Donor Account" wire:model.live.debounce.750ms="donor_id" name="donor_id">
                                <option value="-1">--Select Donor Account--</option>
                                @foreach ($donorAccounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Project" wire:model.live.debounce.750ms="project_id" name="project_id">
                                <option value="-1">--Select Project--</option>
                                @if (!empty($projects))
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                @endif
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Sub Project" wire:model="sub_project_id" name="sub_project_id">
                                <option value="-1">--Select Budgetline--</option>
                                @if (!empty($subProjects))
                                    @foreach ($subProjects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                @endif
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="notes" wire:model="note" name="note" />
                        </div>
                    </div>
            </div>

            <br>
            <div class="row py-4"></div>
            <x-card.base>
                <h4>Travel List Items</h4>
                @foreach ($travel_fields as $k => $travel_field)
                    <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                        <div class="px-2">
                            <x-action.button outline="1" wire:click="removeTravelField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                        </div>
                        <div class="row g-2 flex-grow-1">
                            <div class="col-12 col-md-8">
                                <x-form.input label="Item*" placeholder="Item" wire:model="travel_fields.{{ $loop->index }}.travel_item"
                                    name="travel_fields.{{ $loop->index }}.travel_item" />
                            </div>
                            <div class="col-12 col-md-2">
                                <x-form.input type="number" label="Quantity*" wire:model="travel_fields.{{ $loop->index }}.travel_quantity"
                                    name="travel_fields.{{ $loop->index }}.travel_quantity" />
                            </div>
                            <div class="col-12 col-md-2">
                                <x-form.input type="number" label="Cost*" wire:model.live.debounce.750ms="travel_fields.{{ $loop->index }}.cost"
                                    name="travel_fields.{{ $loop->index }}.cost" />
                            </div>
                        </div>
                    </div>
                    <br>
                @endforeach
                <div class="d-flex justify-content-center mt-2">
                    <x-action.button text="Add Field" outline="1" wire:click="addTravelField" icon="fa-solid fa-plus" />
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <x-form.input type="number" label="Travel Total" wire:model="requisition_travel_total" disabled />
                    </div>
                </div>
            </x-card.base>
            <div class="row py-4"></div>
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
