@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>⭐ Ең танымал қызмет түрлері</h2>
        <p class="text-muted">Қызметтердің қолданылу статистикасы</p>

        @if($services->count() > 0)
            <table class="table table-bordered table-striped mt-4">
                <thead class="table-dark">
                <tr>
                    <th>Қызмет атауы</th>
                    <th>Қолданылған саны</th>
                    <th>Жалпы табыс (₸)</th>
                </tr>
                </thead>
                <tbody>
                @foreach($services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>{{ $service->usage_count }}</td>
                        <td>{{ number_format($service->total_income, 0, '.', ' ') }} ₸</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">Қызмет түрлері бойынша есеп табылған жоқ.</div>
        @endif

    </div>
@endsection
