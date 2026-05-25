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
                        <li class="breadcrumb-item"><a href="<?php echo e(route('warnings.index')); ?>">Aviso</a></li>
                        <li class="breadcrumb-item active">Novo</li>
                    </ol>
                </div>
                <h4 class="page-title">Novo Aviso</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="<?php echo e(route('warnings.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
    <div class="row">
        
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    
                <div class="mb-3">
                    <label>Título</label>
                    <input type="text" name="title" value="<?php echo e(old('title', $aviso->title ?? '')); ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Data</label>
                    <input type="date" name="date" value="<?php echo e(old('date', $aviso->date ?? '')); ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Descrição</label>
                    <textarea name="description" id="description" rows="6" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Imagem de Capa</label>
                    <input type="file" name="image" class="form-control" required>
                    <?php if(isset($aviso) && $aviso->image): ?>
                        <img src="<?php echo e(asset('storage/' . $aviso->image)); ?>" class="img-thumbnail mt-2" width="150">
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label>Setor (opcional)</label>
                    <select name="sector_id" class="form-select">
                        <option value="">Todos os setores</option>
                        <?php $__currentLoopData = $sectors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sector->id); ?>" <?php echo e(old('sector_id', $aviso->sector_id ?? '') == $sector->id ? 'selected' : ''); ?>>
                                <?php echo e($sector->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Visibilidade</label><br>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="is_public" value="1" class="form-check-input" <?php echo e(old('is_public', $aviso->is_public ?? true) ? 'checked' : ''); ?>>
                        <label class="form-check-label">Pública</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="is_public" value="0" class="form-check-input" <?php echo e(old('is_public', $aviso->is_public ?? true) ? '' : 'checked'); ?>>
                        <label class="form-check-label">Somente do setor</label>
                    </div>
                </div>


                <button type="submit" class="btn btn-success">Salvar</button>

                </div>
            </div> <!-- end card -->
        </div> <!-- end col -->
        
    </div>
    <!-- end row -->

    <!-- end row -->
    </form>



</div> <!-- container -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>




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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Novo Aviso"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/avisos/create.blade.php ENDPATH**/ ?>