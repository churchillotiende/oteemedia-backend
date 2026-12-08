<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 150px;
            height: auto;
        }

        .title {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .minute-details {
            margin-bottom: 20px;
        }

        .minute-details table {
            width: 100%;
            border-collapse: collapse;
        }

        .minute-details th,
        .minute-details td {
            padding: 8px;
            border: 1px solid #ccc;
        }

        .minute-details th {
            background-color: #f2f2f2;
            text-align: left;
        }

        .actions {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="minute-details">
        <h5 style="justify-content: center;">{{ $minute->title }}</h5>
        @if ($minute->currentMedia)
            <div class="row g-2">
                <object style="width: 100%; height: 90vh" type="application/pdf" data="{{ \Storage::url($minute->currentMedia?->path) }}"></object>
                <iframe src="{{ \Storage::url($minute->currentMedia?->path) }}" frameBorder="0" scrolling="auto" height="100%" width="100%"></iframe>

            </div>
        @endif

    </div>
</body>

</html>
