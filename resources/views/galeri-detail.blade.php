@extends('layouts.app')

@section('title', $item['title'])

@section('content')
<section class="py-5">
    <div class="container">
        <a href="{{ url('/Galeri') }}" class="btn btn-secondary mb-4">← Kembali ke Galeri</a>
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow-sm">
                    <img src="{{ asset($item['img']) }}" class="card-img-top" alt="{{ $item['title'] }}">
                    <div class="card-body">
                        <h3 class="card-title">{{ $item['title'] }}</h3>
                        <p class="card-text">{{ $item['desc'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
