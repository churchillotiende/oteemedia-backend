<!DOCTYPE html>
<html>

<head>
    <style>
        .company-details {
            margin-top: -230px;
            margin-left: 70%;
        }

        #headerContainer {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>

<body>
    <div id="headerContainer">
        <div>
            <img src="{{ public_path($saved_print_logo) }}" alt="Logo" class="logo">
        </div>
        <div class="company-details">
            <h4 class="title">{{ $company_setup?->address ?? '-' }}</h4>
            <h4 class="title">{{ $company_setup?->phone ?? '-' }}</h4>
            <h4 class="title">{{ $company_setup?->email ?? '-' }}</h4>
            <h4 class="title">{{ $company_setup?->kra_pin ?? '-' }}</h4>
        </div>
    </div>
</body>

</html>
