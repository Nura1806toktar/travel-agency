@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">➕ Қала қосу</h2>

        <form action="{{ route('cities.store') }}" method="POST" class="card p-4 shadow-sm">
            @csrf
            <div class="mb-3">
                <label class="form-label">Қаланың атауы</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Елі</label>
                <select name="country_id" class="form-select" required>
                    <option value="">-- Елді таңдаңыз --</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-success">Сақтау</button>
            <a href="{{ route('cities.index') }}" class="btn btn-secondary">Артқа</a>
        </form>
    </div>
@endsection
