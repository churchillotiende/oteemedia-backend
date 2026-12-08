<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Project">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Project List" href="{{ route('project.list') }}" />
            <x-nav.crumbs.active title="Create Project" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('project.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <x-card.base>
            <div class="row">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input label="Project Title" placeholder="Project Title" wire:model="name" name="name" />
                    </div>
                    <div class="col-md-3">
                        <x-form.select label="Status" wire:model="status" name="status">
                            <x-slot:slot>
                                <option>-- Select Status --</option>
                                <option value="Active">Active</option>
                                <option value="Completed">Completed</option>
                                <option value="Inactive">Inactive</option>
                            </x-slot>
                        </x-form.select>
                    </div>
                    <div class="col-md-3">
                        <x-form.select label="Thematic Area" wire:model="selectedThematicArea" multiple style="height: 80px;" name="selectedThematicArea">
                            <x-slot:slot>
                                <option>-- Select Thematic Area(s) --</option>
                                @foreach ($thematic_areas as $item)
                                    <option value="{{ $item->id }}">{{ $item->title }}</option>
                                @endforeach

                            </x-slot>
                        </x-form.select>
                    </div>
                </div>

                <div class="row" style="padding-top: 20px;">
                    <div class="col-md-6">
                        <x-form.input label="Start Date" wire:model="start_date" type="date" name="start_date" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input label="End Date" wire:model="end_date" type="date" name="end_date" />

                    </div>
                </div>

                <div class="row" style="padding-top: 20px;">
                    <div class="col-md-12">
                        <x-form.textarea label="Description" placeholder="description" wire:model="description" name="description" />
                    </div>
                </div>
                <div class="row" style="padding-top: 20px;">
                    <div class="col-md-4">
                        <x-form.select label="Priority" wire:model="priority" name="priority">
                            <x-slot:slot>
                                <option>-- Select Priority --</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </x-slot>
                        </x-form.select>
                    </div>
                    <div class="col-md-4">
                        <x-form.select label="Project Manager" wire:model="selectedEmployee" multiple style="height: 60px;" name="selectedEmployee">
                            <x-slot:slot>
                                <option>-- Select Project Manager --</option>
                                @foreach ($employees as $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </x-slot>
                        </x-form.select>
                    </div>
                    <div class="col-md-4">
                        <x-form.select label="Donor" wire:model="selectedDonor" multiple style="height: 80px;" name="selectedDonor">
                            <x-slot:slot>
                                <option>-- Select Donor(s) --</option>
                                @foreach ($donors as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach

                            </x-slot>
                        </x-form.select>

                    </div>
                </div>
                <div class="row" style="padding-top: 20px;">
                    <div class="col-md-4">
                        <x-form.select label="Partner" wire:model="selectedPartner" multiple style="height: 60px;" name="selectedPartner">
                            <x-slot:slot>
                                <option>-- Select Partner(s) --</option>
                                @foreach ($partners as $option)
                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                @endforeach

                            </x-slot>
                        </x-form.select>

                    </div>

                </div>

                <div style="padding-top: 20px;">
                    <x-action.button text="Submit" type="submit" />
                </div>
            </div>
        </x-card.base>
    </form>

</x-layouts.page>
