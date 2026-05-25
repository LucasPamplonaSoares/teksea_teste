<?php $__env->startSection('css'); ?>
<!-- third party css -->
<link href="<?php echo e(asset('assets/libs/select2/select2.min.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('assets/libs/dropzone/dropzone.min.css')); ?>" rel="stylesheet" type="text/css" />
<link href="<?php echo e(asset('assets/libs/dropify/dropify.min.css')); ?>" rel="stylesheet" type="text/css" />
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet"> <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script> 
<!-- third party css end -->

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Start Content-->
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo e(route('blog.index')); ?>">Artigo</a></li>
                        <li class="breadcrumb-item active">Editar</li>
                    </ol>
                </div>
                <h4 class="page-title">Editar Artigo</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="<?php echo e(route('blog.update', $blog->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="row">
        
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Título</label>
                            <input type="text" name="title" id="title" class="form-control" value="<?php echo e($blog->title); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Conteúdo</label>
                            <textarea name="content" id="content" rows="6" class="form-control" required><?php echo e($blog->content); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="cover_image" class="form-label">Imagem de Capa</label>
                            <input type="file" name="cover_image" class="form-control">
                            <?php if($blog->cover_image): ?>
                                <div class="mt-2">
                                    <img src="<?php echo e(asset('storage/' . $blog->cover_image)); ?>" alt="Capa" style="max-height: 120px;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="published_at" class="form-label">Data de Publicação</label>
                            <input type="datetime-local" name="published_at" class="form-control" value="<?php echo e($blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : ''); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">Atualizar</button>
                        <a href="<?php echo e(route('blog.index')); ?>" class="btn btn-secondary">Cancelar</a>

                    </div>
                </div> <!-- end card -->
            </div> <!-- end col -->
        
         </div>

    </form>
    


</div> <!-- container -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#content'), {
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Editar Artigo"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/blog/edit.blade.php ENDPATH**/ ?>