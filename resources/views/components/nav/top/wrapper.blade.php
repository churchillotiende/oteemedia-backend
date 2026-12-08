<div class="header">
    <div class="header-left">
        <a href="{{ route('home') }}" class="logo oteelabs-logo" aria-label="OteeLabs">
            <span style="font-size: 22px; font-weight: 700; letter-spacing: 0.2px; color: inherit; white-space: nowrap;">OteeLabs</span>
        </a>
    </div>

    <a id="toggle_btn" href="javascript:void(0);">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>

    <div class="page-title-box">
        {{-- <h3>A.B.N</h3> --}}
    </div>

    <a id="mobile_btn" class="mobile_btn" href="#sidebar"><i class="fa-solid fa-bars"></i></a>

    <ul class="nav user-menu">
        @can('do-employee-actions')
            <livewire:projects.timesheet-modal key="{{ now() }}" />
        @endcan

        <li class="nav-item dropdown has-arrow main-drop" x-data="{
            notifications: {{ auth()->user()->unreadNotifications->count() }},
            async clearNotifications() {
                try {
                    let response = await fetch('{{ route('notifications.clear') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        }
                    });
        
                    if (response.ok) {
                        this.notifications = 0; // Update the notification count to 0
                    } else {
                        console.error('Failed to clear notifications');
                    }
                } catch (error) {
                    console.error('Error clearing notifications:', error);
                }
            }
        }">
            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                <i class="fa fa-bell"></i>
                <span class="badge badge-pill badge-primary" x-text="notifications"></span>
            </a>

            <div class="dropdown-menu">
                <template x-if="notifications > 0">
                    <div>
                        @foreach (auth()->user()->unreadNotifications as $data)
                            <a class="dropdown-item" href="{{ route('notification.show', $data->id) }}">{{ $data->data['data'] }}</a>
                        @endforeach
                    </div>
                </template>

                <template x-if="notifications === 0">
                    <span class="dropdown-item">No notifications</span>
                </template>

                <div style="float:right;margin-right:17px">
                    <button @click="clearNotifications" class="btn btn-sm btn-primary">Clear</button>
                </div>
            </div>
        </li>

        <li class="nav-item dropdown has-arrow main-drop">
            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                @if (auth()->user()->avatar)
                    <span class="user-img">
                        <img src="{{ Illuminate\Support\Facades\Storage::url(auth()->user()->avatar) }}" alt="User Image" />
                        <span class="status online"></span>
                    </span>
                @endif
                <span>{{ auth()->user()->first_name }}</span>
            </a>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('account.profile') }}">My Profile</a>
                <form action="{{ route('auth.logout') }}" method="POST">
                    @csrf
                    <button class="dropdown-item" href="{{ route('auth.logout') }}">Logout</button>
                </form>
            </div>
        </li>
    </ul>

    <div class="dropdown mobile-user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-ellipsis-vertical"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="{{ route('account.profile', auth()->user()->id) }}">My Profile</a>
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button class="dropdown-item" href="{{ route('auth.logout') }}">Logout</button>
            </form>
        </div>
    </div>
</div>
