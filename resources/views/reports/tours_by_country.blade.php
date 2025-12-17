@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>🌍 Ел бойынша турлардың тізімі</h2>

        {{-- Ел таңдау формасы --}}
        <form method="GET" class="row mt-3 mb-4">

            <div class="col-md-4">
                <label class="form-label">Елді таңдаңыз:</label>
                <select name="country_id" class="form-control">
                    <option value="">-- Елді таңдаңыз --</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}"
                            @selected($countryId == $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Көрсету</button>
            </div>
        </form>

        {{-- Турлар таблицасы --}}
        @if($countryId && $tours->count() > 0)
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                <tr>
                    <th>Ел</th>
                    <th>Қала</th>
                    <th>Қонақ үй</th>
                    <th>Бағасы</th>
                    <th>Басталу күні</th>
                    <th>Аяқталу күні</th>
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

        @elseif($countryId)
            <div class="alert alert-warning">Бұл елге турлар табылмады.</div>

        @else
            <div class="alert alert-info">Турларды көру үшін елді таңдаңыз.</div>
        @endif

    </div>
@endsection
