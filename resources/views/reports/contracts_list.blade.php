@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>📑 Келісімшарттар тізімі</h2>

        @if($contracts->count())
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Қызметкер</th>
                    <th>Бағасы</th>
                    <th>Күні</th>
                    <th>Көру</th>
                </tr>
                </thead>
                <tbody>
                @foreach($contracts as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->client }}</td>
                        <td>{{ $c->employee }}</td>
                        <td>{{ number_format($c->total_price, 0, '.', ' ') }} ₸</td>
                        <td>{{ $c->created_at }}</td>
                        <td>
                            <a href="{{ route('reports.contractReport', $c->id) }}"
                               class="btn btn-primary btn-sm">
                                Ашу
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-warning mt-3">Келісімшарттар жоқ.</div>
        @endif

    </div>
@endsection
