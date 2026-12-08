@component('mail::message')
    # Leave Request

    Hello,

    You have made a new leave request with the following details

    @component('mail::panel')
        **Employee Name:** {{ $final_approval->employee }}
        **Leave Type:** {{ $final_approval->leave_type }}
        **Start Date** {{ $final_approval->start_date }}
        **End Date** {{ $final_approval->end_date }}
        **Status** {{ $final_approval->status }}
        **Comment** {{ $final_approval->approver_comment }}
    @endcomponent

    We hope this schedule meets your needs

    Thanks and regards,<br>
    {{ config('app.name') }}
@endcomponent
