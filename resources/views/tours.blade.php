@extends('layout')

@section('page-title', $pageTitle)

@section('page-content')
<div class="hero-section" style="
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80'); 
    background-size: cover; 
    background-position: center; 
    height: 450px; 
    display: flex;
    align-items: center;
    justify-content: center;
">
    <div class="container text-center">
        <h1 class="text-white fw-bold text-uppercase mb-4" style="letter-spacing: 4px; font-size: 2.5rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
            Plan Your Next Adventure
        </h1>

        <div class="container mt-5">
    <h2 class="fw-bold text-uppercase mb-4" style="letter-spacing: 2px;">Special Offers</h2>
    
    <div class="row g-4">
        @foreach($specialOffers as $offer)
        <div class="col-12">
            <div class="card border-0 rounded-0 shadow-sm" style="border: 1px solid #000 !important;">
                <div class="row g-0">
                    <div class="col-md-8">
                        <img src="{{ asset('assets/offers/' . $offer->image) }}" class="img-fluid" alt="..." style="height: 250px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-md-4 d-flex align-items-center bg-white p-4">
                        <div>
                            <h4 class="fw-bold text-uppercase">{{ $offer->title }}</h4>
                            <hr style="width: 50px; border: 2px solid #000; opacity: 1;">
                            <p class="text-muted">{{ $offer->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

        <div class="search-panel p-4 shadow-lg" style="background-color: #4db6ac; max-width: 900px; margin: 0 auto; border: 2px solid #000;">
            <form action="{{ route('resorts.index') }}" method="GET" class="row g-2 align-items-end text-start">
                <div class="col-md-4">
                    <label class="form-label fw-bold text-uppercase small m-0">Destination</label>
                    <input type="text" name="search" class="form-control rounded-0" placeholder="Куди їдемо?" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold text-uppercase small m-0">Dates</label>
                    <input type="date" class="form-control rounded-0">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold text-uppercase small m-0">Travellers</label>
                    <input type="number" class="form-control rounded-0" placeholder="2">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100 rounded-0 fw-bold text-uppercase py-2" style="background: #e0e0e0; color: #000; border: 1px solid #000;">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-uppercase" style="letter-spacing: 2px;">Popular Destinations</h2>
        <a href="#" class="text-dark text-decoration-underline fw-bold small">SEE MORE</a>
    </div>

    <div class="row row-cols-1 row-cols-md-4 g-4">
        @foreach($resorts as $resort)
        <div class="col">
            <div class="card h-100 border-0 rounded-0 shadow-sm text-center">
                <div style="border: 1px solid #000; padding: 5px; background: #fff;">
                    <img src="{{ asset('assets/resorts/' . $resort->image) }}" class="card-img-top rounded-0" alt="{{ $resort->name }}" style="height: 180px; object-fit: cover;">
                </div>
                <div class="card-body px-0">
                    <h5 class="card-title fw-bold text-uppercase mb-0">{{ $resort->name }}</h5>
                    <p class="text-muted small mb-1">Ukraine</p>
                    <a href="{{ route('resorts.show', $resort->id) }}" class="text-dark fw-bold small text-decoration-underline">SEE MORE</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($resorts->isEmpty())
        <div class="alert alert-info mt-4">Нічого не знайдено за запитом "{{ request('search') }}"</div>
    @endif
</div>
@endsection