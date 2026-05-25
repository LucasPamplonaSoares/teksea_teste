@extends('backend.layouts.vertical', ["page_title"=> "Eventos"])

@section('css')
<!-- third party css -->
<link href="{{asset('assets/libs/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css" />
<!-- third party css end -->
@endsection

@section('content')
<!-- Start Content-->
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Eventos</li>
                    </ol>
                </div>
                <h4 class="page-title">Eventos</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="{{ route('events.create') }}"><i class="fe-grid me-1"></i> Novo Eventos</a>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Data</th>
                                <th>Autor</th>
                                <th>Ações</th>
                            </tr>
                        </thead>


                        <tbody>
                        @foreach ($eventos as $evento)
                        <tr>
                            <td>{{ $evento->title }}</td>
                            <td>{{ $evento->date->format('d/m/Y') }} {{ \Carbon\Carbon::parse($evento->time)->format('H:i') }}</td>
                            <td>{{ $evento->user->name ?? '—' }}</td>
                            <td>
                                <a href="{{ route('events.edit', $evento->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                <form action="{{ route('events.destroy', $evento->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>
    <!-- end row-->



</div> <!-- container -->
@endsection

@section('script')
<!-- third party js -->
<script src="{{asset('assets/libs/datatables/datatables.min.js')}}"></script>
<script src="{{asset('assets/libs/pdfmake/pdfmake.min.js')}}"></script>
<!-- third party js ends -->

<!-- demo app -->
<script src="{{asset('assets/js/pages/datatables.init.js')}}"></script>
<!-- end demo js-->
@endsection