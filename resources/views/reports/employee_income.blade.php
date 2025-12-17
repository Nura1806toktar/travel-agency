@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>💼 Қызметкерлердің кірісі</h2>

        {{-- Ай таңдау формасы --}}
        <form method="GET" class="row mt-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Айды таңдаңыз:</label>
                <input type="month"
                       name="month"
                       class="form-control"
                       value="{{ $selectedMonth }}">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Көрсету</button>
            </div>
        </form>

        {{-- Нәтиже --}}
        @if($incomes->count() > 0)
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>Қызметкер</th>
                    <th>Кіріс сомасы (₸)</th>
                </tr>
                </thead>
                <tbody>
                @foreach($incomes as $row)
                    <tr>
                        <td>{{ $row->full_name }}</td>
                        <td>{{ number_format($row->total_income ?? 0, 0, '.', ' ') }} ₸</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">
                Бұл айда келісімдер тіркелмеген.
            </div>
        @endif

    </div>
@endsection
