<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Holidays">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Add Holiday" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('holidays') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <form wire:submit.prevent="saveRecord">
                <x-card.base>
                    <div class="col-md-6">
                        <x-form.input label="Holiday Name" placeholder="Holiday Name" wire:model="nameHoliday" name="nameHoliday" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input type="date" label="Holiday Date" placeholder="Holiday Date" wire:model="holidayDate" name="holidayDate" />
                    </div>
                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Submit" type="submit" />
                        </div>
                    </div>
                </x-card.base>
            </form>
        </div>
    </x-card.base>
</x-layouts.page>
