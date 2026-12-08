<!DOCTYPE html>
<html>

<head>
    <style>
        #projects {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #projects td,
        #projects th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #projects tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #projects tr:hover {
            background-color: #ddd;
        }

        #projects th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #55ce63;
            color: white;
        }

        @page {
            size: landscape;
        }

        .logo {
            width: 150px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="container">

        <livewire:reports.shared.print-header />

        <div>
            <h4>PROJECTS REPORT</h4>
        </div>

        <table id="projects">
            <tr>
                <th>Name</th>
                <th>Donor</th>
                <th>Partner</th>
                <th>Thematic Area</th>
                <th>Status</th>
            </tr>

            @foreach ($projects as $item)
                <tr>
                    <td>{{ $item->name ? $item->name : 'Null' }}</td>
                    <td>
                        <ul>
                            @foreach ($item->donors as $donor)
                                <li>{{ $donor->name ? $donor->name : 'null' }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <ul>
                            @foreach ($item->partners as $partner)
                                <li>{{ $partner->name ? $partner->name : 'null' }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <ul>
                            @foreach ($item->thematicAreas as $thematicArea)
                                <li>{{ $thematicArea->title ? $thematicArea->title : 'null' }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>{{ $item->status ? $item->status : 'null' }}</td>
                </tr>
            @endforeach

        </table>
    </div>
</body>

</html>
