<x-mail::message>
    Hello,
    <br>
    Attached is a copy of the profit and loss report between {{ $dates[0] }} and {{ $dates[1] }}

    Sincerly,
    {{ config('app.name') }}
</x-mail::message>
