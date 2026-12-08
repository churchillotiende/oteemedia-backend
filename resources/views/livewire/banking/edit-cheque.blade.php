<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $cheque?->title ?? 'Create cheque' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="cheque" href="{{ route('cheques.list') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('cheques.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12 col-md-12">
                    <x-form.input label="Title*" placeholder="The cheque's title" wire:model="title" name="title" />
                </div> <br>

                <div class="col-md-12">
                    <x-form.select label="Payment Reference" wire:model="payment_id" name="payment_id">
                        <option value="-1" disabled>--Select Payment Reference--</option>
                        @foreach ($references as $reference)
                            <option value="{{ $reference->id }}">
                                {{ $reference?->cheque_number }} </option>
                        @endforeach
                    </x-form.select>
                </div>

                <br>

                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Description" @updated="set('description', $event.detail)" />
                </div> <br>

                <x-card.base>
                    <h4 class ="mb-3">Support Documents</h4>
                    @foreach ($media as $i => $field)
                        <div class="d-flex col-12 align-items-end mb-2" wire:key="{{ $field['uuid'] }}">
                            <div class="px-2">
                                <x-action.button outline="1" wire:click="removeMedia({{ $i }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                            </div>

                            <div class="row g-2 flex-grow-1" wire:key="{{ $field['uuid'] }}">
                                <div class="col-12 col-md-6">
                                    <x-form.input type="text" label="Document Name" placeholder="Document Name" wire:model="media.{{ $i }}.name"
                                        name="media.{{ $i }}.name" />
                                </div>

                                <div class="col-12 col-md-6">
                                    <x-form.input type="file" wire:model="media.{{ $i }}.path" name="media.{{ $i }}.path" accept="application/pdf">
                                        <x-slot:label>
                                            <span class="d-flex justify-content-between w-100">
                                                <span>Document</span>
                                                @if ($field['current_path'])
                                                    <a href="{{ \Storage::url($field['current_path']) }}" target="_blank" rel="noopener noreferrer">
                                                        Download Current
                                                    </a>
                                                @endif
                                            </span>
                                        </x-slot:label>
                                    </x-form.input>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-center mt-2">
                        <x-action.button text="Add Media" outline="1" wire:click="addMedia" icon="fa-solid fa-plus" />
                    </div>
                </x-card.base>
            </div>
        </x-card.base>

        @canany(['policies.create', 'policies.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>

</x-layouts.page>
