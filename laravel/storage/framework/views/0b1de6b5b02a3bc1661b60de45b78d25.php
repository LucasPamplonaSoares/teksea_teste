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
                        <li class="breadcrumb-item active">Usuários</li>
                    </ol>
                </div>
                <h4 class="page-title">Usuários</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <a class="btn btn-success waves-effect waves-light mb-2 me-2" href="<?php echo e(route('users.create')); ?>"><i class="fe-user me-1"></i> Novo Usuário</a>
                    
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Foto</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Nível</th>
                                <th>Setor</th>
                                <th>Criação</th>
                                <th>Ações</th>
                            </tr>
                        </thead>


                        <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($user->id); ?></td>
                                    <td><img src="<?php echo e(asset('storage/' . $user->image)); ?>" class="rounded-circle avatar-lg img-thumbnail" alt="profile-image"></td>
                                    <td><?php echo e($user->name); ?></td>
                                    <td><?php echo e($user->email); ?></td>
                                    <td><?php echo e($user->role); ?></td>
                                    <td><?php echo e($user->sector->name ?? '—'); ?></td>
                                    <td><?php echo e(date( 'd/m/Y' , strtotime($user->created_at))); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('users.edit', $user->id)); ?>" class="btn btn-sm btn-warning me-1">Editar</a>
                                        <form action="<?php echo e(route('users.destroy', $user->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir?');">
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
<?php echo $__env->make('backend.layouts.vertical', ["page_title"=> "Usuários"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/users/index.blade.php ENDPATH**/ ?>