@if (session()->has('message.info'))
    <x-alerts.info title="Info:" text="{{ session('message.info') }}" />
@endif

@if (session()->has('message.success'))
    <x-alerts.success title="Success:" text="{{ session('message.success') }}" />
@endif

@if (session()->has('message.secondary'))
    <x-alerts.secondary title="Secondary:" text="{{ session('message.secondary') }}" />
@endif

@if (session()->has('message.warning'))
    <x-alerts.warning title="Warning:" text="{{ session('message.warning') }}" />
@endif

@if (session()->has('message.danger'))
    <x-alerts.danger title="Error:" text="{{ session('message.danger') }}" />
@endif
