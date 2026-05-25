@extends('intranet.layouts.app')


@section('content')	

<main class="container my-5">
    <h2 class="text-teal mb-4">Álbum: {{$gallery->title}}</h2>

    <div class="row g-3">
        <!-- Repita para todas as fotos -->
        @foreach($images as $img)
        <div class="col-6 col-md-3 col-lg-2">
            <img src="{{ asset('storage/' . $img->image_path) }}" class="img-fluid gallery-thumb" data-bs-toggle="modal" data-bs-target="#modal{{ $loop->index }}">
        </div>
        @endforeach

    </div>
</main>

<!-- Modal 1 -->
@foreach($images as $img)
<div class="modal fade" id="modal{{ $loop->index }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <img src="{{ asset('storage/' . $img->image_path) }}" class="img-fluid" alt="Zoom">
    </div>
  </div>
</div>
@endforeach


@endsection
