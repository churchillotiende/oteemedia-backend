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

    <x-layouts.page-header title="{{ $minute?->title }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Minute" href="{{ route('minutes.index') }}" />
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('minutes.index') }}" />
            @can('minutes.update')
                <x-action.edit-link href="{{ route('minute.edit', $minute->id) }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <main class="row gap-1">
        <x-card.base>
            <h4>Base Data</h4>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Meeting Date
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $minute->meeting_date }}
                </div>
            </div>
            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Meeting Title
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $minute->title }}
                </div>
            </div>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Description
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {!! $minute->description !!}
                </div>
            </div>
        </x-card.base>
        <x-card.base>
            <div class="row">
                <div class="col-md-6">
                    <h5>Email to Board Members</h5>
                </div>
                <div class="col-md-6">
                    <div style="margin-bottom: 20px;">
                        <x-action.button text="Send" wire:click.prevent="sendEmails" />
                    </div>
                </div>

            </div>

            <x-data.table>
                <x-slot:thead>
                    <th>
                        <input type="checkbox" wire:model="selectAll" wire:click="toggleSelectAll" />
                    </th>
                    <th>
                        Member ID
                    </th>
                    <th>
                        Member Name
                    </th>
                    <!-- Add other leave-related permissions as needed -->
                </x-slot:thead>
                <x-slot:tbody>
                    @foreach ($members_data as $data)
                        <tr>
                            <td>
                                <input type="checkbox" id="member-{{ $data->id }}" wire:model="selectedMembers.{{ $data->id }}" value="{{ $data->id }}"
                                    wire:click="toggleSelectedMember" />
                                <label for="employee-{{ $data->id }}" class="custom_check"></label>
                            </td>
                            <td>BM{{ $data->id }}</td>
                            <td>{{ $data->name }}</td>
                        </tr>
                    @endforeach
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>

        @if ($media_path)
            <div class="row g-2">
                <object style="width: 100%; height: 90vh" type="application/pdf" data="{{ \Storage::url($media_path) }}"></object>
            </div>
        @endif

    </main>
</x-layouts.page>
