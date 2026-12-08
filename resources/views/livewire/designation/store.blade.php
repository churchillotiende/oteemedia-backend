<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Designations">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Add Designation" />
            <x-slot:actions>
                <x-action.back-link href="{{ route('designation') }}" />
            </x-slot>
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div id="add_designation" class="container" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">

                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Designation Name<span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="name" id="name" wire:model.defer="name">
                                </div>
                                <div class="form-group col-md-6">
                                    <x-form.select label="Department" wire:model="department_id" name="department_id" required>
                                        <option value="-1" disabled>Select Department</option>
                                        @foreach ($departments as $key => $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                                <div class="row">
                                    <div style="padding-top: 10px;">
                                        <x-action.button text="Submit" type="submit" wire:click.prevent="store()" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </x-card.base>
    </x-layouts.page-header>
