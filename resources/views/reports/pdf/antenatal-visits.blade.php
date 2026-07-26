<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <h2>Antenatal Visits Report ({{ $from }} to {{ $to }})</h2>
    <table>
        <thead>
            <tr>
                <th>Patient</th>
                <th>Visit Date</th>
                <th>Weight</th>
                <th>BP</th>
                <th>High Risk</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($visits as $visit)
                <tr>
                    <td>{{ $visit->patient->name }}</td>
                    <td>{{ $visit->visit_date }}</td>
                    <td>{{ $visit->weight }}</td>
                    <td>{{ $visit->blood_pressure }}</td>
                    <td>{{ $visit->high_risk_flag ? 'Yes' : 'No' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>