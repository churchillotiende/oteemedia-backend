<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $template?->name ?? 'Create Template' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Proposal Templates" href="{{ route('proposals.templates') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('proposals.templates') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <h4>Base Data</h4>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.input label="Name*" placeholder="The template's name" wire:model="name" name="name" />
                </div>

                <div class="col-12 col-md-6">
                    <x-form.input label="Start Date" type="date" wire:model="start_date" name="start_date" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="End Date" type="date" wire:model="end_date" name="end_date" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="Budget" placeholder="The anticipated budget" wire:model="budget" type="number" name="budget" />
                </div>
                <div class="col-12 col-md-6 d-flex align-items-end p-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="deactivated" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                            <span>Disable Proposal Template</span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Description" @updated="set('description', $event.detail)" />
                </div>

            </div>
        </x-card.base>

        <h4 class="pt-2">Sections</h4>
        @foreach ($sections as $section_idx => $section)
            <x-card.base wire:key="{{ $section['uuid'] }}">
                <div class="row g-2 pb-2">
                    <div class="d-flex align-items-stretch">
                        <x-action.rm wire:click="removeSection({{ $section_idx }})" />
                        <h5 class="px-2">Section #{{ $section_idx + 1 }}</h5>
                    </div>
                    <x-form.input label="Section Title*" placeholder="Section Title" wire:model="sections.{{ $section_idx }}.title" name="sections.{{ $section_idx }}.title" />
                    <x-form.textarea label="Section Description" placeholder="Section Description" wire:model="sections.{{ $section_idx }}.description"
                        name="sections.{{ $section_idx }}.description" />

                    @error("sections.{$section_idx}.sub_sections")
                        <div class="text-danger text-center text-xs">
                            {{ $errors->first("sections.{$section_idx}.fields") }}
                        </div>
                    @enderror
                </div>
                @foreach ($section['sub_sections'] as $sub_section_idx => $sub_section)
                    <div class="row g-2 border-start border-3 mt-2 ml-2 pl-4 shadow-sm pb-2" wire:key="{{ $sub_section['uuid'] }}">
                        <div class="d-flex align-items-center">
                            <x-action.rm wire:click="removeSubSection({{ $section_idx }}, {{ $sub_section_idx }})" />
                            <h4 class="px-2 pt-2">#{{ $section_idx + 1 }}.{{ $sub_section_idx + 1 }}</h4>
                        </div>

                        <x-form.input label="Sub-Section Title*" placeholder="Section Title" wire:model="sections.{{ $section_idx }}.sub_sections.{{ $sub_section_idx }}.title"
                            name="sections.{{ $section_idx }}.sub_sections.{{ $sub_section_idx }}.title" />
                        <x-form.textarea label="Sub-Section Description" placeholder="Section Description"
                            wire:model="sections.{{ $section_idx }}.sub_sections.{{ $sub_section_idx }}.description"
                            name="sections.{{ $section_idx }}.sub_sections.{{ $sub_section_idx }}.description" />

                        @error("sections.{$section_idx}.sub_sections.{$sub_section_idx}.fields")
                            <div class="text-danger text-center text-xs">
                                {{ $errors->first("sections.{$section_idx}.sub_sections.{$sub_section_idx}.fields") }}
                            </div>
                        @enderror

                        <div class="row g-2">
                            @foreach ($sub_section['fields'] as $field_idx => $field)
                                <div class="d-flex col-12 p-2 align-items-end border-start border-3 shadow-sm" wire:key="{{ $field['uuid'] }}">
                                    <div class="px-2">
                                        <x-action.rm wire:click="removeField({{ $section_idx }}, {{ $sub_section_idx }}, {{ $field_idx }})" />
                                    </div>
                                    <div class="row g-2 flex-grow-1">
                                        <div class="col-12 col-md-6">
                                            <x-form.input label="Field Title*" placeholder="Field Title"
                                                wire:model="sections.{{ $section_idx }}.sub_sections.{{ $sub_section_idx }}.fields.{{ $field_idx }}.title"
                                                name="sections.{{ $section_idx }}.fields.{{ $field_idx }}.title" />
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <x-form.select label="Field Type*"
                                                wire:model="sections.{{ $section_idx }}.sub_sections.{{ $sub_section_idx }}.fields.{{ $field_idx }}.type"
                                                name="sections.{{ $section_idx }}.sub_sections.{{ $sub_section_idx }}.fields.{{ $field_idx }}.type">
                                                <option value="" selected disabled>Select Field Type</option>
                                                @foreach ($field_types as $field_type)
                                                    <option value="{{ $field_type }}" class="text-capitalize">
                                                        {{ ucwords($field_type) }}
                                                    </option>
                                                @endforeach
                                            </x-form.select>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-center mt-2">
                            <x-action.button text="Add Field" outline="1" wire:click="addField({{ $section_idx }}, {{ $sub_section_idx }})" icon="fa-solid fa-plus"
                                size="sm" />
                        </div>
                    </div>
                @endforeach
                <div class="d-flex justify-content-center mt-2 pl-8">
                    <x-action.button text="Add Sub Section" outline="1" wire:click="addSubSection({{ $section_idx }})" icon="fa-solid fa-plus" size="sm" />
                </div>
            </x-card.base>
        @endforeach

        <div class="d-flex justify-content-center my-2">
            <div class="pl-10">
                <x-action.button text="Add Section" outline="1" wire:click="addSection" icon="fa-solid fa-plus" size="sm" />
            </div>
        </div>

        @canany(['proposal_templates.create', 'proposal_templates.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>
</x-layouts.page>
