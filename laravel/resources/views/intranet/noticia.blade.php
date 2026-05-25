@extends('intranet.layouts.app')


@section('content')	

<main class="container my-5">
    <div class="card">
        <img src="{{ asset('storage/' . $post->cover_image) }}" class="card-img-top" alt="Notícia completa">
        <div class="card-body">
            <h2 class="card-title text-teal">{{ $post->title }}</h2>
            <p class="text-muted">Publicado por <strong>{{ $post->user->name ?? '-' }}</strong> {{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '-' }}</p>
            <hr>
            {!! $post->content !!}
        </div>
    </div>
</main>
@endsection
