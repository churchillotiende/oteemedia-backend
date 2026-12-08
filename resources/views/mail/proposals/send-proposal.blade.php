{{-- prettier-ignore --}}
<x-mail::message>
# {{ $proposal->title }}

## Base Data

<x-mail::table>
    | Field | Value|
    | :--- | :--- |
    | Budget | {{ $proposal->budget }} |
    | Thematic Area | {{ $proposal->thematic_area }} |
    | Call for Proposals | {{ $proposal->template_name }} |
</x-mail::table>

{{-- prettier-ignore --}}
@foreach ($proposal->template_sections as $section)
## {{ $section->title }}
{{ $section->description }}

{{-- prettier-ignore --}}
@foreach ($section->sub_sections as $sub_section)
### {{ $sub_section->title }}
{{ $sub_section->description }}
@endforeach
@endforeach

<br />
Sincerely,<br>
{{ config('app.name') }}
</x-mail::message>
