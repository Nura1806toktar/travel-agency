@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-warning">✏️ Қонақ үйді өңдеу</h2>

    <form action="{{ route('hotels.update', $hotel) }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Атауы</label>
            <input type="text" name="name" class="form-control" value="{{ $hotel->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Қала</label>
            <select name="city_id" class="form-select" required>
                @foreach($cities as $city)
                <option value="{{ $city->id }}" @if($city->id == $hotel->city_id) selected @endif>
                    {{ $city->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Жұлдыз саны</label>
            <input type="number" name="stars" min="1" max="5" class="form-control" value="{{ $hotel->stars }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Түнгі баға (₸)</label>
            <input type="number" name="price_per_night" class="form-control" value="{{ $hotel->price_per_night }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Фото</label>
            <input type="file" name="image" class="form-control">
            @if($hotel->image)
            <img src="{{ asset('storage/'.$hotel->image) }}" class="img-thumbnail mt-2" width="150">
            @endif
        </div>

        <button class="btn btn-warning w-100">🔄 Жаңарту</button>
    </form>
</div>
@endsection
