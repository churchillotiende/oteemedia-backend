@component('mail::message')
    # Schedule Creation

    Hello,

    A new schedule has been created with the following details:

    @component('mail::panel')
        **Title:** {{ $schedule->title }}

        **Location:** {{ $schedule->location }}

        **Start Time:** {{ $schedule->start_time }}

        **End Time:** {{ $schedule->end_time }}
    @endcomponent

    We hope this schedule meets your needs.

    Thanks and regards,<br>
    {{ config('app.name') }}
@endcomponent
