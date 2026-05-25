@extends('backend.layouts.vertical', ["page_title"=> "News"])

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
                        <li class="breadcrumb-item active">News</li>
                    </ol>
                </div>
                <h4 class="page-title">News</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="{{ route('blog.create') }}"><i class="fe-grid me-1"></i> Novo Artigo</a>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Imagem</th>
                                <th>Título</th>
                                <th>Publicado em</th>
                                <th>Autor</th>
                                <th>Ações</th>
                            </tr>
                        </thead>


                        <tbody>
                        @foreach($posts as $blog)
                            <tr>
                                <td><img src="{{ asset('storage/' . $blog->cover_image) }}" width="75" alt=""></td>
                                <td>{{ $blog->title }}</td>
                                <td>{{ $blog->published_at ? $blog->published_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $blog->user->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('blog.edit', $blog->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                    <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Deseja excluir este post?')">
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