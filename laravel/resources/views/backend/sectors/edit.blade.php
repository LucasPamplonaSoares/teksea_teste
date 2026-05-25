@extends('backend.layouts.vertical', ["page_title"=> "Editar Setor"])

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
                        <li class="breadcrumb-item"><a href="{{route('sectors.index')}}">Setores</a></li>
                        <li class="breadcrumb-item active">Editar</li>
                    </ol>
                </div>
                <h4 class="page-title">Editar Setor</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="{{ route('sectors.update', $sector->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
        
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">Informações Gerais</h5>


                        <div class="mb-3">
                            <label class="form-label">Nome do Setor <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $sector->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Setor Pai</label>
                            <select name="parent_id" class="form-select">
                                <option value="">Nenhum (Setor principal)</option>
                                @foreach($sectors as $parent)
                                    <option value="{{ $parent->id }}"
                                        {{ $sector->parent_id == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div> <!-- end card -->
            </div> <!-- end col -->
        
         </div>

    <div class="row">
        <div class="col-12">
            <div class="text-center mb-3">
                <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Salvar</button>
            </div>
        </div> <!-- end col -->
    </div>
    <!-- end row -->
    </form>



</div> <!-- container -->
@endsection

@section('script')

<script>
document.addEventListener('DOMContentLoaded', function() { if (document.getElementById('quill-editor-area')) { var editor = new Quill('#quill-editor', { theme: 'snow' }); var quillEditor = document.getElementById('quill-editor-area'); editor.on('text-change', function() { quillEditor.value = editor.root.innerHTML; }); quillEditor.addEventListener('input', function() { editor.root.innerHTML = quillEditor.value; }); } });

var quillEditor = document.getElementById('quill-editor-area'); editor.on('text-change', function() { quillEditor.value = editor.root.innerHTML; }); quillEditor.addEventListener('input', function() { editor.root.innerHTML = quillEditor.value; });
</script>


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

    

    // SEARCH ZIPCODE
    $('.zip_code_search').blur(function () {

function emptyForm() {
    $(".street").val("");
    $(".neighborhood").val("");
    $(".city").val("");
    $(".state").val("");
}

var zip_code = $(this).val().replace(/\D/g, '');
var validate_zip_code = /^[0-9]{8}$/;

if (zip_code != "" && validate_zip_code.test(zip_code)) {

    $(".street").val("");
    $(".neighborhood").val("");
    $(".city").val("");
    $(".state").val("");

    $.getJSON("https://viacep.com.br/ws/" + zip_code + "/json/?callback=?", function (data) {

        if (!("erro" in data)) {
            $(".street").val(data.logradouro);
            $(".neighborhood").val(data.bairro);
            $(".city").val(data.localidade);
            $(".state").val(data.uf);
        } else {
            emptyForm();
            alert("CEP não encontrado.");
        }
    });
} else {
    emptyForm();
    alert("Formato de CEP inválido.");
}
});
</SCRIPT>


<script>
    $(document).ready(function() {
        // Máscara para CEP
        $('#cep').mask('00000-000', {
            placeholder: "99999-999"
        });
    });
</script>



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



<!-- demo app -->
<script src="{{asset('assets/js/pages/form-advanced.init.js')}}"></script>



@endsection