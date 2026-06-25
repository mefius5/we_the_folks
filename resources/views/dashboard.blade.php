<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Advertisement Dashboard</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #111827;
            background: #f9fafb;
        }
        .wrap { max-width: 1000px; margin: 0 auto; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        .sub { margin: 0 0 24px; color: #6b7280; font-size: 14px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #f0f1f3;
            font-size: 14px;
            vertical-align: middle;
        }
        th {
            background: #f3f4f6;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #6b7280;
        }
        tr:last-child td { border-bottom: none; }
        .thumb {
            width: 64px; height: 48px; object-fit: cover;
            border-radius: 6px; border: 1px solid #e5e7eb; display: block;
        }
        .num { font-variant-numeric: tabular-nums; }
        .muted { color: #9ca3af; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .empty {
            padding: 40px; text-align: center; color: #6b7280;
            background: #fff; border: 1px dashed #d1d5db; border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Advertisement Dashboard</h1>
        <p class="sub">Impressions and clicks tracked from the embedded advertisement code.</p>

        @if ($advertisements->isEmpty())
            <div class="empty">No advertisements yet. Create one in the builder.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Preview</th>
                        <th>Text</th>
                        <th class="num">Impressions</th>
                        <th class="num">Clicks</th>
                        <th class="num">CTR</th>
                        <th>Code</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($advertisements as $ad)
                        @php
                            $impressions = (int) $ad->impressions_count;
                            $clicks = (int) $ad->clicks_count;
                            $ctr = $impressions > 0 ? round($clicks / $impressions * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td class="num">{{ $ad->id }}</td>
                            <td>
                                <img class="thumb" src="{{ $ad->imageUrl() }}" alt="{{ $ad->text }}">
                            </td>
                            <td>{{ $ad->text }}</td>
                            <td class="num">{{ number_format($impressions) }}</td>
                            <td class="num">{{ number_format($clicks) }}</td>
                            <td class="num">{{ $ctr }}%</td>
                            <td>
                                <a href="{{ url("/ads/{$ad->id}/index.html") }}" target="_blank" rel="noopener">view ad</a>
                            </td>
                            <td class="muted">{{ $ad->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>
