<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Partner">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Partner List" href="{{ route('partner.list') }}" />
            <x-nav.crumbs.active title="Create Partner" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('partner.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">
                <div class="col-md-4">
                    <x-form.input label="Name" placeholder="Name" wire:model="name" name="name" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Email" placeholder="Email" wire:model="email" name="email" />
                </div>
            </div>
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.select2 id="countrySelect" label="Country" wire:model="country" name="country">
                        <x-slot:slot>
                            <option>-- Select Country --</option>
                            @foreach ($countries as $item)
                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select2>
                </div>
                <div class="col-md-4">
                    <x-form.select label="Sub-Regional Node" wire:model="node" name="node">
                        <x-slot:slot>
                            <option value="">-- Select Node --</option>
                            @foreach ($nodes as $item)
                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>

            </div>
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.input label="Contact Person Name" placeholder="Contact Person Name" wire:model="contact_name" name="contact_name" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Contact Person Phone" type="number" placeholder="Contact Person Phone" wire:model="contact_phone" name="contact_phone" />
                </div>
            </div>

            <div style="padding-top: 20px;">
                <x-action.button text="Submit" type="submit" />
            </div>
        </div>
    </form>

</x-layouts.page>
