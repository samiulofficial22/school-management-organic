<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Attendance Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #2c3e50; }
        .info { margin-bottom: 10px; }
        .info strong { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #f8f9fa; }
        .summary { margin-top: 20px; font-weight: bold; background: #eef; padding: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>🎓 Student Attendance Report</h2>
        <p><small>Generated on {{ now()->format('d M Y, h:i A') }}</small></p>
    </div>

    <div class="info">
        <p><strong>Name:</strong> {{ $student->user->name }}</p>
        <p><strong>Roll:</strong> {{ $student->roll }}</p>
        <p><strong>Class:</strong> {{ $student->schoolClass->name ?? '-' }}</p>
        <p><strong>Date Range:</strong> {{ \Carbon\Carbon::parse($from)->format('d M Y') }} to {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $rec)
            <tr>
                <td>{{ \Carbon\Carbon::parse($rec->date)->format('d M Y') }}</td>
                <td>
                    @switch($rec->status)
                        @case('present') ✅ Present @break
                        @case('absent') ❌ Absent @break
                        @case('late') ⏰ Late @break
                        @case('leave') 📝 Leave @break
                    @endswitch
                </td>
                <td>{{ $rec->remarks ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        Total Days: {{ $totalDays }} |
        Present: {{ $presentCount }} |
        Absent: {{ $absentCount }} |
        Late: {{ $lateCount }} |
        Leave: {{ $leaveCount }} |
        Attendance %: {{ $attendancePercent }}%
    </div>
</body>
</html>
