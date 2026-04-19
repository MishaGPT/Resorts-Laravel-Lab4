@extends('layout')
@section('page-title', 'Популярні напрямки')
@section('page-content')
<div class="container mb-4 text-end">
    @auth
        @if(Auth::user()->isAdmin())
            <a href="{{ route('resorts.create') }}" class="btn btn-danger">Додати новий курорт</a>
        @endif
    @endauth
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
    @foreach($resorts as $resort)
    <div class="col">
        <div class="card h-100 shadow-sm border-0">
            <img src="{{ asset('assets/resorts/' . $resort->image) }}" class="card-img-top" alt="{{ $resort->name }}">

            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="fw-bold text-primary fs-4 mb-0">{{ $resort->price }}$</p>
    
                    <div class="btn-group">
                        <a href="{{ route('resorts.show', $resort->id) }}" class="btn btn-outline-info btn-sm">Галерея</a>
                    </div>
            </div>
            
            <div class="card-body">
                <h5 class="card-title">{{ $resort->name }}</h5>
                <p class="card-text text-muted">{{ $resort->description }}</p>
                
                <button class="btn btn-outline-primary btn-sm w-100 mb-2" 
                        type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#details-{{ $resort->id }}" 
                        aria-expanded="false">
                    Детальніше
                </button>

                <div class="collapse" id="details-{{ $resort->id }}">
                    <div class="card card-body mt-2 border-0 bg-light">
                        <h6>Про цей тур:</h6>
                        <p style="white-space: pre-line;">{{ $resort->long_description }}</p>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <p class="fw-bold text-primary fs-4 mb-0">{{ $resort->price }}$</p>
                    <a href="{{ route('resorts.booking', $resort->id) }}" class="btn btn-success btn-sm">Забронювати</a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection