<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $data['title'] }}</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; font-size: 12px; }
        th { background-color: #f5f5f5; font-weight: bold; }
    </style>
</head>
<body>
    <h2>{{ $data['title'] }}</h2>
    <p>Generated: {{ now()->format('Y-m-d H:i:s') }}</p>
    <table>
        <thead><tr>@foreach ($data['headings'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
        <tbody>
            @foreach ($data['rows'] as $row)
                <tr>@foreach ($row as $cell)<td>{{ $cell ?? '-' }}</td>@endforeach</tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
