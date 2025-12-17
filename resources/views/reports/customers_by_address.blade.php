@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">🏠 Мекенжай бойынша клиенттер</h2>

        {{-- Іздеу формасы --}}
        <form method="GET" class="row mb-4">
            <div class="col-md-6">
                <input type="text"
                       name="address"
                       class="form-control"
                       placeholder="Мекенжайды енгізіңіз..."
                       value="{{ $address }}">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100">Іздеу</button>
            </div>
        </form>

        {{-- Егер нәтиже бар болса --}}
        @if($clients->count() > 0)
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>Аты-жөні</th>
                    <th>Телефон</th>
                    <th>Email</th>
                    <th>Мекенжай</th>
                </tr>
                </thead>
                <tbody>
                @foreach($clients as $client)
                    <tr>
                        <td>{{ $client->full_name }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->address }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {{-- Егер адрес жазылған, бірақ клиент табылмаса --}}
        @elseif($address)
            <div class="alert alert-warning">Берілген мекенжай бойынша клиенттер табылмады.</div>

            {{-- Егер форма бос болса --}}
        @else
            <div class="alert alert-info">Клиенттерді көру үшін мекенжай енгізіңіз.</div>
        @endif

    </div>
@endsection
