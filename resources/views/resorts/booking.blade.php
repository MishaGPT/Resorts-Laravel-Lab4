@extends('layout')

@section('page-title', 'Бронювання туру')

@section('page-content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h4>Бронювання туру: {{ $resort->name }}</h4>
            <div class="card mb-3">
                <div class="card-body">
                    <p><strong>Ціна:</strong> {{ $resort->price }}$</p>
                </div>
            </div>

            <form action="{{ route('resorts.booking.store', $resort->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Ваше ПІБ</label>
                    <input type="text" name="client_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Номер телефону</label>
                    <input type="tel" name="client_phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Кількість осіб</label>
                    <input type="number" name="guests" class="form-control" min="1" value="1">
                </div>
                <button type="submit" class="btn btn-success w-100">Підтвердити бронювання</button>
            </form>
        </div>
    </div>
</div>
@endsection