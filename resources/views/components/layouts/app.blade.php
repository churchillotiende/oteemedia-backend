<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="African Biodiversity Network (OteeLabs)">
    <meta name="keywords" content="oteelabs,africa">
    <title>{{ config('app.name') }}</title>

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">

    <link rel="stylesheet" href="{{ url('assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ url('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/plugins/fontawesome/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ url('assets/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/material.css') }}">

    <link rel="stylesheet" href="{{ url('assets/css/bootstrap-datetimepicker.min.css') }}">

    <link rel="stylesheet" href="{{ url('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    {{-- <script src="{{ asset('js/chart.js') }}"></script> --}}
    <link rel="stylesheet" href="{{ url('assets/css/select2.min.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div>
        {{ $slot }}
    </div>

</body>

</html>
