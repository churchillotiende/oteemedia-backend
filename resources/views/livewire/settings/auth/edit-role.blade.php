<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $role?->name ?? 'Create Role' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Roles" href="{{ route('settings.roles') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('settings.roles') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.input label="Name*" placeholder="The roles's name" wire:model="name" name="name" />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <h5>Users</h5>
            <div class="row g-3">
                @foreach ($role_users as $idx => $user)
                    <div class="col-12 col-md-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="role_users.{{ $idx }}.value" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 text-nowrap d-flex flex-column">
                            <span> {{ $user['name'] }} </span>
                            <span> {{ $user['email'] }} </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card.base>

        <x-card.base>
            <x-data.table responsive="false">
                <x-slot:thead>
                    <th class="th-sticky">Permission</th>
                    <th class="th-sticky">View</th>
                    <th class="th-sticky">Create</th>
                    <th class="th-sticky">Update</th>
                    <th class="th-sticky">Delete</th>
                    <th class="th-sticky">Import</th>
                    <th class="th-sticky">Export</th>
                    <th class="th-sticky">Approve</th>
                </x-slot>
                <x-slot:tbody>
                    @foreach ($permission_groupings as $groupingIdx => $permission_grouping)
                        <tr>
                            <td class="text-capitalize">
                                {{ $permission_grouping['grouping_name'] }}
                            </td>

                            @foreach ($permission_grouping['permissions'] as $permissionIdx => $permission)
                                <td>
                                    <label class="custom_check">
                                        <input type="checkbox" wire:model="permission_groupings.{{ $groupingIdx }}.permissions.{{ $permissionIdx }}.value" />
                                        <span class="checkmark"></span>
                                    </label>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </x-slot>
            </x-data.table>
        </x-card.base>

        @canany(['roles.create', 'roles.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>
</x-layouts.page>
