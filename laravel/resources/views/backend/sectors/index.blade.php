@extends('backend.layouts.vertical', ["page_title"=> "Setores"])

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
                        <li class="breadcrumb-item active">Setores</li>
                    </ol>
                </div>
                <h4 class="page-title">Setores</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="{{ route('sectors.create') }}"><i class="fe-grid me-1"></i> Novo Setor</a>
                    
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Nome</th>
                                <th>Setor Pai</th>
                                <th style="width: 125px;">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($sectors as $sector)
                                <tr>
                                    <td>{{ $sector->id }}</td>
                                    <td>{{ $sector->name }}</td>
                                    <td>{{ $sector->parent ? $sector->parent->name : '-' }}</td>
                                    <td>
                                        <a href="{{ route('sectors.edit', $sector->id) }}" class="action-icon" style="display: inline-block; margin-right: 10px;">
                                            <i class="mdi mdi-square-edit-outline"></i>
                                        </a>
                                        <form action="{{ route('sectors.destroy', $sector->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?');" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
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