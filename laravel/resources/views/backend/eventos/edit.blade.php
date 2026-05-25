@extends('backend.layouts.vertical', ["page_title"=> "Editar Evento"])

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
                        <li class="breadcrumb-item"><a href="{{route('events.index')}}">Eventos</a></li>
                        <li class="breadcrumb-item active">Editar</li>
                    </ol>
                </div>
                <h4 class="page-title">Editar Evento</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="{{ route('events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
        
            <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                        
                        <div class="mb-3">
                            <label>Título</label>
                            <input type="text" name="title" value="{{$event->title}}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Descrição</label>
                            <textarea name="description" id="description" rows="6" class="form-control">{!!$event->description!!}</textarea>
                        </div>

                        <div class="mb-3">
                            <label>Data</label>
                            <input type="date" name="date" value="{{ \Carbon\Carbon::parse($event->date)->format('Y-m-d') }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Hora</label>
                            <input type="time" name="time" value="{{$event->time}}" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success">Salvar</button>

                    </div>
                </div> <!-- end card -->
            </div> <!-- end col -->
        
         </div>
    <!-- end row -->
    </form>
    


</div> <!-- container -->
@endsection

@section('script')


<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#description'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', '|',
                'alignment', '|',
                'link', 'imageUpload', 'blockQuote', 'insertTable', 'mediaEmbed', '|',
                'numberedList', 'bulletedList', 'outdent', 'indent', '|',
                'undo', 'redo', '|',
                'removeFormat', 'codeBlock'
            ],
            image: {
                toolbar: [
                    'imageTextAlternative', 'imageStyle:full', 'imageStyle:side'
                ]
            },
            table: {
                contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
            }
        })
        .then(editor => {
            // Enable base64 image upload
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new class {
                    upload() {
                        return loader.file.then(file => new Promise((resolve, reject) => {
                            const reader = new FileReader();
                            reader.onload = () => resolve({ default: reader.result });
                            reader.onerror = error => reject(error);
                            reader.readAsDataURL(file);
                        }));
                    }
                    abort() {}
                };
            };
        })
        .catch(error => {
            console.error(error);
        });
</script>

@endsection