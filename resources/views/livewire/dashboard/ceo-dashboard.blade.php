<!-- resources/views/livewire/ceo-dashboard.blade.php -->

<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="CEO Dashboard">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="CEO Dashboard" />
        </x-slot>
    </x-layouts.page-header>

    <div class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="welcome-box">
                </div>
                <div class="welcome-det">
                    <h3>Welcome, Fassil</h3>
                    <p>{{ now()->format('l, d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-8 col-md-8">
            <section class="dash-section">
                <h1 class="dash-sec-title">Current Tasks</h1>
                <div class="dash-sec-content">
                    <div class="dash-info-list">
                        <a href="#" class="dash-card">
                            <div class="dash-card-container">
                                <div class="dash-card-icon">
                                    <i class="fa-regular"></i>
                                </div>
                                <div class="dash-card-content">
                                    <p>Inventory Create Read Update Delete</p>
                                </div>
                                <div class="dash-card-avatars">
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="dash-info-list">
                        <a href="#" class="dash-card">
                            <div class="dash-card-container">
                                <div class="dash-card-icon">
                                    <i class="fa-solid "></i>
                                </div>
                                <div class="dash-card-content">
                                    <p>Reports on All Modules</p>
                                </div>
                                <div class="dash-card-avatars">
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="dash-info-list">
                        <a href="#" class="dash-card">
                            <div class="dash-card-container">
                                <div class="dash-card-icon">
                                    <i class="fa-regular"></i>
                                </div>
                                <div class="dash-card-content">
                                    <p>Projects Timesheet</p>
                                </div>
                                <div class="dash-card-avatars">
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </section>
            <section class="dash-section">
                <h1 class="dash-sec-title">Upcoming Tasks</h1>
                <div class="dash-sec-content">
                    <div class="dash-info-list">
                        <div class="dash-card">
                            <div class="dash-card-container">
                                <div class="dash-card-icon">
                                    <i class="fa-solid "></i>
                                </div>
                                <div class="dash-card-content">
                                    <p>Accounting Module</p>
                                </div>
                                <div class="dash-card-avatars">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="dash-section">
                <h1 class="dash-sec-title">Finished Tasks</h1>
                <div class="dash-sec-content">
                    <div class="dash-info-list">
                        <div class="dash-card">
                            <div class="dash-card-container">
                                <div class="dash-card-icon">
                                    <i class="fa-solid"></i>
                                </div>
                                <div class="dash-card-content">
                                    <p>Donors and Partners Create Read Update and Delete done</p>
                                </div>
                                <div class="dash-card-avatars">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dash-info-list">
                        <div class="dash-card">
                            <div class="dash-card-container">
                                <div class="dash-card-icon">
                                    <i class="fa-solid"></i>
                                </div>
                                <div class="dash-card-content">
                                    <p>Proposals Create Read Update and Delete functionality is done</p>
                                </div>
                                <div class="dash-card-avatars">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dash-info-list">
                        <a href class="dash-card">
                            <div class="dash-card-container">
                                <div class="dash-card-icon">
                                    <i class="fa-regular"></i>
                                </div>
                                <div class="dash-card-content">
                                    <p>Departments Create Read Update and Delete functionality is done</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-lg-4 col-md-4">
            <div class="dash-sidebar">
                <section>
                    <h5 class="dash-title">Projects</h5>
                    <div class="card">
                        <div class="card-body">
                            <div class="time-list">
                                <div class="dash-stats-list">
                                    <h4>71</h4>
                                    <p>Total Tasks</p>
                                </div>
                                <div class="dash-stats-list">
                                    <h4>14</h4>
                                    <p>Pending Tasks</p>
                                </div>
                            </div>
                            <div class="request-btn">
                                <div class="dash-stats-list">
                                    <h4>2</h4>
                                    <p>Total Projects</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <h5 class="dash-title">Your Leave</h5>
                    <div class="card">
                        <div class="card-body">
                            <div class="time-list">
                                <div class="dash-stats-list">
                                    <h4>4.5</h4>
                                    <p>Leave Taken</p>
                                </div>
                                <div class="dash-stats-list">
                                    <h4>12</h4>
                                    <p>Remaining</p>
                                </div>
                            </div>
                            <div class="request-btn">
                                <a class="btn btn-primary" href="#">Apply Leave</a>
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <h5 class="dash-title">Your time off allowance</h5>
                    <div class="card">
                        <div class="card-body">
                            <div class="time-list">
                                <div class="dash-stats-list">
                                    <h4>5.0 Hours</h4>
                                    <p>Approved</p>
                                </div>
                                <div class="dash-stats-list">
                                    <h4>15 Hours</h4>
                                    <p>Remaining</p>
                                </div>
                            </div>
                            <div hidden class="request-btn">
                                <a class="btn btn-primary" href="#">Apply Time Off</a>
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <h5 class="dash-title">Upcoming Holiday</h5>
                    <div class="card">
                        <div class="card-body text-center">
                            <h4 class="holiday-title mb-0">Mon 20 May 2019 - Ramzan</h4>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    </div>

    @section('script')
        <script>
            // Your additional scripts go here
        </script>
    @endsection
</x-layouts.page>
