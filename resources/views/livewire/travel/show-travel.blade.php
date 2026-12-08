<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="View Travel">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Travel List" href="{{ route('travel.list') }}" />
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            {{-- <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printPage" /> --}}
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" id="printButton" />
        </x-slot>

    </x-layouts.page-header>

    <main class="row gap-1">
        <x-card.base>
            <h4>Travel Details</h4>
            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Email
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $travel->email }}
                </div>
            </div>
            @if (isset($travel->nationality))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Nationality
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->nationality }}
                    </div>
                </div>
            @endif

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Reference Number
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $travel->reference_no }}
                </div>
            </div>

            @if (isset($travel->staff))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Staff
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->staff }}
                    </div>
                </div>
            @endif
            @if (isset($travel->programme))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Programme
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->programme }}
                    </div>
                </div>
            @endif
            @if (isset($travel->project->name))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Project
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->project->name }}
                    </div>
                </div>
            @endif
            @if (isset($travel->country))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Country To Visit
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->country }}
                    </div>
                </div>
            @endif
            @if (isset($travel->travel_date))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Travel Date
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->travel_date }}
                    </div>
                </div>
            @endif
            @if (isset($travel->hotel_contact))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Hotel Contact
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->hotel_contact }}
                    </div>
                </div>
            @endif
            @if (isset($travel->visited_party))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Visited Party
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->visited_party }}
                    </div>
                </div>
            @endif
            @if (isset($travel->hotel_name))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Hotel Name
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->hotel_name }}
                    </div>
                </div>
            @endif
            @if (isset($travel->hotel_address))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Hotel Address
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->hotel_address }}
                    </div>
                </div>
            @endif
            @if (isset($travel->approval_date))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Approval Date
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->approval_date }}
                    </div>
                </div>
            @endif
            @if (isset($travel->passport_number))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Passport Number
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->passport_number }}
                    </div>
                </div>
            @endif
            @if (isset($travel->state))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        State
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->state }}
                    </div>
                </div>
            @endif
            @if (isset($travel->phone))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Phone
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->phone }}
                    </div>
                </div>
            @endif
            @if (isset($travel->visited_party_phone))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Visited Party Phone
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->visited_party_phone }}
                    </div>
                </div>
            @endif
            @if (isset($travel->donor))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Donor
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->donor }}
                    </div>
                </div>
            @endif
            @if (isset($travel->kin_name))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Next of Kin Name
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->kin_name }}
                    </div>
                </div>
            @endif
            @if (isset($travel->kin_relationship))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Next of Kin Relationship
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->kin_relationship }}
                    </div>
                </div>
            @endif
            @if (isset($travel->kin_contact))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Next of Kin Contact
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->kin_contact }}
                    </div>
                </div>
            @endif
            @if (isset($travel->allergies))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Allergies
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->allergies }}
                    </div>
                </div>
            @endif
            @if (isset($travel->dietary_needs))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Dietary Needs
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->dietary_needs }}
                    </div>
                </div>
            @endif
            @if (isset($travel->medical_conditions))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Medical Conditions
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->medical_conditions }}
                    </div>
                </div>
            @endif
            @if (isset($travel->blood_group))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Blood Group
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->blood_group }}
                    </div>
                </div>
            @endif
            @if (isset($travel->travel_purpose))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        ravel Purpose
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->travel_purpose }}
                    </div>
                </div>
            @endif
            @if (isset($travel->visited_again))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Have you visited again
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->visited_again }}
                    </div>
                </div>
            @endif
            @if (isset($travel->speak_local_language))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Speak local language
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->speak_local_language }}
                    </div>
                </div>
            @endif
            @if (isset($travel->travel_refusal))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Travel Refusal
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->travel_refusal }}
                    </div>
                </div>
            @endif
            @if (isset($travel->security_awareness))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Security Awareness
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->security_awareness }}
                    </div>
                </div>
            @endif
            @if (isset($travel->country_experience))
                <div class="row g-2">
                    <div class="col-2 col-md-1 py-2">
                        Country Experience
                    </div>
                    <div class="col-10 col-md-11 border-bottom py-2">
                        {{ $travel->country_experience }}
                    </div>
                </div>
            @endif

        </x-card.base>

    </main>

</x-layouts.page>
