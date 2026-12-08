<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Project">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Project List" href="{{ route('project.list') }}" />
            <x-nav.crumbs.active title="Edit Project" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('project.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <x-form.input label="Project Title" placeholder="title" wire:model="name" />
                </div>
                <div class="col-md-3">
                    <x-form.select label="Status" wire:model="status">
                        <x-slot:slot>
                            <option>-- Select Status --</option>
                            <option value="Active">Active</option>
                            <option value="Completed">Completed</option>
                            <option value="Inactive">Inactive</option>
                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-3">
                    <x-form.select label="Thematic Area" wire:model="thematic_area_id" multiple>
                        <x-slot:slot>
                            <option value="{{ $thematic_area_id }}">{{ $thematic_area_name }}</option>
                            @foreach ($thematic_areas as $item)
                                <option value="{{ $item->id }}">{{ $item->title }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
                {{-- <div class="col-md-3">
                    <x-form.input label="Budget" type="number" placeholder="budget" wire:model="budget" />
                </div> --}}
            </div>
            {{-- dates --}}
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-6">
                    <x-form.input label="Start Date" wire:model="start_date" type="date" />
                    @error('start_date')
                        <span class="text-danger text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6">
                    <x-form.input label="End Date" wire:model="end_date" type="date" />
                    @error('end_date')
                        <span class="text-danger text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Description" placeholder="description" wire:model="description" />
                </div>
            </div>
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.select label="Priority" wire:model="priority">
                        <x-slot:slot>
                            <option>-- Select Priority --</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.select label="Project Manager" wire:model="employee_id" multiple>
                        <x-slot:slot>
                            <option value="{{ $employee_id }}">{{ $employee_name }}</option>
                            @foreach ($employees as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.select label="Donor" wire:model="donor_id" multiple>
                        <x-slot:slot>
                            <option value="{{ $donor_id }}">{{ $donor_name }}</option>
                            @foreach ($donors as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
            </div>
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.select label="Partner" wire:model="partner_id" multiple>
                        <x-slot:slot>
                            <option value="{{ $partner_id }}">{{ $partner_name }}</option>
                            @foreach ($partners as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
            </div>
            <div class="row col-md-12 mt-3">
                <x-card.base>
                    <h4>Budget Lines</h4>
                    @foreach ($fields as $k => $field)
                        <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                            <div class="px-2">
                                <x-action.rm outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                            </div>
                            <div class="row g-2 flex-grow-1">
                                <div class="col-12 col-md-4">
                                    <x-form.input label="Name*" placeholder="Name" wire:model="fields.{{ $loop->index }}.name" name="fields.{{ $loop->index }}.name" />
                                </div>
                                <div class="col-12 col-md-4">
                                    <x-form.input label="Start Date" wire:model="fields.{{ $loop->index }}.start_date" name="fields.{{ $loop->index }}.start_date"
                                        type="date" />

                                </div>
                                <div class="col-12 col-md-4">
                                    <x-form.input label="End Date" wire:model="fields.{{ $loop->index }}.end_date" name="fields.{{ $loop->index }}.end_date" type="date" />

                                </div>
                            </div>
                        </div>
                        <br>
                    @endforeach
                    <div class="d-flex justify-content-center mt-2">
                        <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                    </div>
                </x-card.base>
            </div>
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

            <br />

            <div style="padding-top: 20px;">
                <x-action.button text="Update" type="submit" />
            </div>
        </div>
    </form>

</x-layouts.page>
