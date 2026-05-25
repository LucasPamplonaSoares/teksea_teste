@extends('intranet.layouts.app')


@section('content')	

<main class="container my-5">
    <div class="card">
        <img src="{{ asset('storage/' . $aviso->cover_image) }}" class="card-img-top" alt="Imagem do Comunicado">
        <div class="card-body">
            <h2 class="card-title text-teal">{{ $aviso->title }}</h2>
            <p class="text-muted">Publicado por <strong>{{ $aviso->user->name ?? '—' }}</strong> {{ $aviso->date->format('d/m/Y') }}</p>
            <hr>
            {!! $aviso->description !!}
        </div>
    </div>
</main>
@endsection
