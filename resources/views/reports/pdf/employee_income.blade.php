<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Қызметкерлердің айлық табысы</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        h2 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:8px; }
    </style>
</head>
<body>

<h2>Ағымдағы айдағы қызметкерлердің табысы</h2>

<table>
    <thead>
    <tr>
        <th>Қызметкер</th>
        <th>Жалпы табыс (₸)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $row)
        <tr>
            <td>{{ $row->full_name }}</td>
            <td>{{ number_format($row->total, 0, ',', ' ') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
