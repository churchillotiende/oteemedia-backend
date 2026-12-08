<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $minute?->title ?? 'Create Schedule' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Minute" href="{{ route('schedules.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('schedules.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <x-form.input label="Title*" placeholder="The schedule's title" wire:model="title" name="title" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="Start Date*" type="date" placeholder="The schedule's start date" wire:model="start_date" name="start_date" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="End Date*" type="date" placeholder="The schedule's end date" wire:model="end_date" name="end_date" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="Location*" placeholder="The schedule's location" wire:model="location" name="location" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="Start Time*" type="time" placeholder="Schedule's start time" name="start_time" wire:model="start_time" @class(['$disabled' => $all_day])
                        :disabled="$all_day" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="End Time*" type="time" placeholder="Schedule's end time" name="end_time" wire:model="end_time" @class(['$disabled' => $all_day])
                        :disabled="$all_day" />
                </div>
                <div class="col-12 col-md-12 pt-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model.live="all_day" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                            <span>All Day</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <x-form.select label="Attachment to Partner*" wire:model.live="attatchment_to_partner" name="attatchment_to_partner" autocomplete="off">
                        <option value="-1" disabled>--Select Partner--</option>
                        @foreach ($this->users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-12 col-md-6">
                    <x-form.select label="Attachment to Donor*" wire:model.live="attatchment_to_donor" name="attatchment_to_donor" autocomplete="off">
                        <option value="-1" disabled>--Select Donor--</option>
                        @foreach ($this->users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-12 col-md-6">
                    <x-form.select label="Attachment to Employee*" wire:model.live="attatchment_to" name="attatchment_to" autocomplete="off">
                        <option value="-1" disabled>--Select Employee--</option>
                        @foreach ($this->employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Notes" @updated="set('description', $event.detail)" />
                </div>
                <div class="col-12">
                    <x-form.input type="file" wire:model="media_path" name="media_path" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>Document</span>
                                @if ($current_path)
                                    <a href="{{ \Storage::url($current_path) }}" target="_blank" rel="noopener noreferrer">Download Current</a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>
                </div>
            </div>
        </x-card.base>

        @canany(['schedules.create', 'schedules.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>
</x-layouts.page>
