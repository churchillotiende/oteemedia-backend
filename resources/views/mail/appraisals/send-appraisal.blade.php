@component('mail::message')
    # Appraisal Creation

    Hello,

    A new appraisal has been created with the following details:

    @component('mail::panel', ['style' => 'background-color: #f8f9fa; padding: 20px; border: 1px solid #dee2e6;'])
        <div style="color: #343a40; font-family: Arial, sans-serif;">
            <strong>Subject:</strong> {{ $appraisal->subject }}<br>
            <strong>Desired Deadline:</strong> {{ $appraisal->desired_deadline }}<br>
            <strong>Description:</strong> {!! $appraisal->description !!}
        </div>
    @endcomponent

    We hope this appraisal meets your needs.

    Thanks and regards,
    {{ config('app.name') }}
@endcomponent
