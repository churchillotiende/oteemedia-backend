<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Appraisal">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Appraisals" href="{{ route('knowledgebase.staff-evaluations.index') }}" />
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            {{-- <x-action.button href="{{ route('all/employee/store') }}" text="Mark as Done" wire:click.prevent="markAsDone()" class="btn btn-sm" /> --}}
            <x-action.back-link href="{{ route('knowledgebase.staff-evaluations.index') }}" />
        </x-slot>

    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="col-md-12" style="display:flex;justify-content:space-between">
                <h4>Base Data</h4>

                @if (!$meetings->isEmpty())

                    <x-form.select label="Meeting Dates">
                        @foreach ($meetings as $key => $data)
                            <option value="meeting_date">{{ $data->meeting_date }}</option>
                        @endforeach
                    </x-form.select>
                @else
                    <h4><i class="fa fa-calendar" data-bs-toggle="modal" data-bs-target="#scheduleMeeting" style="cursor:pointer"></i>No meeting</h4>

                @endif

            </div>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.input label="Subject*" placeholder="The appraisal's subject" wire:model="subject" name="subject" />
                </div>

                <div class="col-12 col-md-12">
                    <x-form.input label="Desired Deadline" type="date" wire:model="desired_deadline" name="desired_deadline" />
                </div>

                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Description" @updated="set('description', $event.detail)" />
                </div>
                <div class="col-12">
                    <x-form.input label="Supervisor" name="supervisor_name" wire:model="supervisor_name" />
                </div>

            </div>
        </x-card.base>

        @if ($mail_to_employee !== -1)
            <x-card.base>
                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Mail to Employee" @updated="set('description', $event.detail)" />
                </div>
            </x-card.base>
        @endif
        @if ($mail_to_manager !== -1)
            <x-card.base>
                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Mail to Manager" @updated="set('description', $event.detail)" />
                </div>
            </x-card.base>
        @endif

        <h4 class="pt-2">Sections</h4>
        @foreach ($sections as $section_idx => $section)
            <div wire:key="{{ $section['uuid'] }}" class="{{ $section_idx === 1 || $section_idx === 2 ? 'grey-out-section' : '' }}">
                <div class="row g-2 pb-2 ">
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
            </div>
        @endforeach
        {{-- <div class="d-flex justify-content-center my-2">
                <div class="pl-10">
                    <x-action.button text="Add Section" outline="1" wire:click="addSection" icon="fa-solid fa-plus" size="sm" />
                </div>
            </div> --}}

        <x-card.base>
            @if ($appraisal->status === 'TO START')
                <x-action.button text="Submit" type="submit" />
            @endif

        </x-card.base>

    </form>
    <x-layouts.modal id="scheduleMeeting" title="Schedule a meeting">
        <div class="col-md-12 mb-2">
            <x-form.input type="date" wire:model="meeting_date" name="meeting_date" />
        </div>

        <div class="col-md-12 mb-2">
            <x-form.textarea type="date" wire:model="meeting_description" placeholder="Meeting Description" name="meeting_description" />
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">

            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Submit" wire:click="scheduleMeeting" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
