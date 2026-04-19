@extends('layout')

@section('page-title', 'Додати новий курорт')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@section('page-content')
<div class="container mt-4">
    <h4>Створення нового туру</h4>
    <form method="POST" action="{{ route('resorts.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Назва курорту</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Ціна ($)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Головне зображення</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Короткий опис</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Повний опис</label>
            <textarea name="long_description" class="form-control">{{ old('long_description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Зберегти курорт</button>
    </form>
</div>
@endsection