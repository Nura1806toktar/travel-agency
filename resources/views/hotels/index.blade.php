@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-primary">
                <i class="bi bi-building"></i> Қонақ үйлер тізімі
            </h2>
            <a href="{{ route('hotels.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle"></i> Қосу
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="GET" action="{{ route('hotels.index') }}" class="row mb-4">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Қонақ үй атауы бойынша іздеу..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-primary w-100">
                            <i class="bi bi-search"></i> Іздеу
                        </button>
                    </div>
                </form>

                <table class="table table-hover align-middle text-center">
                    <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Атауы</th>
                        <th>Қала</th>
                        <th>Жұлдыз саны</th>
                        <th>Түнгі баға (₸)</th>
                        <th style="width: 180px;">Әрекеттер</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($hotels as $index => $hotel)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $hotel->name }}</td>
                            <td>
                                <span class="badge bg-info text-dark px-3 py-2">
                                    {{ $hotel->city->name ?? 'Белгісіз' }}
                                </span>
                            </td>
                            <td>
                                @for($i = 0; $i < $hotel->stars; $i++)
                                    ⭐
                                @endfor
                            </td>
                            <td>{{ number_format($hotel->price_per_night, 0, ',', ' ') }}</td>
                            <td>
                                <a href="{{ route('hotels.edit', $hotel) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil-square"></i> Өңдеу
                                </a>
                                <form action="{{ route('hotels.destroy', $hotel) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Жоюға сенімдісіз бе?')">
                                        <i class="bi bi-trash"></i> Жою
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted py-4">Қонақ үйлер табылған жоқ 😔</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
