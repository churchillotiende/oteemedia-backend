<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Donor">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Donor List" href="{{ route('donor.list') }}" />
            <x-nav.crumbs.active title="Edit Donor" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('donor.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <x-card.base>
            <div class="row">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input label="Name" placeholder="Name" wire:model="name" name="name" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input type="email" label="Email" placeholder="Email" wire:model="email" name="email" />
                    </div>

                </div>
                <div class="row" style="padding-top: 20px;">
                    <div class="col-md-6">
                        <x-form.input label="Contact" type="number" placeholder="Phone Number" wire:model="phone_number" name="phone_number" />
                    </div>
                    <div class="col-md-6">
                        <x-form.select label="Thematic Area" wire:model="selected_thematic_areas" name="selected_thematic_areas" multiple style="height: 60px;">
                            <x-slot:slot>
                                <option>-- Select Thematic Area --</option>
                                @foreach ($thematic_areas as $item)
                                    <option value="{{ $item->id }}">{{ $item->title }}</option>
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

    <x-layouts.modal id="editDonor" title="Are you sure you want to edit the Donor's email?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Edit" color="primary" wire:click="submit" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
