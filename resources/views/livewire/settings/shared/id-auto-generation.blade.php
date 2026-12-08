<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="ID Auto Generation">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="ID Auto Generation" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="col-12 col-md-4 col-lg-3 d-flex">
            <label class="custom_check">
                <input type="checkbox" wire:model.live="deactivated" />
                <span class="checkmark"></span>
            </label>
            <div class="px-4 pt-1 pb-2 mb-2 text-nowrap d-flex flex-column">
                <span>{{ $deactivated ? 'Disabled' : 'Disable Auto Generation' }}</span>
            </div>
        </div>
        <h4>Employee ID Auto Generation</h4>

        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                </div>
                <div class="modal-body">
                    <form action="#" method="POST">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Empoyee ID Prefix</label>
                            </div>
                            <div class="col-md-8">
                                <x-form.input placeholder="EMP" class="" type="text" id="prefix" name="prefix" wire:model="prefix" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Empoyee ID Digit</label>
                            </div>
                            <div class="col-md-8">
                                <x-form.input placeholder="3" class="" type="number" id="digit" name="digit" wire:model="digit" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Empoyee ID Start From</label>
                            </div>
                            <div class="col-md-8">
                                <x-form.input placeholder="001" class="" type="text" id="start_from" name="start_from" wire:model="start_from" />
                            </div>
                        </div>
                        <div class="row">
                            <div style="padding-top: 10px;">
                                <x-action.button text="Submit" type="submit" wire:click.prevent="store" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-card.base>

</x-layouts.page>
