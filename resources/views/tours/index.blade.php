@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Турлар тізімі</h2>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Атауы</th>
            <th>Ел</th>
            <th>Қала</th>
            <th>Ұзақтығы (күн)</th>
            <th>Бағасы (₸)</th>
            <th>Басталу</th>
            <th>Аяқталу</th>
        </tr>
        </thead>
        <tbody>
        @foreach($tours as $tour)
            <tr>
                <td>{{ $tour->id }}</td>
                <td>{{ $tour->name }}</td>
                <td>{{ $tour->country->name ?? '-' }}</td>
                <td>{{ $tour->city->name ?? '-' }}</td>
                <td>{{ $tour->duration }}</td>
                <td>{{ number_format($tour->price, 0, ',', ' ') }}</td>
                <td>{{ $tour->start_date }}</td>
                <td>{{ $tour->end_date }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
