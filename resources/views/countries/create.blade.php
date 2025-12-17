@extends('layouts.app')

@section('content')
    <div class="container col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">+ Ел қосу</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('countries.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Ел атауы</label>
                        <input type="text" name="name" class="form-control" required>
                        @error('name')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="text-end">
                        <a href="{{ route('countries.index') }}" class="btn btn-secondary">Артқа</a>
                        <button class="btn btn-success">Сақтау</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
