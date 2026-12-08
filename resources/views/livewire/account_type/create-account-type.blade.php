<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Account Types">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Account Type" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('account-type.index') }}" title="List Account Types" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input label="Account Type" placeholder="Account Type" wire:model="name" required />
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="Category" wire:model="category" required>
                                <option value="Equity">Equity</option>
                                <option value="Liability">Liability</option>
                                <option value="Income">Income</option>
                                <option value="Assets">Asset</option>
                            </x-form.select>
                        </div>
                    </div>

                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Submit" type="submit" />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>
