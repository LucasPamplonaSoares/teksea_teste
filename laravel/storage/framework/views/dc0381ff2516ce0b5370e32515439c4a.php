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
                        <li class="breadcrumb-item">Documentos</li>
                        <li class="breadcrumb-item active">Auditoria</li>
                    </ol>
                </div>
                <h4 class="page-title">Usuários que visualizaram:</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Usuário</th>
                                <th>Setor</th>
                                <th>Email</th>
                                <th>Data/Hora</th>
                                <th>IP</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $viewLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($log->user->name ?? '-'); ?></td>
                                <td><?php echo e($log->user->sector->name ?? '-'); ?></td>
                                <td><?php echo e($log->user->email ?? '-'); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($log->viewed_at)->format('d/m/Y H:i:s')); ?></td>
                                <td><?php echo e($log->ip_address); ?></td>
                                <td>
                                    <?php if($log->photo_path): ?>
                                        <button 
                                            class="btn btn-sm btn-primary btn-view-photo" 
                                            data-photo="<?php echo e(asset('storage/'.$log->photo_path)); ?>">
                                            Ver Foto
                                        </button>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum usuário registrou visualização ainda.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                
                <h4 class="page-title">Usuários que não visualizaram:</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Usuário</th>
                                <th>Setor</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $usersNotViewed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($user->name); ?></td>
                                <td><?php echo e($user->user->sector->name ?? '-'); ?></td>
                                <td><?php echo e($user->email); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="2" class="text-center">Todos os usuários já visualizaram</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

    <!-- end row-->
</div> <!-- container -->

<div class="modal fade" id="photoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Foto de Confirmação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="photoModalImg" src="" class="img-fluid rounded shadow">
      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-view-photo').forEach(btn => {
        btn.addEventListener('click', function () {
            const photoUrl = this.dataset.photo;

            document.getElementById('photoModalImg').src = photoUrl;

            const modal = new bootstrap.Modal(document.getElementById('photoModal'));
            modal.show();
        });
    });

});
</script>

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
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Documentos"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/documents/show.blade.php ENDPATH**/ ?>