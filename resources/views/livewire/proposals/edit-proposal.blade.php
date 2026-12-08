<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $proposal?->title ?? 'Create Proposal' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Proposals" href="{{ route('partners.proposals') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('partners.proposals') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <h4>Base Data</h4>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <x-form.input label="Title*" placeholder="The proposal's title" wire:model="title" name="title" />
                </div>
                <div class="col-12 col-md-6">
                    <div class="d-flex gap-1 align-items-end">
                        <div class="flex-grow-1">
                            <x-form.input label="Budget" placeholder="The proposal's budget" wire:model="budget" name="budget" type="number" disabled />
                        </div>
                        <x-action.button text="Budget" outline="1" icon="fa-solid fa-pencil" wire:click="editBudget" />
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <x-form.select label="Thematic Area" wire:model="thematic_area_id" name="thematic_area_id">
                        <option value="-1" disabled>Select Thematic Area</option>
                        @foreach ($this->thematic_areas as $thematic_area)
                            <option value="{{ $thematic_area->id }}">{{ $thematic_area->title }}</option>
                        @endforeach
                    </x-form.select>
                </div>

                <div class="col-12 col-md-6">
                    <x-form.select label="Template" wire:model.live="proposal_template_id" name="proposal_template_id" autocomplete="off">
                        <option value="-1" disabled>Select Template</option>
                        @foreach ($this->proposal_templates as $proposal_template)
                            <option value="{{ $proposal_template->id }}">{{ $proposal_template->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-12 col-md-6 pt-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="deactivated" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                            <span>Disable Proposal</span>
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>

        @if (!empty($proposal_template_id) && $selected_template)
            <div class="fs-5 pt-2">Sections</div>
            @foreach ($selected_template->sections as $section)
                <x-card.base key="{{ $section->id }}" class="col-12">
                    <div class="mb-3">
                        <div class="fw-semibold fs-6 text-capitalize">
                            {{ $section->title }}
                        </div>
                        <div class="fs-6">{!! nl2br($section->description) !!}</div>
                    </div>
                    @foreach ($section->subSections as $subSection)
                        <div class="row g-2 border-start border-3 mt-2 ml-2 pl-4 shadow-sm pb-2" wire:key="{{ $subSection->id }}">
                            <div class="mb-3">
                                <div class="fw-semibold fs-6 text-capitalize">
                                    {{ $subSection->title }}
                                </div>
                                <div class="fs-6">{!! nl2br($subSection->description) !!}</div>
                            </div>

                            <div class="row g-2">
                                @foreach ($subSection->templateFields as $templateField)
                                    <div class="col-12 {{ $subSection->templateFields->count() > 1 && !in_array($templateField->type, ['textarea', 'richtext']) ? 'col-md-6' : '' }}"
                                        wire:key="{{ $templateField->id }}" wire:ignore>
                                        @if ($templateField->type === 'textarea')
                                            <x-form.textarea wire:model="fields.{{ $templateField->id }}.value" name="name" rows="4" label="{{ $templateField->title }}"
                                                placeholder="{{ $templateField->title }}" type="{{ $templateField->type }}" wire:ignore />
                                        @elseif($templateField->type === 'richtext')
                                            <livewire:components.trix value="{!! $fields[$templateField->id]['value'] !!}" label="{{ $templateField->title }}" wire:ignore
                                                @updated="set('fields.{{ $templateField->id }}.value', $event.detail)" />
                                        @else
                                            <x-form.input wire:model="fields.{{ $templateField->id }}.value" name="name" placeholder="{{ $templateField->title }}"
                                                type="{{ $templateField->type }}">
                                                <x-slot:label>
                                                    <span class="d-flex justify-content-between w-100">
                                                        <span>{{ $templateField->title }}</span>

                                                        @if ($templateField->type == 'file' && $fields[$templateField->id]['value'] && gettype($fields[$templateField->id]['value']) == 'string')
                                                            <a href="{{ \Storage::url($fields[$templateField->id]['value']) }}" target="_blank" rel="noopener noreferrer">
                                                                Download Current
                                                            </a>
                                                        @endif
                                                    </span>
                                                </x-slot:label>
                                            </x-form.input>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </x-card.base>
            @endforeach
        @endif

        <x-card.base>
            <div class="d-flex gap-1">

                <x-action.button text="Save" type="submit" />

                @if ($proposal?->modelBudget?->id)
                    <div class="dropdown">
                        <x-action.button class="dropdown-toggle" data-bs-toggle="dropdown" text="Downloads" outline="1" />
                        <div class="dropdown-menu">
                            @if ($proposal?->modelBudget?->id)
                                <a class="dropdown-item" href="{{ route('partners.proposals.budget.print', $proposal->id) }}" target="_blank">Budget
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </x-card.base>
    </form>
</x-layouts.page>
