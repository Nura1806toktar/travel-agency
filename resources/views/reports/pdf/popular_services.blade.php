<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Қызмет түрлерінің танымалдығы</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        h2 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:8px; }
    </style>
</head>
<body>

<h2>Қызмет түрлерінің танымалдығы</h2>

<table>
    <thead>
    <tr>
        <th>Қызмет атауы</th>
        <th>Қолдану саны</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $row)
        <tr>
            <td>{{ $row->name }}</td>
            <td>{{ $row->total }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
