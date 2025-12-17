@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-primary">🌍 Елдер тізімі</h2>
            <a href="{{ route('countries.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-lg"></i> Ел қосу
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-gradient bg-primary text-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Барлығы: {{ $countries->count() }} ел</span>
                <form action="{{ route('countries.index') }}" method="GET" class="d-flex" style="max-width: 250px;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm me-2" placeholder="Іздеу...">
                    <button class="btn btn-light btn-sm">🔍</button>
                </form>
            </div>

            <div class="p-3">
                @if($countries->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-globe fs-1"></i>
                        <p class="mt-2">Пайдалануға елдер табылмады 😢</p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($countries as $country)
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm hover-card">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            {{-- 🌐 Егер сурет URL болса, сурет шығарады --}}
                                            @php
                                                $flag = strtolower(substr($country->name, 0, 2)); // мысалы, kz, us, fr
                                            @endphp

                                            <img
                                                src="https://flagcdn.com/w80/{{ $flag }}.png"
                                                onerror="this.src='https://flagcdn.com/w80/un.png';"
                                                width="50"
                                                height="35"
                                                class="rounded border shadow-sm"
                                                alt="{{ $country->name }} туы">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-1">{{ $country->name }}</h5>
                                            <div class="small text-muted">ID: {{ $country->id }}</div>
                                        </div>
                                        <div class="text-end">
                                            <a href="{{ route('countries.edit', $country) }}" class="btn btn-sm btn-outline-warning me-1">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('countries.destroy', $country) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Жоюға сенімдісіз бе?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Қосымша стиль --}}
    <style>
        .hover-card {
            transition: 0.25s ease;
        }
        .hover-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 12px rgba(0,0,0,0.15);
        }
    </style>
@endsection
