@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>📆 {{ $year }} жылы жүзеге асырылған турлар</h2>

        <form class="row mt-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">Жылды таңдаңыз:</label>
                <input type="number" name="year" class="form-control" value="{{ $year }}" min="2000" max="2100">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Көрсету</button>
            </div>
        </form>

        @if($tours->count() > 0)
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                <tr>
                    <th>Ел</th>
                    <th>Қала</th>
                    <th>Қонақ үй</th>
                    <th>Бағасы</th>
                    <th>Басталу</th>
                    <th>Аяқталу</th>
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

        @else
            <div class="alert alert-warning mt-4">
                Бұл жылы турлар табылмады.
            </div>
        @endif

    </div>
@endsection
