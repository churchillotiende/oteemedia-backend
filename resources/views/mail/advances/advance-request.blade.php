@component('mail::message')
    # Advance Request

    Hello {{ $new_request->name }},

    You have made an advance request with the following details:

    @component('mail::panel')
        **Employee Name:** {{ $new_request->name }}
        **Status:** {{ $new_request->status }}
        **Amount:** {{ $new_request->amount }}
        **Date:** {{ $new_request->date }}
    @endcomponent

    We hope this request meets your needs.

    Thanks and Regards,<br>
    {{ config('app.name') }}
@endcomponent
