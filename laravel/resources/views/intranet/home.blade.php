@extends('intranet.layouts.app')

@section('content')	
<!-- HERO / SEARCH -->
<section class="hero-section text-center py-5">
    <div class="container">
            <form action="{{ route('busca') }}" method="GET" class="mb-4">
                <div class="search-box input-group input-group-lg">
                    <input type="text" name="q" class="form-control" placeholder="O que você está procurando?" required>
                    <button type="submit" class="btn btn_buscar">Buscar</button>
                </div>
            </form>
    </div>
    <!-- ONDA -->
    <div class="custom-shape-divider-bottom-hero">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" 
             viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M985.66,28.35C888.5,58.58,767.39,71.15,647,57.58,
                    529.44,44.4,412.75,4.49,294.67,1.82,203.4-.33,
                    112.52,16.13,21.29,29.22,14.1,30.26,6.88,31.35,0,
                    32.48V120H1200V0C1131.61,10.14,1057.62,11.54,985.66,28.35Z" 
                  opacity="100" class="shape-fill"></path>
        </svg>
    </div>
</section>

<!-- CENTRAL DE COMUNICADOS -->
<section class="container my-5">
    <div class="row mt-3">
        <div class="col-md-9">
            <h2 class="text-teal fade-up">Central de Comunicados</h2>
            <div class="row mt-3">
                @foreach ($avisos as $aviso)
                <div class="col-md-6 fade-up">
                    <div class="card comunicados-card">
                        <a href="{{ route('comunicados.show', $aviso->slug) }}">
                            <img src="{{ asset('storage/' . $aviso->cover_image) }}" class="card-img-top">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">{{ $aviso->title }}</h5>
                            <p class="card-text small text-muted">{{ $aviso->user->name ?? '—' }} | {{ $aviso->date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-3">
            <!-- EVENTOS (SIDEBAR) -->
            <h2 class="text-teal fade-up">Eventos</h2>
            <aside class="eventos-card p-3 mt-3 fade-up">
                <div class="calendar-preview">
                    <div id="calendar"></div>
                </div>
                <div class="event-info mt-3">
                    @if($nextEvents->count())
                        @foreach($nextEvents as $event)
                            <div class="mb-2">
                                <p style="margin-bottom: 0;">{{ $event->title }}</p>
                                <h6>
                                    {{ $event->date->format('d/m/Y') }}
                                    {{ \Carbon\Carbon::parse($event->time)->format('H:i') }}
                                </h6>
                            </div>
                            <hr>
                        @endforeach
                    @else
                        <p>Nenhum evento programado.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
    

</section>

<!-- GALERIA DE FOTOS -->
<section class="my-5 bg-light py-5">
    <div class="container">
        <h3 class="text-teal fade-up">Galeria de Fotos</h3>
        <p class="text-muted fade-up">Registros dos nossos eventos, conquistas e celebrações.</p>

        <div class="row gx-3">
            @foreach($galleries as $gallery)
            <div class="col-md-4">
                <a href="{{ route('galerias.show', $gallery->id) }}" class="text-decoration-none">
                    <div class="gallery-card fade-up">
                        @if ($gallery->images->isNotEmpty())
                            <img src="{{ asset('storage/' . $gallery->images->first()->image_path) }}" class="img-fluid">
                        @else
                            <img src="{{ asset('images/no-image.jpg')}}" class="img-fluid">
                        @endif
                        <div class="gallery-title">{{ $gallery->title }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- TEKSEA NEWS -->
<section class="container my-5">
    <div class="row mt-3">
        <div class="col-md-9">
            <h3 class="text-teal fade-up">TekSea News</h3>
            <p class="text-muted fade-up">As principais novidades do mês em um só lugar.</p>

            <div class="row gy-3">
                @foreach($posts as $blog)
                <div class="col-md-4">
                    <div class="news-card p-3 fade-up">
                        <a href="{{ route('noticias.show', $blog->slug) }}">
                            <img src="{{ asset('storage/' . $blog->cover_image) }}" class="img-fluid mb-2">
                        </a>
                        <h5 class="card-title">{{ $blog->title }}</h5>
                        <p>{{ $blog->user->name ?? '-' }} | {{ $blog->published_at ? $blog->published_at->format('d/m/Y H:i') : '-' }}</p>
                        <a href="{{ route('noticias.show', $blog->slug) }}">Leia mais →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-3">
            <h3 class="text-teal fade-up">Aniversariantes</h3>
            <div class="birthday-list p-3 fade-up">
                @foreach($users as $user)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ asset('storage/' . $user->image) }}" class="rounded-circle birthday-photo" alt="Yaroslav" width="50" height="50">
                    <div>
                        <strong>{{ $user->name }}</strong><br>
                        <small>{{ \Carbon\Carbon::parse($user->birthday)->format('d/m/Y') }}</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
</section>
@endsection
