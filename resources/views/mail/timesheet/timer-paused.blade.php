@component('mail::message')
    # Time has been paused

    Hello,

    Your Timer has been paused after the 3 hour cap

    We hope this request meets your needs.

    Thanks and Regards,<br>
    {{ config('app.name') }}
@endcomponent
