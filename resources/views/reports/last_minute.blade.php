@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>⏳ Соңғы минуттық турлар</h2>

        {{-- 🔵 ІЗДЕУ ФОРМАСЫ  --}}
        <form method="GET" class="row mt-4">

            <div class="col-md-4">
                <label>Кезең:</label>
                <select name="period" class="form-control">
                    <option value="day" {{ request('period')=='day' ? 'selected' : '' }}>Күн</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Күн:</label>
                <input type="date" name="date" class="form-control"
                       value="{{ request('date') }}">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100">Көрсету</button>
            </div>

        </form>

        <hr class="my-4">

        {{-- 🔵 НӘТИЖЕ --}}
        @if(isset($result) && $result->count() > 0)

            <table class="table table-bordered table-striped mt-4">
                <thead class="table-dark">
                <tr>
                    <th>Клиент</th>
                    <th>Ел</th>
                    <th>Қала</th>
                    <th>Жалпы баға (₸)</th>
                    <th>Сатып алу уақыты</th>
                    <th>Тур басталуы</th>
                </tr>
                </thead>
                <tbody>
                @foreach($result as $item)
                    <tr>
                        <td>{{ $item->client }}</td>
                        <td>{{ $item->country }}</td>
                        <td>{{ $item->city }}</td>
                        <td>{{ number_format($item->total_price, 0, '.', ' ') }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>{{ $item->start_date }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

        @else
            <div class="alert alert-warning">
                Соңғы минуттық турлар табылмады.
            </div>
        @endif

    </div>
@endsection
