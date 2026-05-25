@extends('backend.layouts.vertical', ["page_title"=> "Galeria de Imagens"])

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
                        <li class="breadcrumb-item active">Galeria de Imagens</li>
                    </ol>
                </div>
                <h4 class="page-title">Galeria de Imagens</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="{{ route('gallery.create') }}"><i class="fe-grid me-1"></i> Nova Galeria</a>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Capa</th>
                                <th>Título</th>
                                <th>Data</th>
                                <th>Autor</th>
                                <th>Ações</th>
                            </tr>
                        </thead>


                        <tbody>
                        @foreach($galleries as $gallery)
                            <tr>
                                <td>
                                    @if ($gallery->images->isNotEmpty())
                                        <img src="{{ asset('storage/' . $gallery->images->first()->image_path) }}" alt="Capa" width="100">
                                    @else
                                        <img src="{{ asset('images/no-image.jpg')}}" alt="Capa" width="100">
                                    @endif
                                </td>
                                <td>{{ $gallery->title }}</td>
                                <td>{{ $gallery->date->format('d/m/Y') }}</td>
                                <td>{{ $gallery->user->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('gallery.edit', $gallery->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                    <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Excluir galeria?')">
                                        @csrf @method('DELETE')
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