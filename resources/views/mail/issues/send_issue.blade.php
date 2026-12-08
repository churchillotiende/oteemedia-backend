@component('mail::message')
    # Issue

    Hello,

    A new issue has been emailed to you:

    @component('mail::panel')
        <div style="background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 5px; font-family: Arial, sans-serif; color: #343a40;">
            <p style="margin: 0; line-height: 1.6;">
                <strong>Name:</strong> {{ $issue->name }}
            </p>
            <p style="margin: 0; line-height: 1.6;">
                <strong>Project:</strong> {{ $issue->project?->name }}
            </p>
            <p style="margin: 0; line-height: 1.6;">
                <strong>Description:</strong> {!! $issue->description !!}
            </p>
            <p style="margin: 0; line-height: 1.6;">
                <strong>Status:</strong> {!! $issue->status !!}
            </p>
        </div>
    @endcomponent

    We hope this mail meets your needs.

    Thanks and regards,
    {{ config('app.name') }}
@endcomponent
