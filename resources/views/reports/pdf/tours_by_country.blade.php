<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Елдер бойынша турлар</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        h2 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:8px; }
    </style>
</head>
<body>

<h2>Елдер бойынша турлар саны</h2>

<table>
    <thead>
    <tr>
        <th>Ел</th>
        <th>Тур саны</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $row)
        <tr>
            <td>{{ $row->country }}</td>
            <td>{{ $row->total }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
