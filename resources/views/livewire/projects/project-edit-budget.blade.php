<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Budgets">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Budget List" href="{{ route('project.budget') }}" />
            <x-nav.crumbs.active title="Edit Budget" />
        </x-slot>

    </x-layouts.page-header>

    <div class="row">
        <div class="col-md-12">
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-4">
                        <x-form.select label="Project" wire:model="project_id">
                            <option value="">-- Select Project --</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="col-md-4">
                        <x-form.input type="date" label="Date" wire:model="date" />
                    </div>
                    <div class="col-md-4">
                        <x-form.input type="number" label="Amount" wire:model="amount" />
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-12">
                        <x-form.textarea label="Notes" placeholder="Notes" wire:model="notes" />
                    </div>
                </div>

                <br>
                <x-card.base>
                    <h4>Budget Breakdown</h4>
                    @foreach ($fields as $field)
                        <div class="d-flex col-12 align-items-end" wire:key="{{ $field['id'] ?? $field['uuid'] }}">
                            <div class="px-2">
                                <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                            </div>
                            <div class="row g-2 flex-grow-1">
                                <div class="col-12 col-md-8">
                                    <x-form.input label="Item" wire:model="fields.{{ $loop->index }}.item" name="fields.{{ $loop->index }}.item" />
                                </div>

                                <div class="col-12 col-md-4">
                                    <x-form.input type="number" label="Amount*" placeholder="Amount" wire:model="fields.{{ $loop->index }}.amount"
                                        name="fields.{{ $loop->index }}.amount" />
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
                        <x-action.button text="Submit" type="submit" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts.page>
