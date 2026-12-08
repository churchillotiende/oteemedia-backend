{{-- prettier-ignore --}}
<x-mail::message>
# P9 form for {{ $staff->name }}

<x-mail::table>
    | | |
    |:------------- |:-------------|
    | Employee Name | {{ $staff->name }} |

    <!-- Add more fields as needed -->
</x-mail::table>

{{-- Add more sections or tables as needed --}}
Sincerely,<br>
{{ config('app.name') }}
</x-mail::message>
