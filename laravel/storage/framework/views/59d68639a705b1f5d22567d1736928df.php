<?php $__env->startSection('css'); ?>
<!-- third party css -->
<link href="<?php echo e(asset('assets/libs/admin-resources/admin-resources.min.css')); ?>" rel="stylesheet" type="text/css" />
<!-- third party css end -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Start Content-->
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Olá, <?php echo e(auth()->user()->name); ?></h4>
                <p>Seja bem-vindo ao ambiente Intranet da Teksea. Você está em ambiente restrito, no qual terá acesso a documentos internos.</p>
            </div>
        </div>
    </div>
    <!-- end page title -->




    

</div> <!-- container -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<!-- third party js -->
<script src="<?php echo e(asset('assets/libs/apexcharts/apexcharts.min.js')); ?>"></script>
<script src="https://apexcharts.com/samples/assets/ohlc.js"></script>
<!-- third party js ends -->

<!-- demo app -->
<script src="<?php echo e(asset('assets/js/pages/crm-dashboard.init.js')); ?>"></script>
<!-- end demo js-->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.vertical', ["page_title"=> "Dashboard"], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/user/dashboard.blade.php ENDPATH**/ ?>