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
                        <li class="breadcrumb-item"><a href="<?php echo e(route('documents.index')); ?>">Documento</a></li>
                        <li class="breadcrumb-item active">Editar</li>
                    </ol>
                </div>
                <h4 class="page-title">Editar Documento</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="<?php echo e(route('documents.update', $document)); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
        <div class="row">
        
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Título</label>
                            <input type="text" name="title" class="form-control" value="<?php echo e(old('title', $document->title)); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Descrição</label>
                            <textarea name="description" class="form-control"><?php echo e(old('description', $document->description)); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Modelo</label>
                            <select name="type" id="type" class="form-select" required>
                                <option value="file" <?php echo e(old('type', $document->type ?? '') == 'file' ? 'selected' : ''); ?>>Arquivo</option>
                                <option value="link" <?php echo e(old('type', $document->type ?? '') == 'link' ? 'selected' : ''); ?>>Link</option>
                            </select>
                        </div>

                        <div class="mb-3" id="file-input" style="display: none;">
                            <label>Arquivo</label><small> Deixe em branco para não atualizar</small>
                            <input type="file" name="file" class="form-control">
                            <?php if(isset($document) && $document->path): ?>
                                <small>Arquivo atual: <a href="<?php echo e(asset('storage/' . $document->path)); ?>" target="_blank">Ver</a></small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3" id="link-input" style="display: none;">
                            <label>Link</label>
                            <input type="url" name="link" class="form-control" value="<?php echo e(old('link', $document->link ?? '')); ?>">
                        </div>

                        <div class="mb-3">
                            <label>Tipo</label>
                            <select name="info" class="form-select" required>
                                <option>Selecione</option>
                                <option value="Formulário" <?php echo e(old('info', $document->info ?? '') == 'Formulário' ? 'selected' : ''); ?>>Formulário</option>
                                <option value="Mapeamento de processo" <?php echo e(old('info', $document->info ?? '') == 'Mapeamento de processo' ? 'selected' : ''); ?>>Mapeamento de processo</option>
                                <option value="Procedimento" <?php echo e(old('info', $document->info ?? '') == 'Procedimento' ? 'selected' : ''); ?>>Procedimento</option>
                                <option value="Instrução de trabalho" <?php echo e(old('info', $document->info ?? '') == 'Instrução de trabalho' ? 'selected' : ''); ?>>Instrução de trabalho</option>
                                <option value="Política" <?php echo e(old('info', $document->info ?? '') == 'Política' ? 'selected' : ''); ?>>Política</option>
                                <option value="Fluxo de processo" <?php echo e(old('info', $document->info ?? '') == 'Fluxo de processo' ? 'selected' : ''); ?>>Fluxo de processo</option>
                                <option value="Manuais" <?php echo e(old('info', $document->info ?? '') == 'Manuais' ? 'selected' : ''); ?>>Manuais</option>
                                <option value="Vídeo" <?php echo e(old('info', $document->info ?? '') == 'Vídeo' ? 'selected' : ''); ?>>Vídeo</option>
                                <option value="Apresentação" <?php echo e(old('info', $document->info ?? '') == 'Apresentação' ? 'selected' : ''); ?>>Apresentação</option>
                                <option value="Lista de Referências" <?php echo e(old('info', $document->info ?? '') == 'Lista de Referências' ? 'selected' : ''); ?>>Lista de Referências</option>
                                <option value="Folder" <?php echo e(old('info', $document->info ?? '') == 'Folder' ? 'selected' : ''); ?>>Folder</option>
                                <option value="Certificado" <?php echo e(old('info', $document->info ?? '') == 'Certificado' ? 'selected' : ''); ?>>Certificado</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Setor</label>
                            <select name="sector_id" class="form-control">
                                <option value="">-- Público Geral --</option>
                                <?php $__currentLoopData = $sectors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sector->id); ?>" <?php echo e($document->sector_id == $sector->id ? 'selected' : ''); ?>><?php echo e($sector->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_public" class="form-check-input" id="is_public" value="1" <?php echo e($document->is_public ? 'checked' : ''); ?>>
                            <label class="form-check-label" for="is_public">Documento público?</label>
                        </div>

                        
                        <a href="<?php echo e(route('documents.index')); ?>" class="btn btn-secondary">Cancelar</a>
                        <button class="btn btn-success">Atualizar</button>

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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    function toggleInputs() {
        const type = document.getElementById('type').value;
        document.getElementById('file-input').style.display = type === 'file' ? 'block' : 'none';
        document.getElementById('link-input').style.display = type === 'link' ? 'block' : 'none';
    }

    document.getElementById('type').addEventListener('change', toggleInputs);
    window.addEventListener('load', toggleInputs);
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<!-- third party js ends -->
<script src="<?php echo e(asset('assets/libs/dropzone/dropzone.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/dropify/dropify.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/pages/form-fileuploads.init.js')); ?>"></script>


<!-- third party js -->
<script src="<?php echo e(asset('assets/libs/selectize/selectize.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/mohithg-switchery/mohithg-switchery.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/multiselect/multiselect.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/select2/select2.min.js')); ?>"></script>
<!--<script src="<?php echo e(asset('assets/libs/jquery-mockjax/jquery-mockjax.min.js')); ?>"></script>-->
<script src="<?php echo e(asset('assets/libs/devbridge-autocomplete/devbridge-autocomplete.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/bootstrap-touchspin/bootstrap-touchspin.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')); ?>"></script>



<!-- demo app -->
<script src="<?php echo e(asset('assets/js/pages/form-advanced.init.js')); ?>"></script>



<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Editar Documento"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/documents/edit.blade.php ENDPATH**/ ?>