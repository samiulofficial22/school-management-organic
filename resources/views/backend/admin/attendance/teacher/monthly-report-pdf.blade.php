<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Teacher Monthly Attendance Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .header p { font-size: 12px; color: #555; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }
        .table th { background-color: #f8f8f8; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 11px; }
        .bg-success { background-color: #28a745; color: white; }
        .bg-danger { background-color: #dc3545; color: white; }
        .bg-warning { background-color: #ffc107; color: black; }
        .bg-info { background-color: #17a2b8; color: white; }
        .summary { margin-top: 20px; font-size: 13px; }
        .footer { text-align: center; font-size: 11px; margin-top: 30px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h2>🏫 Teacher Monthly Attendance Report</h2>
        <p>Month: {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Teacher</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Taken By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($a->date)->format('d M Y') }}</td>
                <td>{{ $a->user->name }}</td>
                <td>
                    @if($a->status == 'present')
                        <span class="badge bg-success">Present</span>
                    @elseif($a->status == 'absent')
                        <span class="badge bg-danger">Absent</span>
                    @elseif($a->status == 'late')
                        <span class="badge bg-warning">Late</span>
                    @else
                        <span class="badge bg-info">Leave</span>
                    @endif
                </td>
                <td>{{ $a->remarks ?? '-' }}</td>
                <td>{{ $a->takenBy?->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Total Records:</strong> {{ count($attendances) }}<br>
        <strong>Generated on:</strong> {{ now()->format('d M, Y h:i A') }}
    </div>

    <div class="footer">
        © {{ date('Y') }} Your School Management System — Generated automatically.
    </div>
</body>
</html>
