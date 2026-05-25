@extends('backend.layouts.vertical', ["page_title"=> "Documentos"])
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
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="{{ route('documents.create') }}"><i class="fe-grid me-1"></i> Novo Documento</a>
                    <table id="documents-datatable" class="table table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Setor</th>
                                <th>Tipo</th>
                                <th>Público?</th>
                                <th>Autor</th>
                                <th>Arquivo</th>
                                <th>Auditoria</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($documents as $document)
                            <tr>
                                <td>{{ $document->title }}</td>
                                <td>{{ $document->sector->name ?? '-' }}</td>
                                <td>{{ $document->info ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $document->is_public ? 'success' : 'secondary' }}">
                                        {{ $document->is_public ? 'Sim' : 'Não' }}
                                    </span>
                                </td>
                                <td>{{ $document->user->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ asset('storage/' . $document->path) }}" target="_blank">Download</a>
                                </td>
                                <td>
                                    <a href="{{ route('documents.show', $document) }}">Histórico</a>
                                </td>
                                <td>
                                    <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-info">Editar</a>
                                    <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir?');">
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
<!-- third party js ends -->
<script>
$(document).ready(function () {
    $('#documents-datatable').DataTable({
        scrollX: true,
        responsive: false,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        },
        drawCallback: function () {
            $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
        }
    });
    $(".dataTables_length select").addClass('form-select form-select-sm');
    $(".dataTables_length label").addClass('form-label');
});
</script>
@endsection