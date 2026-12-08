<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Currency Conversion">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Currency Conversion" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <h4>Currency Conversion</h4>

        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                </div>
                <div class="modal-body">
                    <form action="#" method="POST">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Currency From</label>
                            </div>
                            <div class="col-md-8">
                                <x-form.input placeholder="KES" class="" type="text" id="currency_from" name="currency_from" wire:model="currency_from" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Currency To</label>
                            </div>
                            <div class="col-md-8">
                                <x-form.input placeholder="USD" class="" type="text" id="currency_to" name="currency_to" wire:model="currency_to" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Rate</label>
                            </div>
                            <div class="col-md-8">
                                <x-form.input placeholder="00" class="" type="number" id="conversion_rate" name="conversion_rate" wire:model="conversion_rate"
                                    step="0.00001" />
                            </div>
                        </div>
                        <div class="row">
                            <div style="padding-top: 10px;">
                                <x-action.button text="Submit" type="submit" wire:click.prevent="submit" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-card.base>

</x-layouts.page>
