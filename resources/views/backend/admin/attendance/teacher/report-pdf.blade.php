<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Teacher Attendance Report - {{ \Carbon\Carbon::parse($date)->format('d M, Y') }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .summary {
            text-align: center;
            margin-bottom: 15px;
        }
        .summary span {
            display: inline-block;
            background: #f0f0f0;
            padding: 6px 12px;
            margin: 3px;
            border-radius: 4px;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }
        th {
            background: #eaeaea;
        }
        .status {
            text-transform: capitalize;
            font-weight: bold;
        }
        .present { color: green; }
        .absent { color: red; }
        .late { color: orange; }
        .leave { color: blue; }
        footer {
            position: fixed;
            bottom: 10px;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

    <h2>📊 Teacher Attendance Report</h2>
    <p style="text-align:center;">
        Date: <strong>{{ \Carbon\Carbon::parse($date)->format('d M, Y') }}</strong>
    </p>

    <div class="summary">
        <span>✅ Present: {{ $summary['present'] }}</span>
        <span>❌ Absent: {{ $summary['absent'] }}</span>
        <span>⏰ Late: {{ $summary['late'] }}</span>
        <span>📝 Leave: {{ $summary['leave'] }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Teacher Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Taken By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $attendance)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $attendance->user->name }}</td>
                <td>{{ $attendance->user->email }}</td>
                <td class="status {{ $attendance->status }}">
                    {{ ucfirst($attendance->status) }}
                </td>
                <td>{{ $attendance->remarks ?? '-' }}</td>
                <td>{{ $attendance->takenBy?->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        Generated on {{ now()->format('d M, Y H:i A') }} | School Management System
    </footer>

</body>
</html>
