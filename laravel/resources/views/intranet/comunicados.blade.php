@extends('intranet.layouts.app')


@section('content')	
<main class="container my-5">
    <h2 class="text-teal mb-4">Lista de Comunicados</h2>

    <div class="row g-4">
        @foreach ($avisos as $aviso)
        <div class="col-md-4">
            <div class="card h-100">
                <a href="{{ route('comunicados.show', $aviso->slug) }}">
                    <img src="{{ asset('storage/' . $aviso->cover_image) }}" class="card-img-top">
                </a>
                <div class="card-body">
                    <h5 class="card-title">{{ $aviso->title }}</h5>
                    <p class="card-text">{{ $aviso->user->name ?? '—' }} | {{ $aviso->date->format('d/m/Y') }}</p>
                    <a href="{{ route('comunicados.show', $aviso->slug) }}" class="btn btn-teal">Ver mais</a>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</main>
@endsection
