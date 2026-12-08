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

    <x-layouts.page-header title="Profile">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Profile" />
        </x-slot>
    </x-layouts.page-header>

    <div class="card mb-0">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="profile-view">
                        <div class="profile-img-wrap">
                            <div class="profile-img">
                                {{-- <img src="{{ asset('user/images/' . $avatar) }}" alt="User Image"> --}}
                                <img src="{{ $avatar }}" alt="User Image">
                            </div>
                        </div>
                        <div class="profile-basic">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="profile-info-left">
                                        <h3 class="user-name m-t-0 mb-0">{{ $user->first_name }} {{ $user->surname }}
                                        </h3>
                                        {{-- <h6 class="text-muted">{{ $user->roles[0]?->name}}</h6> --}}
                                        @if (isset($user->roles[0]?->name))
                                            <small class="text-muted">{{ $user->roles[0]?->name }}</small>
                                        @else
                                            <small class="text-muted">No role</small>
                                        @endif

                                        <div class="staff-id">Date of Join : {{ $user->created_at }}</div>
                                        {{-- <div class="small doj text-muted">Date of Join : {{ $user->created_at}}
                                        </div> --}}
                                        {{-- <div class="staff-msg"><a class="btn btn-custom" href="chat.html">Send Message</a></div> --}}
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <ul class="personal-info">
                                        <li hidden>
                                            <div class="title">Phone:</div>
                                            <div class="text">{{ $user->phone_number }}</div>
                                        </li>
                                        <li>
                                            <div class="title">Email:</div>
                                            <div class="text">{{ $user->email }}</div>
                                        </li>
                                        <li hidden>
                                            <div class="title">ID Number:</div>
                                            <div class="text">{{ $user->id_number }}</div>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="pro-edit"><a class="edit-icon" href="{{ route('account.update-profile') }}"><i
                                    class="fa-solid fa-pencil"></i></a></div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card tab-box">
        <div class="row user-tabs">
            <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                <ul class="nav nav-tabs nav-tabs-bottom">
                    <li class="nav-item"><a href="#emp_profile" data-bs-toggle="tab" class="nav-link active">Profile</a>
                    </li>

                    <li class="nav-item"><a href="#tasks" data-bs-toggle="tab" class="nav-link">Tasks</a></li>
                    <li class="nav-item"><a href="#notifications" data-bs-toggle="tab" class="nav-link">Notifications</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="tab-content">

        <div id="emp_profile" class="pro-overview tab-pane fade show active">
            <div class="row">
                <div class="col-md-6 d-flex">
                    <div class="card profile-box flex-fill">
                        <div class="card-body">
                            <h3 class="card-title">Personal Information</h3>
                            <ul class="personal-info">
                                <li>
                                    <div class="title">Gender</div>
                                    <div class="text">{{ $user->gender }}</div>
                                </li>
                                <li>
                                    <div class="title">Birthday</div>
                                    <div class="text">{{ $user->birthday }}</div>
                                </li>
                                <li hidden>
                                    <div class="title">Marital status</div>
                                    <div class="text">{{ $user->marital_status }}</div>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="tab-pane fade" id="tasks">
            <div class="table-responsive table-newdatatable">
                <div class="row">
                    <div class="pb-2 col-md-4 col-xl-3">
                        <x-form.select wire:model.live.debounce.750ms="status" placeholder="Type to status">
                            <option value="">-- Select Status --</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->status }}">{{ $status->status }}</option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="pb-2 col-md-4 col-xl-3">
                        <x-form.input label="Start Date" wire:model.live="startDate" name="startDate" type="date" />
                    </div>

                    <div class="pb-2 col-md-4 col-xl-3">
                        <x-form.input label="End Date" wire:model.live="endDate" name="endDate" type="date" />
                    </div>
                </div>
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th style="padding:20px">Project Task</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($tasks))
                            @foreach ($tasks as $key => $data)
                                <tr>
                                    <td><a href="{{ route('knowledgebase.supervisor.edit', $data->id) }}">{{ $data?->id }}</a>
                                    </td>
                                    <td>

                                        <span> {{ $data?->project?->name }} {{ $data?->name }}</span>

                                    </td>
                                    <td>{{ $data?->start_date }}</td>
                                    <td>{{ $data?->end_date }}</td>
                                    <td> {{ $data?->status }} </td>
                                </tr>
                            @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="notifications">
            <div class="">
                @if (auth()->user() &&
                        auth()->user()->notifications->isNotEmpty()
                )
                    <x-card.base>
                        <div class="card">
                            <div class="card-body">
                                @foreach (auth()->user()->notifications as $key => $data)
                                    <div class="notification_text">
                                        <p><a class="dropdown-item" href="{{ route('notification.show', $data->id) }}">{{ $data->data['data'] }}</a>
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </x-card.base>
                @else
                    <span class="dropdown-item">No notifications</span>
                @endif
            </div>
        </div>

        {{-- <div class="tab-pane fade" id="emp_projects">
        <div class="row">

        </div>
      </div> --}}

        <div class="tab-pane fade" id="emp_assets">
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Asset ID</th>
                            <th>Assigned Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>
                                <a href="assets-details.html" class="table-imgname">
                                    <img src="assets/img/laptop.png" class="me-2" alt="Laptop Image">
                                    <span>Laptop</span>
                                </a>
                            </td>
                            <td>AST - 001</td>
                            <td>22 Nov, 2022 10:32AM</td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        {{-- </div> --}}
        <div class="tab-pane fade" id="emp_appraisals">
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>Appraisal ID</th>
                            <th>Subject</th>
                            <th>Desired Deadline</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($employee_appraisals))
                            @foreach ($employee_appraisals as $key => $data)
                                <tr>
                                    <td><a href="{{ route('appraisal.show', $data->id) }}">{{ $data?->id }}</a>
                                    </td>
                                    <td>

                                        <span>{{ $data?->subject }}</span>

                                    </td>
                                    <td>{{ $data?->desired_deadline }}</td>
                                </tr>
                            @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="appraisals_summaries">
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>Appraisal ID</th>
                            <th>Subject</th>
                            <th>Desired Deadline</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($employee_appraisals))
                            @foreach ($employee_appraisals as $key => $data)
                                <tr>
                                    <td><a href="{{ route('knowledgebase.summary.edit', $data->id) }}">{{ $data?->id }}</a>
                                    </td>
                                    <td>

                                        <span>{{ $data?->subject }}</span>

                                    </td>
                                    <td>{{ $data?->desired_deadline }}</td>
                                </tr>
                            @endforeach
                        @endif

                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- profile dialog --}}
    <div id="profile_info" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Profile Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="profile-img-wrap edit-img">
                                    <img class="inline-block" src="{{ asset('assets/img/profiles/avatar-02.jpg') }}" alt="User Image">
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
                                            <x-form.input label="ID Number" wire:model="id_number" placeholder="ID Number" />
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
                                    <x-form.input label="Phone Number" placeholder="Phone Number" wire:model="phone_number" />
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
                </div>
            </div>
        </div>
    </div>

</x-layouts.page>
