<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Marital Status">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Edit Marital Status" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('marital-status.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <!-- resources/views/add_department.blade.php -->
    <div class="container" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                </div>
                <div class="modal-body">
                    <form action="#" method="POST">
                        @csrf
                        <div class="form-group">
                            <x-form.input label="Marital Name" class="" type="text" id="name" name="name" wire:model="name" />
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
    </div>

</x-layouts.page>
