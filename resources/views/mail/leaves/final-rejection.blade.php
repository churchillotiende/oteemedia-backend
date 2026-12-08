@component('mail::message')
    # Leave Request Rejection

    Hello,

    Your leave request with the following details has been rejected:

    @component('mail::panel')
        **Employee Name:** {{ $final_rejection->employee }}
        **Leave Type:** {{ $final_rejection->leave_type }}
        **Start Date:** {{ $final_rejection->start_date }}
        **End Date:** {{ $final_rejection->end_date }}
        **Status:** {{ $final_rejection->status }}
        **Comment:** {{ $final_rejection->approver_comment }}
    @endcomponent

    Thanks and regards,<br>
    {{ config('app.name') }}
@endcomponent
