<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Board Member">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Board Members List" href="{{ route('board_members.index') }}" />
            <x-nav.crumbs.active title="Edit Board Member" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('board_members.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>

        <form wire:submit.prevent="submit">
            <div class="row">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input label="Member Name" placeholder="Member Name" wire:model="name" name="name" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input label="Email" placeholder="Email" wire:model="email" name="email" />
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input label="Phone Number" placeholder="Phone Number" wire:model="phone_number" name="phone_number" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input label="Organization" placeholder="Organization" wire:model="organization" name="organization" />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.select label="Gender" placeholder="Gender" wire:model="gender_id">
                            <option value="-1" disabled>-- Select Gender --</option>
                            @foreach ($genders as $gender)
                                <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                            @endforeach
                        </x-form.select>
                    </div>
                </div>
                <div style="padding-top: 20px;">
                    <x-action.button text="Submit" type="submit" />
                </div>
            </div>
        </form>
    </x-card.base>

    <x-layouts.modal id="editPartner" title="Are you sure you want to edit the Partner's email?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Edit" color="primary" wire:click="submit" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
