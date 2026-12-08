<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $requisition?->reference_number ?? 'Create Requisition' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Requisition" href="{{ route('requisition.index') }}" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('requisition.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit" class="d-flex flex-column gap-1">
        <x-card.base>
            <div class="row g-2">

                <div class="col-md-6">
                    <x-form.input type="date" label="Date" wire:model="date" name="date" />
                </div>

                <div class="col-md-6">
                    <x-form.input type="date" label="Expected Delivery Date" wire:model="expected_delivery_date" name="expected_delivery_date" />
                </div>

                <div class="col-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
                </div>
            </div>
            <br>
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
                                <option value="{{ $project->name }}">{{ $project->name }}</option>
                            @endforeach
                        @endif
                    </x-form.select>
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <h4>Requisition Items</h4>
            @foreach ($fields as $k => $field)
                <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                    <div class="px-2">
                        <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                    </div>
                    <div class="row g-2 flex-grow-1 align-items-end">
                        <div class="col-12 col-md-3">
                            <x-form.select2-dynamic label="Item*" placeholder="Item" description="To add a new item, type then press enter"
                                wire:model="fields.{{ $loop->index }}.item" name="fields.{{ $loop->index }}.item" id="fields_{{ $loop->index }}_item">
                                <option value="" disabled>Select Item</option>
                                @if ($fields[$loop->index]['item'])
                                    <option value="{{ $fields[$loop->index]['item'] }}" disabled>
                                        {{ $fields[$loop->index]['item'] }}
                                    </option>
                                @endif
                                @foreach ($this->sellables as $sellable)
                                    <option value="{{ $sellable->name }}">{{ $sellable->name }}</option>
                                @endforeach
                            </x-form.select2-dynamic>
                        </div>
                        <div class="col-12 col-md-5">
                            <x-form.input label="Description*" placeholder="Description" wire:model="fields.{{ $loop->index }}.description"
                                name="fields.{{ $loop->index }}.description" />
                        </div>
                        <div class="col-12 col-md-2">
                            <x-form.input type="number" label="Quantity*" wire:model.live.debounce.750ms="fields.{{ $loop->index }}.quantity"
                                name="fields.{{ $loop->index }}.quantity" />
                        </div>
                        <div class="col-12 col-md-2">
                            <x-form.numeric label="Market Rate*" wire:model.live.debounce.750ms="fields.{{ $loop->index }}.market_rate"
                                id="fields_{{ $loop->index }}_market_rate" name="fields.{{ $loop->index }}.market_rate" />
                        </div>
                    </div>
                </div>
                <br>
            @endforeach
            <div class="d-flex justify-content-center mt-2">
                <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
            </div>
        </x-card.base>

        <x-card.base>
            <div class="row">
                <div class="col-md-4">
                    <x-form.numeric id="inputTotal" label="Total" wire:model="total" readonly />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <h4 class ="mb-3">Support Documents</h4>
            @foreach ($media as $i => $field)
                <div class="d-flex col-12 align-items-end mb-2" wire:key="{{ $field['uuid'] }}">
                    <div class="px-2">
                        <x-action.button outline="1" wire:click="removeMedia({{ $i }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                    </div>

                    <div class="row g-2 flex-grow-1" wire:key="{{ $field['uuid'] }}">
                        <div class="col-12 col-md-6">
                            <x-form.input type="text" label="Document Name" placeholder="Document Name" wire:model="media.{{ $i }}.name"
                                name="media.{{ $i }}.name" />
                        </div>

                        <div class="col-12 col-md-6">
                            <x-form.input type="file" wire:model="media.{{ $i }}.path" name="media.{{ $i }}.path" accept="application/pdf">
                                <x-slot:label>
                                    <span class="d-flex justify-content-between w-100">
                                        <span>Document</span>
                                        @if ($field['current_path'])
                                            <a href="{{ \Storage::url($field['current_path']) }}" target="_blank" rel="noopener noreferrer">
                                                Download Current
                                            </a>
                                        @endif
                                    </span>
                                </x-slot:label>
                            </x-form.input>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="d-flex justify-content-center mt-2">
                <x-action.button text="Add Media" outline="1" wire:click="addMedia" icon="fa-solid fa-plus" />
            </div>
        </x-card.base>

        <x-card.base>
            <div class="row">
                <div style="padding-top: 10px;">
                    <x-action.button text="Submit" type="submit" />
                </div>
            </div>
        </x-card.base>

    </form>

</x-layouts.page>
