@component('mail::message')
    # Leave Request First Level Approval
    Hello,

    Please find below the leave request details for your first level approval.

    @component('mail::panel')
        **Employee Name:** {{ $first_approval->employee }}
        **Leave Type:** {{ $first_approval->leave_type }}
        **Start Date:** {{ $first_approval->start_date }}
        **End Date:** {{ $first_approval->end_date }}
        **Status:** {{ $first_approval->status }}
        **Comment:** {{ $first_approval->approver_comment }}
    @endcomponent

    Sincerely,<br>
    {{ config('app.name') }}
@endcomponent
