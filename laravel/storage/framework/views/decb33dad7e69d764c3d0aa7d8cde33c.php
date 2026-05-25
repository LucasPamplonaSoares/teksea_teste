<!DOCTYPE html>
<html lang="pt_BR">

<head>
    <?php echo $__env->make('manager.layouts.shared/title-meta', ['title' => $page_title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('manager.layouts.shared/head-css', ["mode" => $mode ?? '', "demo" => $demo ?? ''], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</head>


<body class="loading" data-layout='{"mode": "<?php echo e($theme ?? "light"); ?>", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "<?php echo e($theme ?? "dark"); ?>", "size": "default", "showuser": false}, "topbar": {"color": "light"}, "showRightSidebarOnPageLoad": false}' <?php echo $__env->yieldContent('body-extra'); ?>>
    <!-- Begin page -->
    <div id="wrapper">
        <?php echo $__env->make('manager.layouts.shared/topbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo $__env->make('manager.layouts.shared/left-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
            <!-- content -->

            <?php echo $__env->make('manager.layouts.shared/footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <?php echo $__env->make('manager.layouts.shared/right-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('manager.layouts.shared/footer-script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/manager/layouts/vertical.blade.php ENDPATH**/ ?>