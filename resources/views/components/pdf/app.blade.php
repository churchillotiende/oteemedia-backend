@props(['title' => '', 'class' => 'px-20 py-16 text-xs'])
<html lang="en">

<head>
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="{{ $class }}">
    {{ $slot }}
</body>

</html>
