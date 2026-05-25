@extends('intranet.layouts.app')


@section('content')	
<main class="container my-5">
    <h2 class="text-teal mb-4">Notícias Recentes</h2>

    <div class="row g-4">
        @foreach($posts as $blog)
        <div class="col-md-4">
            <div class="card h-100">
                <a href="{{ route('noticias.show', $blog->slug) }}">
                    <img src="{{ asset('storage/' . $blog->cover_image) }}" class="card-img-top" alt="Notícia 1">
                </a>
                <div class="card-body">
                    <h5 class="card-title">{{ $blog->title }}</h5>
                    <p class="card-text">{{ $blog->user->name ?? '-' }} | {{ $blog->published_at ? $blog->published_at->format('d/m/Y H:i') : '-' }}</p>
                    <a href="{{ route('noticias.show', $blog->slug) }}" class="btn btn-teal">Leia mais</a>
                </div>
            </div>
        </div>
        @endforeach

        <!-- Adicione mais cards conforme necessário -->
    </div>
</main>

@endsection
