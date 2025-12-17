@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">✏️ Қаланы өңдеу</h2>

        <form action="{{ route('cities.update', $city) }}" method="POST" class="card p-4 shadow-sm">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Қаланың атауы</label>
                <input type="text" name="name" class="form-control" value="{{ $city->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Елі</label>
                <select name="country_id" class="form-select" required>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}" @selected($city->country_id == $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary">Жаңарту</button>
            <a href="{{ route('cities.index') }}" class="btn btn-secondary">Болдырмау</a>
        </form>
    </div>
@endsection
