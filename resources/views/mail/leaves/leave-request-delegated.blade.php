@component('mail::message')
    # Leave Request Delegation

    Hello,
    {{ $new_request->employee }} has delegated their duties to you as they are on leave

    @component('mail::panel')
        **Employee Name ** {{ $new_request->delegated_to }}

        **Leave Requeste:** {{ $new_request->employee }}

        **Leave Type:** {{ $new_request->leave_type }}
        **Start Date:** {{ $new_request->start_date }}
        **End Date:** {{ $new_request->end_date }}
        **Number of Days:** {{ $new_request->no_of_days }}
    @endcomponent

    Sincerely,<br>
    {{ config('app.name') }}
@endcomponent
