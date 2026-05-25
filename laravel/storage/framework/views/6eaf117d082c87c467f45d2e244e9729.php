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
                        <li class="breadcrumb-item"><a href="<?php echo e(route('extensions.index')); ?>">Ramal</a></li>
                        <li class="breadcrumb-item active">Novo</li>
                    </ol>
                </div>
                <h4 class="page-title">Novo Ramal</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <form action="<?php echo e(route('extensions.store')); ?>" method="POST" id="cadastro" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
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
                            <?php $__currentLoopData = $sectors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sector->id); ?>"><?php echo e($sector->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="<?php echo e(route('extensions.index')); ?>" class="btn btn-secondary">Cancelar</a>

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
<script src="<?php echo e(asset('assets/libs/quill/quill.min.js')); ?>"></script>



<!-- demo app -->
<script src="<?php echo e(asset('assets/js/pages/form-advanced.init.js')); ?>"></script>



<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Novo Ramal"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/ramais/create.blade.php ENDPATH**/ ?>