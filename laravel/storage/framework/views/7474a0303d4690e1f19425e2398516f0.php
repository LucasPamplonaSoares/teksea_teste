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
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="<?php echo e(route('blog.create')); ?>"><i class="fe-grid me-1"></i> Novo Artigo</a>
                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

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
                        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><img src="<?php echo e(asset('storage/' . $blog->cover_image)); ?>" width="75" alt=""></td>
                                <td><?php echo e($blog->title); ?></td>
                                <td><?php echo e($blog->published_at ? $blog->published_at->format('d/m/Y H:i') : '-'); ?></td>
                                <td><?php echo e($blog->user->name ?? '-'); ?></td>
                                <td>
                                    <a href="<?php echo e(route('blog.edit', $blog->id)); ?>" class="btn btn-sm btn-primary">Editar</a>
                                    <form action="<?php echo e(route('blog.destroy', $blog->id)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Deseja excluir este post?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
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
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "News"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/blog/index.blade.php ENDPATH**/ ?>