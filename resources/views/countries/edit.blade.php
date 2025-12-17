@extends('layouts.app')

@section('content')
    <div class="container col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">✏️ Елді өңдеу</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('countries.update', $country) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Ел атауы</label>
                        <input type="text" name="name" value="{{ $country->name }}" class="form-control" required>
                        @error('name')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="text-end">
                        <a href="{{ route('countries.index') }}" class="btn btn-secondary">Артқа</a>
                        <button class="btn btn-warning text-white">Жаңарту</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
