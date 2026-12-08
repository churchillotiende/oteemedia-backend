@component('mail::message')
    # Minute

    Hello,

    A new minute has been emailed to you:

    @component('mail::panel')
        <div style="background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 5px; font-family: Arial, sans-serif; color: #343a40;">
            <p style="margin: 0; line-height: 1.6;">
                <strong>Member Name:</strong> {{ $member->name }}
            </p>
            <p style="margin: 0; line-height: 1.6;">
                <strong>Phone Number:</strong> {{ $member->phone_number }}
            </p>
            <p style="margin: 0; line-height: 1.6;">
                <strong>Organization:</strong> {!! $member->organization !!}
            </p>
        </div>
    @endcomponent

    We hope this minute meets your needs.

    Thanks and regards,
    {{ config('app.name') }}
@endcomponent
