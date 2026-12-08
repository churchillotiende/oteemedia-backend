<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Profile">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Profile" href="{{ route('account.profile') }}" />
            <x-nav.crumbs.active title="Edit Profile" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="col-md-12">
                <div class="profile-img-wrap edit-img">
                    {{-- <img class="inline-block" src="{{ asset('assets/img/profiles/avatar-02.jpg')}}" alt="User Image"> --}}
                    @if ($avatar)
                        <img src="{{ $avatar->temporaryUrl() }}">
                    @else
                        <img src="{{ $photo }}">
                    @endif
                    <div class="fileupload btn">
                        <span class="btn-text">edit</span>
                        <input class="upload" type="file" wire:model="avatar">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="input-block mb-3">
                            <x-form.input label="First Name" placeholder="First Name" wire:model="first_name" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-block mb-3">
                            <x-form.input label="Last Name" placeholder="Last Name" wire:model="surname" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-block mb-3">
                            <x-form.input label="Email" type="email" placeholder="Email" wire:model="email" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-block mb-3">
                            <x-form.input label="Birth Date" wire:model="birthday" type="date" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-block mb-3">
                            <x-form.input label="ID Number / Passport Number" wire:model="id_number" placeholder="ID Number / Passport Number" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-block mb-3">
                            <x-form.select label="Gender" wire:model="gender">
                                <x-slot:slot>
                                    <option>-- Select Gender --</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>

                                </x-slot>
                            </x-form.select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="input-block mb-3">
                    <x-form.input label="Address" placeholder="Address" wire:model="address" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-block mb-3">
                    <x-form.select label="Country" wire:model="country">
                        <x-slot:slot>
                            <option>-- Select Country --</option>
                            @foreach ($countries as $item)
                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-block mb-3">
                    <x-form.input label="Religion" placeholder="Religion" wire:model="religion" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-block mb-3">
                    <x-form.input label="Phone Number" placeholder="Phone Number" wire:model="phone_number" type="number" />
                </div>
            </div>

            <div class="col-md-6">
                <div class="input-block mb-3">
                    <x-form.select label="Marital Status" wire:model="marital_status">
                        <x-slot:slot>
                            <option>-- Select Marital Status --</option>
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Divoced">Divoced</option>
                            <option value="Separated">Separated</option>
                        </x-slot>
                    </x-form.select>
                </div>
            </div>

        </div>
        <div class="submit-section">
            <x-action.button text="Submit" type="submit" />
        </div>
    </form>

</x-layouts.page>
