<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; }
        h2 { margin-top: 25px; border-bottom: 1px solid #000; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid #444; padding: 6px; font-size: 13px; }
    </style>
</head>
<body>

<h1 align="center">📘 Туристік фирманың толық есебі</h1>

<h2>1. Жалпы статистика</h2>
<table>
    <tr><td>Клиенттер саны</td><td>{{ $stats['clients'] }}</td></tr>
    <tr><td>Қызметкерлер саны</td><td>{{ $stats['employees'] }}</td></tr>
    <tr><td>Турлар саны</td><td>{{ $stats['tours'] }}</td></tr>
    <tr><td>Келісімшарттар саны</td><td>{{ $stats['contracts'] }}</td></tr>
    <tr><td>Жалпы табыс</td><td>{{ number_format($stats['income'], 0, '.', ' ') }} ₸</td></tr>
</table>

<h2>2. Ең танымал қызмет түрлері</h2>
<table>
    <tr><th>Қызмет</th><th>Қолдану саны</th></tr>
    @foreach($popularServices as $service)
        <tr>
            <td>{{ $service->name }}</td>
            <td>{{ $service->usage_count }}</td>
        </tr>
    @endforeach
</table>

<h2>3. Елдер бойынша турлар статистикасы</h2>
<table>
    <tr><th>Ел</th><th>Тур саны</th></tr>
    @foreach($toursByCountry as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->total }}</td>
        </tr>
    @endforeach
</table>

<h2>4. Соңғы минуттық турлар</h2>
<table>
    <tr>
        <th>Contract ID</th>
        <th>Тур басталуы</th>
        <th>Құны</th>
    </tr>
    @foreach($lastMinute as $lm)
        <tr>
            <td>{{ $lm->id }}</td>
            <td>{{ $lm->start_date }}</td>
            <td>{{ number_format($lm->total_price, 0, '.', ' ') }} ₸</td>
        </tr>
    @endforeach
</table>

<p style="margin-top: 40px;" align="center">
    © {{ date('Y') }} Туристік фирма — Автоматтандырылған толық есеп
</p>

</body>
</html>
