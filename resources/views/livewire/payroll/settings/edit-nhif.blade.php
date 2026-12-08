<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit NHIF Setting">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Edit NHIF Setting" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('nhif-settings.list') }}" />
        </x-slot>
    </x-layouts.page-header>
    <div class="content container-fluid">

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <div>

                <x-card.base>
                    <h4>Nhif Tax Bands</h4>

                    @foreach ($fields as $k => $field)
                        <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                            <div class="px-2">
                                <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                            </div>
                            <div class="row g-2 flex-grow-1">
                                <div class="col-12 col-md-3">
                                    <x-form.input label="Lower Limit*" placeholder="Lower Limit" wire:model="fields.{{ $loop->index }}.lower_limit"
                                        name="fields.{{ $loop->index }}.lower_limit" />
                                </div>
                                <div class="col-12 col-md-3">
                                    <x-form.input type="number" label="Upper Limit*" wire:model.live.debounce.750ms="fields.{{ $loop->index }}.upper_limit"
                                        name="fields.{{ $loop->index }}.upper_limit" />
                                </div>
                                <div class="col-12 col-md-3">
                                    <x-form.input type="number" label="Monthly Premium*" wire:model="fields.{{ $loop->index }}.monthly_premium"
                                        name="fields.{{ $loop->index }}.monthly_premium" />
                                </div>
                            </div>
                        </div>
                        <br>
                    @endforeach
                </x-card.base>
                <x-card.base>
                    <div class="col-md-3">
                        <x-form.input label="Deduction Percent %" wire:model="deduction_percent" />
                    </div>
                </x-card.base>
                <div class="row">
                    <div style="padding-top: 10px;">
                        <x-action.button text="Submit" type="submit" wire:click.prevent="store" />
                    </div>
                </div>
                </form>

            </div>

        </div>

    </div>

</x-layouts.page>
