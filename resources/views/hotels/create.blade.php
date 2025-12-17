@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4 text-primary">🏨 Жаңа қонақ үй қосу</h2>

        <form action="{{ route('hotels.store') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
            @csrf
            <div class="mb-3">
                <label class="form-label">Атауы</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Қала</label>
                <select name="city_id" class="form-select" required>
                    <option value="">-- Таңдаңыз --</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Жұлдыз саны</label>
                <input type="number" name="stars" min="1" max="5" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Түнгі баға (₸)</label>
                <input type="number" name="price_per_night" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Фото</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button class="btn btn-success w-100">💾 Сақтау</button>
        </form>
    </div>
@endsection
