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
            <x-nav.crumbs.active title="Create Budget" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('project.budget') }}" title="Budget List" />
        </x-slot>
    </x-layouts.page-header>
    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select label="Project" wire:model="project_id">
                                    <option value="">-- Select Project --</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="date" label="Date" wire:model="date" />
                            </div>
                            {{-- <div class="col-md-4">
                        <x-form.input type="number" label="Amount" wire:model.live.debounce.750ms="amount" />
                    </div> --}}
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <x-form.textarea label="Notes" placeholder="Notes" wire:model="notes" />
                            </div>
                        </div>
                        <br>
                        {{-- <div class="row">

                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="include" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 text-nowrap d-flex flex-column">
                            <span> Include Breakdown? </span>
                        </div>
                    </div>
                </div> --}}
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
                                            <x-form.input label="Item*" placeholder="Item" wire:model="fields.{{ $loop->index }}.item" name="fields.{{ $loop->index }}.item" />
                                        </div>

                                        <div class="col-12 col-md-4">
                                            {{-- <x-form.input type="number" label="Amount*" placeholder="Amount"
                                                wire:model.live.debounce.750ms="fields.{{ $loop->index }}.amount"
                      name="fields.{{ $loop->index }}.amount" /> --}}
                                            <x-form.input type="number" label="Amount*" placeholder="Amount" wire:model="fields.{{ $loop->index }}.amount"
                                                name="fields.{{ $loop->index }}.amount" />
                                        </div>
                                    </div>
                                </div>
                                <br>
                            @endforeach
                            <div class="d-flex justify-content-between mt-2">
                                <div>
                                    <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                                </div>
                                {{-- <div>
                                    <h3>Total: ${{ number_format($amount, 2) }}</h3>
                                </div> --}}

                            </div>
                            <div class="col justify-content-right mt-2">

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

</x-layouts.page>
