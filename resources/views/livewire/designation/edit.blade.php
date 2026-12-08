<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Designations">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Edit Designation" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="container">
            <form>
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input label="Designation Name" placeholder="Designation Name" wire:model="name" required />
                    </div>
                    <div class="col-md-6">
                        <x-form.select label="Department Name" wire:model="department_id" name="department_id" required>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Submit" type="submit" wire:click.prevent="update" />
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </x-card.base>
</x-layouts.page>
