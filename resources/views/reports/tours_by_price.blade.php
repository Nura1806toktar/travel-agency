@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>💰 Баға диапазоны бойынша турлар</h2>

        {{-- Баға іздеу формасы --}}
        <form class="row mt-4 mb-4" method="GET">
            <div class="col-md-3">
                <label class="form-label">Мин. баға (₸):</label>
                <input type="number" class="form-control" name="min_price" value="{{ $min }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Макс. баға (₸):</label>
                <input type="number" class="form-control" name="max_price" value="{{ $max }}">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Іздеу</button>
            </div>
        </form>

        {{-- Нәтижелер таблицасы --}}
        @if($min !== null && $max !== null)
            @if($tours->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                    <tr>
                        <th>Ел</th>
                        <th>Қала</th>
                        <th>Қонақ үй</th>
                        <th>Бағасы</th>
                        <th>Басталу</th>
                        <th>Аяқталу</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($tours as $tour)
                        <tr>
                            <td>{{ $tour->country }}</td>
                            <td>{{ $tour->city }}</td>
                            <td>{{ $tour->hotel }}</td>
                            <td>{{ number_format($tour->price, 0, '.', ' ') }} ₸</td>
                            <td>{{ $tour->start_date }}</td>
                            <td>{{ $tour->end_date }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning">Бұл баға диапазонында турлар табылмады.</div>
            @endif
        @else
            <div class="alert alert-info">Тізімді көру үшін баға енгізіңіз.</div>
        @endif

    </div>
@endsection
