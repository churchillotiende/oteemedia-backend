<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $expense?->name ?? 'Create Expense' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Expenses" href="{{ route('expenses.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('expenses.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <main>
        <x-card.base>

            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.select label="Reference Type" wire:model.live="reference_type" name="reference_type">
                                    <option value="">Select Reference Type</option>
                                    <option value="REQUISITION">Requisition</option>
                                    <option value="TRAVEL REQUISITION">Travel Requisition</option>
                                    <option value="PURCHASE-ORDER">Purchase Order</option>
                                    <option value="IMPREST">Imprest</option>
                                </x-form.select>
                            </div>

                            @if (!$reference_type)
                                <div class="col-md-4">
                                    <x-form.select label="Document Reference(Where applicable)" wire:model.live="document_id" name="document_id">
                                        <option value="">Select Document</option>

                                    </x-form.select>
                                </div>
                            @endif

                            @if ($reference_type == 'REQUISITION')
                                <div class="col-md-4">
                                    <x-form.select label="Document Reference(Where applicable)" wire:model.live="requisition_id" name="requisition_id">
                                        <option value="">Select Document</option>
                                        @foreach ($requisitions as $document)
                                            <option value="{{ $document->id }}">
                                                {{ $document->reference_number ?? $document->reference_no }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                            @endif

                            @if ($reference_type == 'TRAVEL REQUISITION')
                                <div class="col-md-4">
                                    <x-form.select label="Document Reference(Where applicable)" wire:model.live="travel_requisition_id" name="travel_requisition_id">
                                        <option value="">Select Document</option>
                                        @foreach ($travelRequisitions as $document)
                                            <option value="{{ $document->id }}">
                                                TRR{{ $document->id ?? $document->reference_no }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                            @endif

                            @if ($reference_type == 'IMPREST')
                                <div class="col-md-4">
                                    <x-form.select label="Document Reference(Where applicable)" wire:model.live="imprest_id" name="imprest_id">
                                        <option value="">Select Document</option>
                                        @foreach ($imprests as $document)
                                            <option value="{{ $document->id }}">
                                                {{ $document->reference_number ?? $document->reference_no }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                            @endif

                            @if ($reference_type == 'PURCHASE-ORDER')
                                <div class="col-md-4">
                                    <x-form.select label="Document Reference(Where applicable)" wire:model.live="purchase_order_id" name="purchase_order_id">
                                        <option value="">Select Document</option>
                                        @foreach ($purchaseOrders as $document)
                                            <option value="{{ $document->id }}">
                                                {{ $document->reference_number ?? $document->reference_no }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                            @endif
                            <div class="col-md-4">
                                <x-form.input label="Reference Number" placeholder="Document Reference No" wire:model="document_reference_number"
                                    name="document_reference_number" />
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input type="date" label="Date" wire:model="date" name="date" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 id="supplierSelect" label="Supplier" wire:model="supplier_id" name="supplier_id">
                                    <option value="">Select Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </x-form.select2>
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.select2 id="donorSelect" label="Donor" name="donor_id" wire:model.live.debounce.750ms="donor_id">
                                    <option value="-1" disabled>--Select Donor--</option>
                                    @foreach ($donors as $donor)
                                        <option value="{{ $donor->id }}">{{ $donor->name }}</option>
                                    @endforeach
                                </x-form.select2>
                            </div>
                            <div class="col-md-4">
                                <x-form.select2 id="projectSelect" label="Project" wire:model.live.debounce.750ms="project_id" name="project_id">
                                    <option value="">Select Project</option>
                                    @if (!empty($projects))
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    @endif
                                </x-form.select2>
                            </div>
                            <div class="col-md-4">
                                <x-form.select label="Project Budgetline" wire:model.live.debounce.750ms="sub_project_id" name="sub_project_id">
                                    <option value="-1" disabled>--Select--</option>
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
                            <div class="col-md-6">
                                <x-form.input type="number" label="amount" placeholder="0.00" wire:model="amount" step="0.01" name="amount" min="0" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="date" label="Due Date" wire:model="due_date" name="due_date" />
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
                                <x-form.select label="System Code" wire:model="system_code_id" name="system_code_id" type="number">
                                    <option value="-1">--Select Budget Code--</option>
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
                                <x-form.select label="Conversion rate" wire:model="currency_conversion_rate_id" name="currency_conversion_rate_id" type="number"
                                    step="0.001">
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
                                <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" disabled="disabled" />
                            </div>
                        </div>
                        <x-card.base>
                            <h4 class ="mb-3">Support Documents</h4>
                            @foreach ($media as $i => $field)
                                <div class="d-flex col-12 align-items-end mb-2" wire:key="{{ $field['uuid'] }}">
                                    <div class="px-2">
                                        <x-action.button outline="1" wire:click="removeMedia({{ $i }})" icon="fa-solid fa-trash" color="danger"
                                            size="sm" />
                                    </div>

                                    <div class="row g-2 flex-grow-1" wire:key="{{ $field['uuid'] }}">
                                        <div class="col-12 col-md-6">
                                            <x-form.input type="text" label="Document Name" placeholder="Document Name" wire:model="media.{{ $i }}.name"
                                                name="media.{{ $i }}.name" />
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <x-form.input type="file" wire:model="media.{{ $i }}.path" name="media.{{ $i }}.path"
                                                accept="application/pdf">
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
                        <div class="row">
                            <div style="padding-top: 10px;">
                                <x-action.button text="Submit" type="submit" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </x-card.base>

    </main>
</x-layouts.page>
