@extends('intranet.layouts.app')


@section('content')	

<main class="container my-5">
  <h2 class="text-teal mb-4">Lista de Ramais</h2>

@foreach($ramais as $sectorName => $setorRamais)
    <section class="mb-5">
        <h5 class="text-teal">
            📁 {{ $sectorName }}
        </h5>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 70%">Nome</th>
                    <th style="width: 30%">Ramal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($setorRamais as $ramal)
                    <tr>
                        <td>{{ $ramal->contact }}</td>
                        <td>{{ $ramal->number }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endforeach




</main>

@endsection
