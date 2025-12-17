@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>📄 Келісімшарт №{{ $contract->id }}</h2>

        <div class="card mt-3">
            <div class="card-header bg-primary text-white">
                Клиент туралы ақпарат
            </div>
            <div class="card-body">
                <p><strong>Аты-жөні:</strong> {{ $contract->client_name }}</p>
                <p><strong>Телефон:</strong> {{ $contract->client_phone }}</p>
                <p><strong>Email:</strong> {{ $contract->client_email }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-success text-white">
                Тур туралы ақпарат
            </div>
            <div class="card-body">
                <p><strong>Ел:</strong> {{ $contract->country }}</p>
                <p><strong>Қала:</strong> {{ $contract->city }}</p>
                <p><strong>Қонақ үй:</strong> {{ $contract->hotel }}</p>
                <p><strong>Тур уақыты:</strong> {{ $contract->start_date }} → {{ $contract->end_date }}</p>
                <p><strong>Жалпы баға:</strong> {{ number_format($contract->total_price, 0, '.', ' ') }} ₸</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-dark text-white">
                Қызметтер тізімі
            </div>
            <div class="card-body">
                @if($services->count() > 0)
                    <ul>
                        @foreach($services as $service)
                            <li>{{ $service->name }} — {{ number_format($service->price, 0, '.', ' ') }} ₸</li>
                        @endforeach
                    </ul>
                @else
                    <p>Қызметтер көрсетілмеген.</p>
                @endif
            </div>
        </div>

    </div>
@endsection
