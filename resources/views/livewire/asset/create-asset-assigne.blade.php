<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Asset">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Asset Assigne List" href="{{ route('asset.assigne-list') }}" />
            <x-nav.crumbs.active title="Asset Assigne" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('asset.assigne-list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <x-form.select label="Asset" wire:model="asset">
                        <x-slot:slot>
                            <option>-- Select Asset --</option>
                            @foreach ($assets as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>

                <div class="col-md-4">
                    <x-form.select label="User" wire:model="user">
                        <x-slot:slot>
                            <option>-- Select User --</option>
                            @foreach ($users as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </x-slot>
                    </x-form.select>
                </div>

            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-6">
                    <x-form.input label="Assigned Date" wire:model="assigned_date" type="date" />
                </div>

            </div>

            <div style="padding-top: 20px;">
                <x-action.button text="Submit" type="submit" />
            </div>
        </div>
    </form>

</x-layouts.page>
