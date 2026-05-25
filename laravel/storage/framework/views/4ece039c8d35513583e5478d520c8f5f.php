<?php $__env->startSection('css'); ?>
<!-- third party css -->
<link href="<?php echo e(asset('assets/libs/datatables/datatables.min.css')); ?>" rel="stylesheet" type="text/css" />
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
                        <li class="breadcrumb-item active">Galeria de Imagens</li>
                    </ol>
                </div>
                <h4 class="page-title">Galeria de Imagens</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="<?php echo e(route('gallery.create')); ?>"><i class="fe-grid me-1"></i> Nova Galeria</a>
                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Capa</th>
                                <th>Título</th>
                                <th>Data</th>
                                <th>Autor</th>
                                <th>Ações</th>
                            </tr>
                        </thead>


                        <tbody>
                        <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <?php if($gallery->images->isNotEmpty()): ?>
                                        <img src="<?php echo e(asset('storage/' . $gallery->images->first()->image_path)); ?>" alt="Capa" width="100">
                                    <?php else: ?>
                                        <img src="<?php echo e(asset('images/no-image.jpg')); ?>" alt="Capa" width="100">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($gallery->title); ?></td>
                                <td><?php echo e($gallery->date->format('d/m/Y')); ?></td>
                                <td><?php echo e($gallery->user->name ?? '-'); ?></td>
                                <td>
                                    <a href="<?php echo e(route('gallery.edit', $gallery->id)); ?>" class="btn btn-sm btn-primary">Editar</a>
                                    <form action="<?php echo e(route('gallery.destroy', $gallery->id)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Excluir galeria?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-danger">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>
    <!-- end row-->



</div> <!-- container -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<!-- third party js -->
<script src="<?php echo e(asset('assets/libs/datatables/datatables.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/pdfmake/pdfmake.min.js')); ?>"></script>
<!-- third party js ends -->

<!-- demo app -->
<script src="<?php echo e(asset('assets/js/pages/datatables.init.js')); ?>"></script>
<!-- end demo js-->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Galeria de Imagens"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/gallery/index.blade.php ENDPATH**/ ?>