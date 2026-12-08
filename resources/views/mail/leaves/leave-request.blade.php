@component('mail::message')
    # New Leave Request

    Hello,

    You have made a new leave request:

    @component('mail::panel')
        **Employee Name:** {{ $new_request->employee }}
        **Leave Type:** {{ $new_request->leave_type }}
        **Start Date:** {{ $new_request->start_date }}
        **End Date:** {{ $new_request->end_date }}
        **Number of Days:** {{ $new_request->no_of_days }}
        **Delegated to:** {{ $new_request->delegated_to }}
    @endcomponent

    Thanks and regards,<br>
    {{ config('app.name') }}
@endcomponent
