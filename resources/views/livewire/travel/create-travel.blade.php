<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Travel">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Travel List" href="{{ route('travel.list') }}" />
            <x-nav.crumbs.active title="Create Travel" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('travel.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">

                <div class="col-md-4">
                    <x-form.input label="Programme" placeholder="Programme" wire:model="programme" />
                </div>

                <div class="col-md-4">
                    <x-form.select label="Project(if applicable)" wire:model="project_id">
                        <x-slot:slot>
                            <option>-- Select Project --</option>
                            @foreach ($projects as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.select label="Nationality" wire:model="nationality">
                        <x-slot:slot>
                            <option>-- Select Country --</option>
                            @foreach ($countries as $item)
                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>

            </div>
            <div class="row" style="padding-top: 20px;">

                <div class="col-md-6">
                    <x-form.input label="Date of travel" type="date" wire:model="travel_date" name="travel_date" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Date approval required by" type="date" wire:model="approval_date" />
                </div>
                {{-- <div class="col-md-4">
                    <x-form.input label="Reference Number" placeholder="Reference Number" wire:model="reference_no" />
                </div> --}}
            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.input label="Passport Number" placeholder="Passport Number" wire:model="passport" />
                </div>
                <div class="col-md-4">
                    <x-form.select label="Country" wire:model="country">
                        <x-slot:slot>
                            <option>-- Select Country --</option>
                            @foreach ($countries as $item)
                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.input label="States/regions to be visited" placeholder="States/regions to be visited" wire:model="state" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div class="col-md-4">
                    <x-form.input label="Telephone Number" placeholder="Telephone Number" wire:model="phone" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="People/organizations to be visited" placeholder="People/organizations to be visited" wire:model="visited_party" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Contact details of those to be visited" placeholder="Contact details of those to be visited" wire:model="visited_party_phone" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div class="col-md-4">
                    <x-form.select label="Activity funded/supported by" wire:model="donor">
                        <x-slot:slot>
                            <option>-- Select Donor --</option>
                            @foreach ($donors as $item)
                                <option value="{{ $item->name }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.input label="Hotel name" placeholder="Hotel name" wire:model="hotel_name" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Hotel contact" placeholder="Hotel contact" wire:model="hotel_contact" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div class="col-md-4">
                    <x-form.input label="Hotel address" placeholder="Hotel address" wire:model="hotel_address" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Next of Kin Name" placeholder="Next of Kin Name" wire:model="kin_name" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Next of Kin Relationship" placeholder="Next of Kin Relationship" wire:model="kin_relationship" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div class="col-md-4">
                    <x-form.input label="Next of Kin Contact" placeholder="Next of Kin Contact" wire:model="kin_contact" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Known allergies (food, medical or environmental)" placeholder="Next of Kin Name" wire:model="allergies" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Dietary needs" placeholder="Dietary needs" wire:model="dietary_needs" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div class="col-md-4">
                    <x-form.select label="Speak local language" wire:model="speak_local_language">
                        <x-slot:slot>
                            <option>-- Select --</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.input label="Blood Group" placeholder="Blood Group" wire:model="blood_group" />
                </div>
                <div class="col-md-4">
                    <x-form.select label="Have you visited again" wire:model="visited_again">
                        <x-slot:slot>
                            <option>-- Select --</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </x-slot>
                    </x-form.select>
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Purpose of visit" placeholder="Purpose of visit" wire:model="travel_purpose" />
                </div>

            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Medical conditions" placeholder="Medical conditions" wire:model="medical_conditions" />
                </div>

            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Specify if you have extensive knowledge of the country you are visiting (gained from residence, citizenship or work experience there)"
                        placeholder="Specify if you have extensive knowledge of the country you are visiting (gained from residence, citizenship or work experience there)"
                        wire:model="country_experience" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Have you attended any security awareness training? If so, provide details (training provider and date)"
                        placeholder="Have you attended any security awareness training? If so, provide details (training provider and date)" wire:model="security_awareness" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="I am aware of this visit and authorise / do not authorise it, based on the details above"
                        placeholder="I am aware of this visit and authorise / do not authorise it, based on the details above" wire:model="travel_refusal" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div style="padding-top: 20px;">
                    <x-action.button text="Submit" type="submit" />
                </div>
            </div>
    </form>

</x-layouts.page>
