@extends('layout')

@section('page-content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset('assets/resorts/' . $resort->image) }}" class="img-fluid rounded shadow" alt="{{ $resort->name }}">
        </div>
        <div class="col-md-6">
            <h1>{{ $resort->name }}</h1>
            <p class="text-muted">{{ $resort->description }}</p>
            <h3 class="text-primary">{{ $resort->price }}$</h3>
            <hr>
            <h5>Про цей тур:</h5>
            <p style="white-space: pre-line;">{{ $resort->long_description }}</p>
            <a href="{{ route('resorts.booking', $resort->id) }}" class="btn btn-success btn-lg w-100 mt-3">Забронювати зараз</a>
        </div>
    </div>
</div>
@endsection