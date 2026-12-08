<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $appraisal?->subject ?? 'Create Appraisal' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Appraisals" href="{{ route('appraisals.supervisor-appraisals.list') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('appraisals.supervisor-appraisals.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <h4>Base Data</h4>
            <div class="row g-2">

                <div class="col-12 col-md-6">
                    <x-form.select label="Template" wire:model.live="appraisal_template_id" name="appraisal_template_id" autocomplete="off">
                        <option value="-1" disabled>Select Template</option>
                        @foreach ($this->appraisal_templates as $appraisal_template)
                            <option value="{{ $appraisal_template->id }}">{{ $appraisal_template->subject }}</option>
                        @endforeach
                    </x-form.select>
                </div>
            </div>
            @can('appraisals.delete')
                <div class="col-12 col-md-6 pt-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="deactivated" />
                            <span class="checkmark"></span>
                        </label>
                        <div hidden class="px-4 pt-1 text-nowrap d-flex flex-column">
                            <span>Disable Appraisal</span>
                        </div>
                    </div>
                </div>
            @endcan
        </x-card.base>

        @if (!empty($appraisal_template_id) && $selected_template)
            <x-card.base>
                <div class="row g-2 mb-2">

                    <div class="col-12 col-md-12 mb-2">
                        Appraisal Subject
                        <div class="fw-semibold fs-6 text-capitalize">
                            {{ $selected_template->subject }}
                        </div>
                    </div>
                    <div class="col-12 col-md-12 mb-2">
                        Appraisal Desired Deadline
                        <div class="fw-semibold fs-6 text-capitalize">
                            {{ $selected_template->desired_deadline }}
                        </div>
                    </div>
                    Appraisal Description
                    <div class="col-12 mb-2">
                        <div class="fs-6">{!! nl2br($selected_template->description) !!}</div>
                    </div>

                </div>
            </x-card.base>

            @foreach ($selected_template->sections as $section_idx => $section)
                @if ($section_idx === 1)
                    <x-card.base key="{{ $section_idx }}" class="col-12">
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
                                    @foreach ($subSection->appraisalFields as $templateField)
                                        <div class="col-12 {{ $subSection->appraisalFields->count() > 1 && !in_array($templateField->type, ['textarea', 'richtext']) ? 'col-md-6' : '' }}"
                                            wire:key="{{ $templateField->id }}" wire:ignore>
                                            @if ($templateField->type === 'textarea')
                                                <x-form.textarea wire:model="fields.{{ $templateField->id }}.value" name="name" rows="4"
                                                    label="{{ $templateField->title }}" placeholder="{{ $templateField->title }}" type="{{ $templateField->type }}"
                                                    wire:ignore />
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
                @endif
            @endforeach
        @endif
        <x-card.base>
            <div class="d-flex gap-1">

                <x-action.button text="Save" type="submit" />
            </div>
        </x-card.base>
    </form>
</x-layouts.page>
