<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="members">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="members" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('board_member.edit') }}" title="Add member" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' wire:click.prevent="exportPdf" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-1">

            <div class="pb-2 col-md-4 col-xl-2" style="margin-top:25px;">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by name" />
            </div>
        </div>
        <div class=" row" style="margin-top: 10px;">
            <div class="col-md-12">
                <x-data.table>
                    <x-slot:thead>
                        <th></th>
                        <th>Member ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Organization</th>
                        <th class="text-nowrap">Gender</th>
                        <!-- <th>Role</th> -->
                        <th class="text-right no-sort">Action</th>
                    </x-slot>
                    <x-slot:tbody>

                        @forelse ($board_members as $member)
                            <tr>
                                <td>
                                    @if ($member?->avatar)
                                        <img class="inline-block" src="{{ \Storage::url($member->avatar) }}" alt="Image"
                                            style="width: 20px; height: 20px; object-fit: contain;  border-radius: 20px;">
                                    @else
                                        <img class="inline-block" src="{{ asset('assets/img/profiles/avatar-02.jpg') }}" alt="member Image"
                                            style="width: 20px; height: 20px; object-fit: contain;  border-radius: 20px;">
                                    @endif
                                </td>
                                <td>BM{{ $member->id }}</td>
                                <td>{{ $member->name }} </td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->phone_number }}</td>
                                <td>{{ $member->organization ?? '-' }}</td>
                                <td>{{ $member->gender->name ?? '-' }}</td>
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                class="material-icons">more_vert</i></a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="{{ route('board_member.edit', $member->id) }}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                            @if ($member->deactivated_at)
                                                <a class="dropdown-item" href="{{ url('members/disable/' . $member->id) }}">
                                                    <i class="fa fa-check m-r-5"></i> Enable
                                                </a>
                                            @else
                                                <a class="dropdown-item" href="{{ url('members/disable/' . $member->id) }}">
                                                    <i class="fa fa-ban m-r-5"></i> Disable
                                                </a>
                                            @endif

                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    No members were found
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </div>
        </div>
        <x-nav.pagination>
            {{ $board_members->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
