@extends('layout')

@section('page-title', $resort->name)

@section('page-content')
<div class="container mt-5">
    <div class="row">
        {{-- Основне фото та інформація про тур --}}
        <div class="col-md-6">
            <img src="/assets/resorts/{{ $resort->image }}" class="img-fluid rounded shadow" alt="{{ $resort->name }}">
        </div>
        <div class="col-md-6">
            <h1 class="display-4">{{ $resort->name }}</h1>
            <p class="lead text-primary fw-bold fs-2">{{ $resort->price }}$</p>
            <hr>
            <h5>Про тур:</h5>
            <p>{{ $resort->long_description }}</p>
            
            <div class="d-grid gap-2 mt-4">
                <a href="{{ route('resorts.booking', $resort->id) }}" class="btn btn-success btn-lg">Забронювати зараз</a>
                <a href="/tours" class="btn btn-outline-secondary">Повернутися до списку</a>
            </div>
        </div>
    </div>

    {{-- Блок інформації про лайнер та маршрут --}}
@if($resort->ship_name || $resort->itinerary)
<div class="cruise-details-section mt-5 mb-5">
    <hr style="border: 1px solid #000; opacity: 1;">
    
    <div class="row">
        {{-- Дані про лайнер --}}
        <div class="col-md-4">
            <h4 class="fw-bold text-uppercase" style="letter-spacing: 1px;">Про лайнер</h4>
            <div class="p-3" style="border: 2px solid #4db6ac; background: #f0fdfa;">
                <p class="mb-1 text-muted small text-uppercase fw-bold">Назва судна:</p>
                <p class="fw-bold fs-5 text-uppercase">{{ $resort->ship_name ?? 'Інформація уточнюється' }}</p>
                
                <p class="mb-1 text-muted small text-uppercase fw-bold">Клас:</p>
                <p class="fw-bold">{{ $resort->ship_class ?? 'Стандарт' }}</p>
            </div>
        </div>

        {{-- Маршрут круїзу --}}
        <div class="col-md-8">
            <h4 class="fw-bold text-uppercase" style="letter-spacing: 1px;">Програма подорожі</h4>
            <div class="p-3" style="border: 2px solid #000; background: #fff;">
                @if($resort->itinerary)
                    {{-- Використовуємо nl2br для збереження переносів рядків з адмінки --}}
                    <p style="white-space: pre-line; line-height: 1.8;">{!! nl2br(e($resort->itinerary)) !!}</p>
                @else
                    <p class="text-muted italic">Детальний маршрут буде додано найближчим часом.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

    <div class="container mt-5">
    <hr style="border: 1px solid #000; opacity: 1;">
    <h3 class="fw-bold text-uppercase mb-4">Відгуки клієнтів</h3>

    <!-- Список існуючих відгуків -->
    <div class="mb-5">
        @forelse($resort->reviews as $review)
            <div class="p-3 mb-3" style="border: 2px solid #000; background: #f9f9f9;">
                <div class="d-flex justify-content-between align-items-center">
                    <strong class="text-uppercase">{{ $review->user_name }}</strong>
                    <span class="badge bg-dark rounded-0">Оцінка: {{ $review->rating }}/5</span>
                </div>
                <p class="mt-2 mb-0">{{ $review->comment }}</p>
                <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
            </div>
        @empty
            <p>Відгуків ще немає. Будьте першим!</p>
        @endforelse
    </div>
    <div class="p-4 shadow-sm" style="background-color: #4db6ac; border: 2px solid #000;">
        <h4 class="fw-bold text-uppercase mb-3">Залишити відгук</h4>
        <form action="{{ route('reviews.store', $resort->id) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="fw-bold small text-uppercase">Ваше ім'я</label>
                    <input type="text" name="user_name" class="form-control rounded-0" value="{{ Auth::user() ? Auth::user()->name : '' }}" required>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold small text-uppercase">Оцінка</label>
                    <select name="rating" class="form-control rounded-0">
                        <option value="5">5 - Відмінно</option>
                        <option value="4">4 - Добре</option>
                        <option value="3">3 - Задовільно</option>
                        <option value="2">2 - Погано</option>
                        <option value="1">1 - Жахливо</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="fw-bold small text-uppercase">Ваш коментар</label>
                    <textarea name="comment" class="form-control rounded-0" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-dark rounded-0 fw-bold text-uppercase px-4 py-2">
                        Опублікувати відгук
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

    <hr class="my-5">

    {{-- Секція Галереї (Лабораторна №6 + Авторизація Лаби №7) --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Галерея фотографій</h2>
        
        {{-- Кнопка додавання ТІЛЬКИ для адміна --}}
        @auth
            @if(Auth::user()->isAdmin())
                <a href="{{ route('resorts.images.create', $resort->id) }}" class="btn btn-primary">
                    + Додати нове фото
                </a>
            @endif
        @endauth
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse($resort->images as $photo)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="/assets/images/{{ $photo->image }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Фото">
                    <div class="card-body">
                        <p class="card-text small text-muted">{{ $photo->description ?? 'Без опису' }}</p>
                        
                        {{-- Блок управління для адміна --}}
                        @auth
                            @if(Auth::user()->isAdmin())
                                {{-- Форма переміщення фото в інший альбом --}}
                                <div class="bg-light p-2 rounded mb-3">
                                    <form action="{{ route('images.move', $photo->id) }}" method="POST">
                                        @csrf
                                        <label class="form-label mb-1" style="font-size: 0.8rem;">Перемістити до:</label>
                                        <div class="input-group input-group-sm">
                                            <select name="new_album" class="form-select">
                                                @foreach($resorts as $album)
                                                    <option value="{{ $album->id }}" @if($photo->resort_id == $album->id) selected @endif>
                                                        {{ $album->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-outline-primary">ОК</button>
                                        </div>
                                    </form>
                                </div>

                                {{-- Кнопка видалення зображення --}}
                                <form action="{{ route('images.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Ви впевнені?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger w-100">Видалити зображення</button>
                                </form>
                            @endif
                        @endauth
                        
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">У цього туру ще немає додаткових фотографій.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection