<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employees">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employees" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('all/employee/store') }}" title="Add Employee" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-1">

            <div class="pb-2 col-md-4 col-xl-2" style="margin-top:25px;">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="email" placeholder="Type to search">
                    <option value="" selected>-- Select Email --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->email }}">{{ $user->email }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="phone" placeholder="Type to search">
                    <option value="" selected>-- Select Phone Number --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->phone }}">{{ $user->phone }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-2">
                <x-form.select wire:model.live.debounce.750ms="department_id" placeholder="Type to search">
                    <option value="" selected>-- Select Department --</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-2">
                <x-form.select wire:model.live.debounce.750ms="gender_id" placeholder="Type to search">
                    <option value="" selected>-- Select Gender --</option>
                    @foreach ($genders as $gender)
                        <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
        </div>
        <div class=" row" style="margin-top: 10px;">
            <div class="col-md-12">
                <x-data.table>
                    <x-slot:thead>
                        <th>Picture</th>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Department</th>
                        <th class="text-nowrap">Gender</th>
                        <!-- <th>Role</th> -->
                        <th class="text-right no-sort">Action</th>
                    </x-slot>
                    <x-slot:tbody>

                        @forelse ($users as $employee)
                            <tr>
                                <td onclick="window.location = '{{ route('all/employee/store', $employee->id) }}'" style="cursor: pointer">
                                    @if ($employee?->avatar)
                                        <img class="inline-block" src="{{ \Storage::url($employee->avatar) }}" alt="Image"
                                            style="width: 20px; height: 20px; object-fit: contain;  border-radius: 20px;">
                                    @else
                                        <img class="inline-block" src="{{ asset('assets/img/profiles/avatar-02.jpg') }}" alt="User Image"
                                            style="width: 20px; height: 20px; object-fit: contain;  border-radius: 20px;">
                                    @endif
                                </td>
                                <td onclick="window.location = '{{ route('all/employee/store', $employee->id) }}'" style="cursor: pointer">{{ $employee->emp_id }}</td>
                                <td>{{ $employee->name }} </td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->phone }}</td>
                                <td>{{ $employee->department?->name ?? '-' }}</td>
                                <td>{{ $employee->gender->name ?? '-' }}</td>
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                class="material-icons">more_vert</i></a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="{{ route('all/employee/store', $employee->id) }}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                            @if ($employee->deactivated_at)
                                                <a class="dropdown-item" href="{{ url('employees/disable/' . $employee->id) }}">
                                                    <i class="fa fa-check m-r-5"></i> Enable
                                                </a>
                                            @else
                                                <a class="dropdown-item" href="{{ url('employees/disable/' . $employee->id) }}">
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
                                    No employees were found
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </div>
        </div>
        <x-nav.pagination>
            {{ $users->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
