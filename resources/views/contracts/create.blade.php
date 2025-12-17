@extends('layouts.app')

@section('content')
    <h2>Жаңа келісімшарт</h2>
    <form method="POST" action="{{ route('contracts.store') }}">
        @csrf

        <div class="row mb-3">
            <div class="col">
                <label>Клиент</label>
                <select name="client_id" class="form-select" required>
                    <option value="">-- Таңдаңыз --</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->full_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col">
                <label>Қызметкер</label>
                <select name="employee_id" class="form-select" required>
                    <option value="">-- Таңдаңыз --</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Тур</label>
            <select name="tour_id" class="form-select" required>
                <option value="">-- Таңдаңыз --</option>
                @foreach($tours as $tour)
                    <option value="{{ $tour->id }}">{{ $tour->name }} — {{ $tour->price }} ₸</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Қосымша қызметтер</label><br>
            @foreach($services as $service)
                <label>
                    <input type="checkbox" name="services[]" value="{{ $service->id }}">
                    {{ $service->name }} ({{ $service->price }} ₸)
                </label><br>
            @endforeach
        </div>

        <button class="btn btn-success">Сақтау</button>
    </form>
@endsection
