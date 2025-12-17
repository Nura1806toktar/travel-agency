@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>👨‍💼 Қызметкердің қаржылық есебі</h2>

        <form method="GET" class="row mt-4 mb-4">

            <div class="col-md-4">
                <label class="form-label">Қызметкер:</label>
                <select name="employee_id" class="form-control">
                    <option value="">-- Таңдаңыз --</option>
                    @foreach($employees as $e)
                        <option value="{{ $e->id }}" @selected($employeeId == $e->id)>
                            {{ $e->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Кезең түрі:</label>
                <select name="period" class="form-control">
                    <option value="day" @selected($period == 'day')>Күн</option>
                    <option value="week" @selected($period == 'week')>Апта</option>
                    <option value="month" @selected($period == 'month')>Ай</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Күнді таңдау:</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Көрсету</button>
            </div>

        </form>

        @if($employeeId && $date)

            <h4 class="mt-4">Нәтиже</h4>

            <div class="card mt-3">
                <div class="card-body">
                    <p><strong>Келісімшарттар саны:</strong> {{ $contracts->count() }}</p>
                    <p><strong>Жалпы табыс:</strong> {{ number_format($totalIncome, 0, '.', ' ') }} ₸</p>
                </div>
            </div>

            <h5 class="mt-4">Келісімшарттар тізімі:</h5>

            @if($contracts->count() > 0)
                <table class="table table-bordered mt-2">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Сома</th>
                        <th>Күні</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($contracts as $c)
                        <tr>
                            <td>{{ $c->id }}</td>
                            <td>{{ number_format($c->total_price, 0, '.', ' ') }} ₸</td>
                            <td>{{ $c->created_at }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning mt-3">Бұл кезеңде табыс жоқ.</div>
            @endif

        @else
            <div class="alert alert-info">Есепті көру үшін қызметкер мен күнді таңдаңыз.</div>
        @endif

    </div>
@endsection
