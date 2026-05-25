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
                        <li class="breadcrumb-item active">Documentos</li>
                    </ol>
                </div>
                <h4 class="page-title">Documentos</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="<?php echo e(route('documents.create')); ?>"><i class="fe-grid me-1"></i> Novo Documento</a>
                    <table id="documents-datatable" class="table table-striped table-hover w-100">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Setor</th>
                                <th>Tipo</th>
                                <th>Público?</th>
                                <th>Autor</th>
                                <th>Arquivo</th>
                                <th>Auditoria</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($document->title); ?></td>
                                <td><?php echo e($document->sector->name ?? '-'); ?></td>
                                <td><?php echo e($document->info ?? '-'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($document->is_public ? 'success' : 'secondary'); ?>">
                                        <?php echo e($document->is_public ? 'Sim' : 'Não'); ?>

                                    </span>
                                </td>
                                <td><?php echo e($document->user->name ?? '-'); ?></td>
                                <td>
                                    <a href="<?php echo e(asset('storage/' . $document->path)); ?>" target="_blank">Download</a>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('documents.show', $document)); ?>">Histórico</a>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('documents.edit', $document)); ?>" class="btn btn-sm btn-info">Editar</a>
                                    <form action="<?php echo e(route('documents.destroy', $document)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir?');">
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
<!-- third party js ends -->
<script>
$(document).ready(function () {
    $('#documents-datatable').DataTable({
        scrollX: true,
        responsive: false,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        },
        drawCallback: function () {
            $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
        }
    });
    $(".dataTables_length select").addClass('form-select form-select-sm');
    $(".dataTables_length label").addClass('form-label');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Documentos"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/documents/index.blade.php ENDPATH**/ ?>