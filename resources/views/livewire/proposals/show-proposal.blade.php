<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $proposal?->title }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            @can('do-partner-actions')
                <x-nav.crumbs.link title="Proposals" href="{{ route('partners.proposals') }}" />
            @else
                <x-nav.crumbs.link title="Proposals" href="{{ route('proposals') }}" />
            @endcan
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            @can('do-partner-actions')
                <x-action.back-link href="{{ route('partners.proposals') }}" />
            @else
                <x-action.back-link href="{{ route('proposals') }}" />
            @endcan
            @can('do-partner-actions')
                <x-action.edit-link href="{{ route('partners.proposals.edit', $proposal->id) }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <main class="row gap-1">
        <x-card.base>
            <h4>Base Data</h4>
            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Name
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $proposal->title }}
                </div>
            </div>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Thematic Area
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $proposal->thematic_area }}
                </div>
            </div>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Template
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $proposal->template_name }}
                </div>
            </div>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Budget
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $proposal->budget }}
                </div>
            </div>
        </x-card.base>

        @foreach ($proposal->template_sections as $section)
            <x-card.base>
                <h4 class="text-capitalize fs-4">{{ $section->title }}</h4>
                <div class="">{{ $section->description }}</div>

                @foreach ($section->sub_sections as $subSection)
                    <div class="pb-2 mt-4">
                        <h4 class="text-capitalize">{{ $subSection->title }}</h4>
                        <div class="">{{ $subSection->description }}</div>
                        @foreach ($subSection->template_fields as $templateField)
                            <div class="py-2 row g-2">
                                <div class="col-3 col-md-3 py-2 text-capitalize">
                                    {{ $templateField->title }}
                                </div>
                                <div class="col-10 col-md-9 border-bottom py-2">
                                    @if ($fields[$templateField->id] ?? null)
                                        @if (in_array($templateField->type, ['text', 'number', 'textarea']))
                                            {{ $fields[$templateField->id]['value'] }}
                                        @endif
                                        @if ($templateField->type == 'file' && $fields[$templateField->id]['value'])
                                            <a href="{{ \Storage::url($fields[$templateField->id]['value']) }}" target="_blank" rel="noopener noreferrer">
                                                Download File
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </x-card.base>
        @endforeach

        <x-card.base>
            <div class="flex flex-row gap-2">
                <x-action.button text="Discuss" icon="fa-solid fa-comments" outline="1" wire:click="discuss" />
                <x-action.button text="Send" icon="fa-solid fa-envelope" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal" />
            </div>
        </x-card.base>

        <div class="d-flex flex-column align-items-center justify-content-center gap-1 text-center pt-2">
            @foreach ($activity_logs as $log)
                <div class="col-12 col-md-6 col-lg-5">
                    <x-card.base>
                        <div class="d-flex gap-2 align-items-center">
                            <div class="rounded-pill bg-primary text-white d-flex justify-content-center align-items-center" style="width: 3rem; height: 3rem;">
                                <span>
                                    {{ $log->initials }}
                                </span>
                            </div>

                            <div class="d-flex flex-column align-items-start">
                                <span class="fs-6" key="{{ $log->id }}">
                                    {{ $log->description }}</span>
                                <span class="text-sm text-secondary">
                                    {{ $log->created_at }}:
                                </span>
                            </div>
                        </div>
                    </x-card.base>
                </div>
            @endforeach
        </div>
    </main>

    <x-layouts.modal id="sendEmailModal" title="Send Proposal via Mail" size="lg">
        <form class="row g-2" wire:submit.prevent="sendEmails">
            @foreach ($emails as $key => $email)
                <div class="col-12" key="key">
                    <x-form.input label="Email*" type="email" placeholder="Email Address" wire:model="emails.{{ $key }}" name="emails.{{ $key }}" />
                </div>
            @endforeach
            <div class="col-12">
                <x-action.button outline="1" text="Add Email" icon="fa-solid fa-plus" wire:click="addEmail" />
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Send" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>
