@extends('layout')

@section('page-title', 'Всі доступні тури')

@section('page-content')
<div class="container mt-5">
    <h2 class="fw-bold text-uppercase mb-4">Всі доступні тури</h2>
    
    <div class="row row-cols-1 row-cols-md-4 g-4">
        @foreach($resorts as $resort)
        <div class="col">
            <div class="card h-100 border-0 rounded-0 shadow-sm text-center">
                <div style="border: 1px solid #000; padding: 5px; background: #fff;">
                    <img src="{{ asset('assets/resorts/' . $resort->image) }}" class="card-img-top rounded-0" style="height: 180px; object-fit: cover;">
                </div>
                <div class="card-body px-0">
                    <h5 class="card-title fw-bold text-uppercase mb-0">{{ $resort->name }}</h5>
                    <p class="fw-bold mb-1">${{ $resort->price }}</p>
                    <a href="{{ route('resorts.show', $resort->id) }}" class="text-dark fw-bold small text-decoration-underline">ДЕТАЛЬНІШЕ</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection