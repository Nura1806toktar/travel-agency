<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Келісімшарт №{{ $contract->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td, th { border: 1px solid #000; padding: 6px; }
    </style>
</head>
<body>
<h2>Туристік келісімшарт №{{ $contract->id }}</h2>
<p><strong>Клиент:</strong> {{ $contract->client->full_name }}</p>
<p><strong>Қызметкер:</strong> {{ $contract->employee->full_name }}</p>
<p><strong>Тур:</strong> {{ $contract->tour->name }}</p>
<p><strong>Күні:</strong> {{ $contract->created_at->format('d.m.Y') }}</p>

<h4>Қызметтер:</h4>
<table>
    <thead>
    <tr>
        <th>Атауы</th>
        <th>Бағасы</th>
    </tr>
    </thead>
    <tbody>
    @foreach($contract->services as $service)
        <tr>
            <td>{{ $service->name }}</td>
            <td>{{ number_format($service->pivot->price, 0, ',', ' ') }} ₸</td>
        </tr>
    @endforeach
    <tr>
        <th>Барлығы:</th>
        <th>{{ number_format($contract->total_price, 0, ',', ' ') }} ₸</th>
    </tr>
    </tbody>
</table>
</body>
</html>
