<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Appraisal Summary">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Appraisals" href="{{ route('appraisals.summaries.list') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal" />
            <x-action.back-link href="{{ route('appraisals.summaries.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">

        <x-card.base>
            <h4>Base Data</h4>
            <div class="row g-2 mb-2">
                <div class="col-2 col-md-1 py-2">
                    Name
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $appraisal->subject }}
                </div>
                <div class="col-2 col-md-1 py-2">
                    Desired Deadline
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $appraisal->desired_deadline }}
                </div>
                <div class="col-2 col-md-1 py-2">
                    Description
                </div>
                <div class="col-10 col-md-11 border-bottom py-2 mb-3">
                    {!! $appraisal->description !!}
                </div>

            </div>
            @if (!empty($appraisal_template_id) && $selected_template)
                @php
                    // Group sections by title
                    $groupedSections = $selected_template->sections
                        ->groupBy('title')
                        ->map(function ($groupedSections) {
                            $firstSection = $groupedSections->first();
                            return [
                                'id' => $firstSection->id,
                                'title' => $firstSection->title,
                                'description' => $firstSection->description,
                                'sub_sections' => $groupedSections
                                    ->flatMap(function ($section) {
                                        return $section->subSections;
                                    })
                                    ->toArray()
                            ];
                        })
                        ->values()
                        ->toArray();
                @endphp

                @foreach ($groupedSections as $section_idx => $section)
                    <x-card.base key="{{ $section_idx }}" class="col-12 mt-3">
                        <div class="mb-3">
                            <div class="fw-semibold fs-6 text-capitalize">
                                {{ $section['title'] }}
                            </div>
                            <div class="fs-6">{{ $section['description'] }}</div>
                        </div>
                        @foreach ($section['sub_sections'] as $subSection)
                            <div class="row g-2 border-start border-3 mt-2 ml-2 pl-4 shadow-sm pb-2" wire:key="{{ $subSection['id'] }}">
                                <div class="mb-3">
                                    <div class="fw-semibold fs-6 text-capitalize">
                                        {{ $subSection['title'] }}
                                    </div>
                                    <div class="fs-6">{{ $subSection['description'] }}</div>
                                </div>

                                <div class="row g-2">
                                    @if (isset($subSection['appraisal_fields']) && count($subSection['appraisal_fields']) > 0)
                                        @foreach ($subSection['appraisal_fields'] as $templateField)
                                            @php
                                                // Determine if $templateField is an array or an object
                                                $isArray = is_array($templateField);
                                                $fieldId = $isArray ? $templateField['id'] ?? null : $templateField->id ?? null;
                                                $fieldTitle = $isArray ? $templateField['title'] ?? null : $templateField->title ?? null;
                                                $fieldType = $isArray ? $templateField['type'] ?? null : $templateField->type ?? null;

                                                // Fetch the corresponding field data
                                                $fieldData = $fields[$fieldId] ?? null;
                                            @endphp

                                            <div class="col-12 {{ count($subSection['appraisal_fields']) > 1 && !in_array($fieldType, ['textarea', 'richtext']) ? 'col-md-6' : '' }}"
                                                wire:key="{{ $fieldId }}">
                                                <div class="form-group">
                                                    <label class="form-label">{{ $fieldTitle }}</label>

                                                    @if ($fieldData)
                                                        @if ($fieldType === 'textarea' || $fieldType === 'richtext')
                                                            <div class="form-control-plaintext">
                                                                {!! $fieldData['value'] !!}
                                                            </div>
                                                        @elseif($fieldType === 'file' && $fieldData['value'] && is_string($fieldData['value']))
                                                            <div class="form-control-plaintext">
                                                                <a href="{{ \Storage::url($fieldData['value']) }}" target="_blank" rel="noopener noreferrer">
                                                                    Download Current
                                                                </a>
                                                            </div>
                                                        @else
                                                            <div class="form-control-plaintext">
                                                                {{ $fieldData['value'] }}
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div class="form-control-plaintext text-muted">
                                                            No data available
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="alert alert-warning">No appraisal fields available for this
                                            subsection.</div>
                                    @endif
                                </div>

                            </div>
                        @endforeach

                    </x-card.base>
                @endforeach
            @endif

        </x-card.base>
    </form>
    <form class="row gap-1 mt-3" action="" wire:submit.prevent="submit_comment">
        <x-card.base>
            <div class="mb-3">
                <label class="form-label">Your Comment:</label>
                <textarea class="form-control" wire:model="comment" rows="4" name="comment"></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Submit" type="submit" />
            </div>
        </x-card.base>
    </form>

    <x-card.base>
        <h4>Comments</h4>
        @foreach ($appraisal->comments as $comment)
            <div class="row g-2">
                <div class="col-12 border-bottom py-2">
                    <div class="row g-2">
                        <div class="col-auto">
                            <img src="{{ asset('images/user.png') }}" alt="User Avatar" class="img-fluid rounded-circle" width="50" height="50" />
                        </div>
                        <div class="col">
                            {{-- <div class="fw-bold">{{ $comment->user->name }}</div> --}}
                            <div class="fs-6 text-muted">{{ $comment->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="fs-6">{{ $comment->comment }}</div>
                </div>
            </div>
        @endforeach
    </x-card.base>
    <x-layouts.modal id="sendEmailModal" title="Send Appraisal Summary via Mail ?" size="md">
        <form class="row g-2" wire:submit.prevent="sendEmails">
            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Send" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>

</x-layouts.page>
