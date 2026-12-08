<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Holidays">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Edit Holiday" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-6 ">
                <div action="#">
                    <div class="form-group">
                        <label>Holiday Name <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" id="nameHoliday" name="nameHoliday" wire:model.defer="nameHoliday">
                    </div>
                    <div class="form-group">
                        <label>Holiday Date <span class="text-danger">*</span></label>
                        <div class="cal-icon">
                            <input class="form-control datetimepicker" type="text" id="holidayDate" name="holidayDate" wire:model.defer="holidayDate">
                        </div>
                    </div>
                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button wire:click.prevent="update" text="Save" type="submit" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>
