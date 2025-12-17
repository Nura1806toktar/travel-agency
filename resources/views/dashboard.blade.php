@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Туристік фирма жүйесі</h2>
    <p>👩‍💼 Бастысы: <strong>Сұлтан Бейбарыс</strong> — Бас директор</p>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3>{{ $stats['clients'] }}</h3>
                    <p>Клиенттер</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">

            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3>{{ $stats['employees'] }}</h3>
                    <p>Қызметкерлер</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3>{{ $stats['tours'] }}</h3>
                    <p>Турлар</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3>{{ $stats['contracts'] }}</h3>
                    <p>Келісімшарттар</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <h5>Жалпы табыс: {{ number_format($stats['income'], 0, ',', ' ') }} ₸</h5>
    </div>
@endsection
