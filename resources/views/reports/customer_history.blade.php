@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>🧍 Клиенттің турлар тарихы: {{ $client->full_name }}</h2>

        @if($contracts->count() > 0)
            @foreach($contracts as $contract)
                <div class="card mt-3">
                    <div class="card-header bg-primary text-white">
                        Келісімшарт №{{ $contract->id }}
                        ({{ $contract->created_at }})
                    </div>
                    <div class="card-body">

                        <p><strong>Ел:</strong> {{ $contract->country }}</p>
                        <p><strong>Қала:</strong> {{ $contract->city }}</p>
                        <p><strong>Қонақ үй:</strong> {{ $contract->hotel }}</p>
                        <p><strong>Тур даталары:</strong> {{ $contract->start_date }} → {{ $contract->end_date }}</p>
                        <p><strong>Қызметкер:</strong> {{ $contract->employee }}</p>
                        <p><strong>Жалпы сома:</strong> {{ number_format($contract->total_price, 0, '.', ' ') }} ₸</p>

                        <hr>

                        <h5>Қызметтер:</h5>
                        <ul>
                            @foreach($services->where('contract_id', $contract->id) as $srv)
                                <li>{{ $srv->name }} — {{ number_format($srv->price, 0, '.', ' ') }} ₸</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-info mt-3">Клиент ешқандай тур сатып алмаған.</div>
        @endif
    </div>
@endsection
