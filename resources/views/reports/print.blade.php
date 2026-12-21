<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $documentTitle ?? 'Report' }} — SDU-STMS</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 28px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #9CA3AF; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #F4F7FE; color: #1B2559; text-transform: uppercase; font-size: 10px; letter-spacing: 0.04em; }
        tr { page-break-inside: avoid; }
        .footer { margin-top: 20px; font-size: 10px; color: #64748B; text-align: right; }
        .no-print { text-align: right; margin-bottom: 12px; }
        .no-print button { background: #1A237E; color: #fff; border: 0; border-radius: 6px; padding: 8px 14px; font-weight: 700; cursor: pointer; }
        @media print {
            body { margin: 10mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print()">Print / Save as PDF</button>
    </div>

    @include('partials.letterhead', [
        'documentTitle' => $documentTitle ?? 'Report Action History',
        'meta' => $meta ?? null,
    ])

    <table>
        <thead>
            <tr>
                <th style="width: 12%">Date</th>
                <th style="width: 9%">Time</th>
                <th style="width: 18%">Action</th>
                <th style="width: 34%">Details</th>
                <th style="width: 27%">Performed By</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['time'] }}</td>
                    <td>{{ $row['action'] }}</td>
                    <td>{{ $row['details'] }}</td>
                    <td>{{ $row['performed_by'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 18px; color: #64748B;">No report actions recorded.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        SDU-STMS · {{ $generatedAt }}
    </div>
</body>
</html>
