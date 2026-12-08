@props(['title', 'subtitle'])

<main class="account-page">
    <div class="main-wrapper">
        <div class="account-content">
            <div class="container">
                <div class="account-logo">
                    <a href="#" aria-label="OteeLabs" style="display: inline-block; color: #1d2630; text-decoration: none;">
                        <span style="font-size: 2.25rem; font-weight: 700; letter-spacing: 0.5px;">OteeLabs</span>
                    </a>
                </div>

                <div class="account-box">
                    <div class="account-wrapper">
                        <h3 class="account-title">{{ $title }}</h3>
                        <p class="account-subtitle">{{ $subtitle }}</p>

                        <x-alerts.from-session />

                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script defer src="{{ url('assets/js/jquery-3.7.0.min.js') }}"></script>

    <script defer src="{{ url('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script defer src="{{ url('assets/js/app.js') }}"></script>
</main>
