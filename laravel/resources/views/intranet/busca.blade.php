@extends('intranet.layouts.app')


@section('content')	

<main class="container my-5">
    <h4 class="mb-4">Resultados para: <span class="text-teal">"{{ $query }}"</span></h4>

    {{-- AVISOS --}}
    @if($avisos->count())
    <section>
        <h5 class="mt-4">Avisos</h5>
        <ul>
            @foreach($avisos as $item)
                <li><a href="{{ route('comunicados.show', $item->slug) }}">{{ $item->title }}</a></li>
            @endforeach
        </ul>
    </section>
    @endif

    {{-- BLOG --}}
    @if($blogs->count())
    <section>
        <h5 class="mt-4">Blog</h5>
        <ul>
            @foreach($blogs as $item)
                <li><a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a></li>
            @endforeach
        </ul>
    </section>
    @endif

    {{-- EVENTOS --}}
    @if($eventos->count())
    <section>
        <h5 class="mt-4">Eventos</h5>
        <ul>
            @foreach($eventos as $item)
                <li>
                        {{ $item->title }} - {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }} {{ \Carbon\Carbon::parse($item->time)->format('H:i') }}
                </li>
            @endforeach
        </ul>
    </section>
    @endif

    {{-- RAMAIS --}}
    @if($ramais->count())
    <section>
        <h5 class="mt-4">Ramais</h5>
        <ul>
            @foreach($ramais as $item)
                <li>{{ $item->contact }} - Ramal: {{ $item->number }}</li>
            @endforeach
        </ul>
    </section>
    @endif

    {{-- GALERIA --}}
    @if($galerias->count())
    <section>
        <h5 class="mt-4">Galeria de Imagens</h5>
        <ul>
            @foreach($galerias as $item)
                <li><a href="{{ route('galerias.show', $item->id) }}">{{ $item->title }}</a></li>
            @endforeach
        </ul>
    </section>
    @endif

    {{-- NENHUM RESULTADO --}}
    @if(
        !$avisos->count() &&
        !$blogs->count() &&
        !$ramais->count() &&
        !$eventos->count() &&
        !$galerias->count()
    )
        <p class="mt-4">Nenhum resultado encontrado.</p>
    @endif
</main>


@endsection
