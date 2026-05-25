@extends('backend.layouts.vertical', ["page_title"=> "Novo Ramal"])

@section('css')
<!-- third party css -->
<link href="{{asset('assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet"> <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script> 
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
                        <li class="breadcrumb-item"><a href="{{route('extensions.index')}}">Ramal</a></li>
                        <li class="breadcrumb-item active">Novo</li>
                    </ol>
                </div>
                <h4 class="page-title">Novo Ramal</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="{{route('extensions.store')}}" method="POST" id="cadastro" enctype="multipart/form-data">
        @csrf
    <div class="row">
        
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="number" class="form-label">Número</label>
                        <input type="text" name="number" id="number" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="contact" class="form-label">Contato</label>
                        <input type="text" name="contact" id="contact" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="sector_id" class="form-label">Setor</label>
                        <select name="sector_id" id="sector_id" class="form-select">
                            <option value="">Selecione</option>
                            @foreach ($sectors as $sector)
                                <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('extensions.index') }}" class="btn btn-secondary">Cancelar</a>

                </div>
            </div> <!-- end card -->
        </div> <!-- end col -->
        
    </div>
    <!-- end row -->

    <!-- end row -->
    </form>



</div> <!-- container -->
@endsection

@section('script')




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<!-- third party js ends -->
<script src="{{asset('assets/libs/dropzone/dropzone.min.js')}}"></script>
<script src="{{asset('assets/libs/dropify/dropify.min.js')}}"></script>
<script src="{{asset('assets/js/pages/form-fileuploads.init.js')}}"></script>


<!-- third party js -->
<script src="{{asset('assets/libs/selectize/selectize.min.js')}}"></script>
<script src="{{asset('assets/libs/mohithg-switchery/mohithg-switchery.min.js')}}"></script>
<script src="{{asset('assets/libs/multiselect/multiselect.min.js')}}"></script>
<script src="{{asset('assets/libs/select2/select2.min.js')}}"></script>
<!--<script src="{{asset('assets/libs/jquery-mockjax/jquery-mockjax.min.js')}}"></script>-->
<script src="{{asset('assets/libs/devbridge-autocomplete/devbridge-autocomplete.min.js')}}"></script>
<script src="{{asset('assets/libs/bootstrap-touchspin/bootstrap-touchspin.min.js')}}"></script>
<script src="{{asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
<script src="{{asset('assets/libs/quill/quill.min.js')}}"></script>



<!-- demo app -->
<script src="{{asset('assets/js/pages/form-advanced.init.js')}}"></script>



@endsection