<!DOCTYPE html>
<html>
<head>
    <title>Purchase Requisitions</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Purchase Requisition List</h2>
    <table>
        <thead>
            <tr>
                <th>PR No</th>
                <th>Requested By</th>
                <th>Department</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($prs as $pr)
                <tr>
                    <td>{{ $pr->pr_no }}</td>
                    <td>{{ $pr->requested_by }}</td>
                    <td>{{ $pr->department }}</td>
                    <td>{{ $pr->pr_date }}</td>
                    <td>{{ ucfirst($pr->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
