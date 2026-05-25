@extends('intranet.layouts.app')


@section('content')	

<main class="container my-5">
    <h2 class="text-teal mb-4">Galeria de Fotos</h2>

    <div class="row g-4">
        @foreach($galleries as $gallery)
        <div class="col-md-4">
            <a href="{{ route('galerias.show', $gallery->id) }}" class="text-decoration-none">
                <div class="card">
                    @if ($gallery->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $gallery->images->first()->image_path) }}" class="card-img-top">
                    @else
                        <img src="{{ asset('images/no-image.jpg')}}" class="card-img-top">
                    @endif
                    <div class="card-body text-center">
                        <strong>{{ $gallery->title }}</strong>
                    </div>
                </div>
            </a>
        </div>
        @endforeach

    </div>
</main>
@endsection
