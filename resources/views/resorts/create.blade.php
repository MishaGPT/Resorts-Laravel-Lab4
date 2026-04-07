@extends('layout')

@section('page-title', 'Додати новий курорт')

@section('page-content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4>Форма створення курорту</h4>
            
            <form method="POST" action="{{ route('resorts.store') }}" enctype="multipart/form-data">
                @csrf <div class="form-group mb-3">
                    <label for="name" class="form-label">Назва курорту</label>
                    <input name="name" type="text" class="form-control" id="name" placeholder="Наприклад: Мальдіви" required>
                </div>

                <div class="form-group mb-3">
                    <label for="description" class="form-label">Опис подорожі</label>
                    <textarea name="description" class="form-control" id="description" rows="3" placeholder="Опишіть переваги відпочинку" required></textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="price" class="form-label">Вартість ($)</label>
                    <input name="price" type="text" class="form-control" id="price" placeholder="1500" required>
                </div>

                <div class="form-group mb-3">
                    <label for="long_description" class="form-label">Детальний опис туру (для сторінки "Детальніше")</label>
                    <textarea name="long_description" class="form-control" id="long_description" rows="5" placeholder="Напишіть тут усе про готелі, переліт та розваги..."></textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="image" class="form-label">Фото курорту</label>
                    <input name="image" type="file" class="form-control" id="image" required>
                </div>

                <button type="submit" class="btn btn-primary float-end">Створити курорт</button>
            </form>
        </div>
    </div>
@endsection