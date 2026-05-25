@extends('manager.layouts.vertical', ["page_title"=> "Documentos"])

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
                        <li class="breadcrumb-item active">Documentos</li>
                    </ol>
                </div>
                <h4 class="page-title">Documentos</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="{{ route('documentos.create') }}"><i class="fe-grid me-1"></i> Novo Documento</a>
                    
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Título</th>
                                <th>Setor</th>
                                <th>Tipo</th>
                                <th>Público?</th>
                                <th>Autor</th>
                                <th>Arquivo</th>
                                <th>Ações</th>
                            </tr>
                        </thead>


                        <tbody>
                        @foreach($documents as $document)
                            <tr>
                                <td>{{ $document->id }}</td>
                                <td>{{ $document->title }}</td>
                                <td>{{ $document->info ?? '-' }}</td>
                                <td>{{ $document->sector->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $document->is_public ? 'success' : 'secondary' }}">
                                        {{ $document->is_public ? 'Sim' : 'Não' }}
                                    </span>
                                </td>
                                <td>{{ $document->user->name ?? '-' }}</td>
                                <td>
                                    @if($document->type === 'link')
                                        <a href="{{ $document->link }}" target="_blank">Acessar link</a>
                                    @elseif($document->path)
                                        <a href="{{ asset('storage/' . $document->path) }}" target="_blank">Download</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('documentos.edit', $document) }}" class="btn btn-sm btn-info">Editar</a>

                                    <form action="{{ route('documentos.destroy', $document) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir?');">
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