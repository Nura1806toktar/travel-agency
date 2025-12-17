@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Қызметкерлер</h2>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Аты-жөні</th>
            <th>Лауазымы</th>
            <th>Жалақы (₸)</th>
        </tr>
        </thead>
        <tbody>
        @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->full_name }}</td>
                <td>{{ $employee->position }}</td>
                <td>{{ number_format($employee->salary, 0, ',', ' ') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
