<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $approvalWorkflow?->type ?? 'Create approval workflow' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Approval Workflows" href="{{ route('approval-workflows.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('approval-workflows.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Type" wire:model="type" name="type">
                                <option value="">Select Type</option>
                                <option value="purchase_order">Purchase Order</option>
                                <option value="requisition">Requisition</option>
                                <option value="budget">Budget</option>
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="number" label="Approval Stages" placeholder="1" wire:model.live.debounce.750ms="stages" name="stages" min="1" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
                        </div>
                    </div>
                    <br>
                    <x-card.base>
                        <h4>Approvers</h4>
                        @foreach ($fields as $k => $field)
                            {{-- <div class="d-flex col-12 align-items-end" wire:key="{{ $field['id'] ?? $field['uuid'] }}"> --}}
                            <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                                <div class="px-2">
                                    <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                                </div>
                                <div class="row g-2 flex-grow-1">
                                    <div class="col-12 col-md-8">
                                        <x-form.select label="Employee*" wire:model="fields.{{ $loop->index }}.approver" name="fields.{{ $loop->index }}.approver">
                                            <option value="">Select Employee</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                            @endforeach
                                        </x-form.select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <x-form.select label="Approval Stage*" wire:model="fields.{{ $loop->index }}.approval_stage"
                                            name="fields.{{ $loop->index }}.approval_stage">
                                            <option value="">Select Approval Stage</option>
                                            @foreach ($approvalStages as $approvalStage)
                                                <option value="{{ $approvalStage }}">{{ 'Stage ' . $approvalStage }}
                                                </option>
                                            @endforeach
                                        </x-form.select>
                                    </div>
                                </div>
                            </div>
                            <br>
                        @endforeach
                        <div class="d-flex justify-content-center mt-2">
                            <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                        </div>
                    </x-card.base>
                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Save" type="submit" />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>
