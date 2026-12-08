<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $bank?->name ?? 'Create Bank' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Banks" href="{{ route('banks.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('banks.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <h4>Bank Details</h4>
        <form wire:submit.prevent="submit">

            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.input label="Name" placeholder="Name of Bank" wire:model="name" name="name" />
                        </div>
                        <div class="col-md-4">
                            <x-form.input label="Code" placeholder="Bank Code" wire:model="code" name="code" />
                        </div>
                        <div class="col-md-4">
                            <x-form.input label="Swift" placeholder="Bank Swift" wire:model="swift" name="swift" />
                        </div>
                    </div>
                    <br>
                    <x-card.base>
                        <h4>Branches</h4>
                        @foreach ($fields as $k => $field)
                            <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                                <div class="px-2">
                                    <x-action.button outline="1" wire:click.live.debounce.750ms="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger"
                                        size="sm" />
                                </div>
                                <div class="row g-2 flex-grow-1">
                                    <div class="col-12 col-md-7">
                                        <x-form.input label="Branch Name*" placeholder="Branch Name" wire:model="fields.{{ $loop->index }}.branch_name"
                                            name="fields.{{ $loop->index }}.branch_name" />
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <x-form.input label="Branch Code*" wire:model="fields.{{ $loop->index }}.branch_code" name="fields.{{ $loop->index }}.branch_code" />
                                    </div>
                                </div>
                            </div>
                            <br>
                        @endforeach
                        <div class="d-flex justify-content-center mt-2">
                            <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                        </div>
                    </x-card.base>

                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Save" type="submit" />
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <br>
        <h4>Import from Excel</h4>
        <form wire:submit.prevent="import">
            <div class="row">
                <div class="col-md-4">
                    <input type="file" wire:model="file" accept=".xlsx,.csv">
                    @error('file')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-2">
                    <x-action.button text="Import" type="submit" />
                </div>
            </div>
        </form>
    </x-card.base>

</x-layouts.page>
