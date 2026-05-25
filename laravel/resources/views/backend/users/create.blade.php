@extends('backend.layouts.vertical', ["page_title"=> "Novo Usuário"])

@section('css')
<!-- third party css -->
<link href="{{asset('assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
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
                        <li class="breadcrumb-item"><a href="{{route('users.index')}}">Usuários</a></li>
                        <li class="breadcrumb-item active">Novo</li>
                    </ol>
                </div>
                <h4 class="page-title">Novo Usuário</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="{{route('users.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                            <div class="row mb-3">
                                <div class="col-lg-6">
                                    <div class="grid-container">
                                        <label for="name" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Nome do Usuário">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="grid-container">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input type="text" class="form-control" id="email" name="email" placeholder="E-mail utilizado para Login">
                                    </div>
                                </div>
                                
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-6">
                                    <label for="image" class="form-label">Foto</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>

                                <div class="col-lg-6">
                                    <label for="position" class="form-label">Cargo</label>
                                    <input type="text" class="form-control" id="position" name="position" placeholder="Ex: Analista Administrativo">
                                </div>
                            </div>

                                

                            <div class="row mb-3">

                                <div class="col-lg-4">
                                    <label for="birthday" class="form-label">Data de Nascimento</label>
                                    <input type="date" class="form-control" id="birthday" name="birthday">
                                </div>

                                <div class="col-lg-4">
                                    <label for="role" class="form-label">Nível de Acesso</label>
                                    <select name="role" id="role" class="form-select" required>
                                        <option value="">Selecione</option>
                                        <option value="admin">Administrador</option>
                                        <option value="manager">Gestor</option>
                                        <option value="user">Funcionário</option>
                                    </select>
                                </div>

                                <div class="col-lg-4">
                                    <label for="sector_id" class="form-label">Setor</label>
                                    <select name="sector_id" id="sector_id" class="form-select">
                                        <option value="">Nenhum</option>
                                        @foreach($sectors as $sector)
                                            <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                    </div>
                </div> <!-- end card -->
                
            </div> <!-- end col-->
        </div>
        <!-- end row -->

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Salvar</button>
                </div>
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </form>
    <!-- file preview template -->
    <div class="d-none" id="uploadPreviewTemplate">
        <div class="card mt-1 mb-0 shadow-none border">
            <div class="p-2">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img data-dz-thumbnail src="#" class="avatar-sm rounded bg-light" alt="">
                    </div>
                    <div class="col ps-0">
                        <a href="javascript:void(0);" class="text-muted fw-bold" data-dz-name></a>
                        <p class="mb-0" data-dz-size></p>
                    </div>
                    <div class="col-auto">
                        <!-- Button -->
                        <a href="" class="btn btn-link btn-lg text-muted" data-dz-remove>
                            <i class="dripicons-cross"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div> <!-- container -->
@endsection

@section('script')

<SCRIPT language="javascript">
     String.prototype.reverse = function(){
  return this.split('').reverse().join(''); 
};

function mascaraMoeda(campo,evento){
  var tecla = (!evento) ? window.event.keyCode : evento.which;
  var valor  =  campo.value.replace(/[^\d]+/gi,'').reverse();
  var resultado  = "";
  var mascara = "##.###.###,##".reverse();
  for (var x=0, y=0; x<mascara.length && y<valor.length;) {
    if (mascara.charAt(x) != '#') {
      resultado += mascara.charAt(x);
      x++;
    } else {
      resultado += valor.charAt(y);
      y++;
      x++;
    }
  }
  campo.value = resultado.reverse();
}
    </SCRIPT>


<!-- third party js -->
<script src="{{asset('assets/libs/selectize/selectize.min.js')}}"></script>
<script src="{{asset('assets/libs/mohithg-switchery/mohithg-switchery.min.js')}}"></script>
<script src="{{asset('assets/libs/multiselect/multiselect.min.js')}}"></script>
<script src="{{asset('assets/libs/select2/select2.min.js')}}"></script>
<script src="{{asset('assets/libs/jquery-mockjax/jquery-mockjax.min.js')}}"></script>
<script src="{{asset('assets/libs/devbridge-autocomplete/devbridge-autocomplete.min.js')}}"></script>
<script src="{{asset('assets/libs/bootstrap-touchspin/bootstrap-touchspin.min.js')}}"></script>
<script src="{{asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
<script src="{{asset('assets/libs/quill/quill.min.js')}}"></script>

<!-- third party js ends -->
<script src="{{asset('assets/libs/dropzone/dropzone.min.js')}}"></script>
<script src="{{asset('assets/libs/dropify/dropify.min.js')}}"></script>
<script src="{{asset('assets/js/pages/form-fileuploads.init.js')}}"></script>

<!-- demo app -->
<script src="{{asset('assets/js/pages/form-advanced.init.js')}}"></script>

<!-- third party js ends -->

<script src="{{asset('assets/libs/quill/quill.min.js')}}"></script>
<!-- third party js ends -->

<!-- demo app -->

<!-- demo app -->

<!-- end demo js-->
@endsection