<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Logo Settings">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Logo Settings" />
        </x-slot>

    </x-layouts.page-header>

    <div class="row">
        <div class="row staff-grid-row">
            <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-3 d-flex">
                <div class="profile-widget w-100">
                    <form wire:submit.prevent="submit">
                        <div class="profile-img-wrap edit-img">
                            {{-- <img class="inline-block" src="{{ asset('assets/img/profiles/avatar-02.jpg')}}" alt="User Image"> --}}
                            @if ($print_logo)
                                <img src="{{ $print_logo->temporaryUrl() }}">
                            @else
                                <img src="{{ $saved_print_logo }}" alt="Print Logo">
                            @endif
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" wire:model="print_logo">
                            </div>
                        </div>
                        <h4 class="user-name m-t-10 mb-0 text-ellipsis"><a href="client-profile.html">Print Logo</a>
                        </h4>
                        <x-action.button type="submit" text="Update" />
                    </form>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-3 d-flex">
                <div class="profile-widget w-100">
                    <form wire:submit.prevent="submit">
                        <div class="profile-img-wrap edit-img">
                            {{-- <img class="inline-block" src="{{ asset('assets/img/profiles/avatar-02.jpg')}}" alt="User Image"> --}}
                            @if ($app_logo)
                                <img src="{{ $app_logo->temporaryUrl() }}">
                            @else
                                <img src="{{ $saved_app_logo }}" alt="App Logo">
                            @endif
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" wire:model="app_logo">
                            </div>
                        </div>
                        <h4 class="user-name m-t-10 mb-0 text-ellipsis"><a href="client-profile.html">App Logo</a></h4>
                        <x-action.button type="submit" text="Update" />
                    </form>
                </div>
            </div>

        </div>
    </div>

</x-layouts.page>
