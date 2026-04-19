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