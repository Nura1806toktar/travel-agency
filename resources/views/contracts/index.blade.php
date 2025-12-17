@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Келісімшарттар</h2>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Қызметкер</th>
            <th>Тур</th>
            <th>Сома (₸)</th>
            <th>PDF</th>
        </tr>
        </thead>
        <tbody>
        @foreach($contracts as $contract)
            <tr>
                <td>{{ $contract->id }}</td>
                <td>{{ $contract->client->full_name ?? '-' }}</td>
                <td>{{ $contract->employee->full_name ?? '-' }}</td>
                <td>{{ $contract->tour->name ?? '-' }}</td>
                <td>{{ number_format($contract->total_price, 0, ',', ' ') }}</td>
                <td>
                    <a href="{{ route('contracts.pdf', $contract) }}" class="btn btn-sm btn-outline-danger">PDF жүктеу</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
