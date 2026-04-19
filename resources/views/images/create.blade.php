@extends('layout')

@section('page-title', 'Нове зображення')

@section('page-content')
<div class="container mt-4">
    <h4>Завантажити зображення для курорту</h4>
    <form method="POST" action="{{ route('resorts.images.store', $resort_id) }}" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group mb-3">
            <label for="image" class="form-label">Файл зображення:</label>
            <input name="image" type="file" id="image" 
                class="form-control @error('image') is-invalid @enderror">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Опис фото:</label>
            <textarea name="description" class="form-control" id="description" 
                    placeholder="Опис зображення">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary float-end">Додати</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Назад</a>
    </form>
</div>
@endsection