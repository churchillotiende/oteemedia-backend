<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Grants">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Grant" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('grants.index') }}" title="List Grants" />
        </x-slot>
    </x-layouts.page-header>

    <div class="row">
        <div class="col-md-12">
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input type="date" label="Date" placeholder="" wire:model="date" required />
                    </div>
                    <div class="col-md-6">
                        <x-form.select label="Donor" wire:model="donor_id">
                            <option value="">Select Donor</option>
                            @foreach ($donors as $donor)
                                <option value="{{ $donor->id }}">{{ $donor->name }}</option>
                            @endforeach
                        </x-form.select>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input type="number" label="Amount" placeholder="0.00" wire:model="amount" required />
                    </div>
                    <div class="col-md-6">
                        <x-form.select label="Project" wire:model="project_id">
                            <option value="">Select Project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </x-form.select>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" />
                    </div>
                </div>
                <br>
                <div class="row">
                    <div style="padding-top: 10px;">
                        <x-action.button text="Submit" type="submit" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts.page>
