<?php $__env->startSection('content'); ?>	

<main class="container my-5">
    <div class="card">
        <img src="<?php echo e(asset('storage/' . $aviso->cover_image)); ?>" class="card-img-top" alt="Imagem do Comunicado">
        <div class="card-body">
            <h2 class="card-title text-teal"><?php echo e($aviso->title); ?></h2>
            <p class="text-muted">Publicado por <strong><?php echo e($aviso->user->name ?? '—'); ?></strong> <?php echo e($aviso->date->format('d/m/Y')); ?></p>
            <hr>
            <?php echo $aviso->description; ?>

        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/comunicado.blade.php ENDPATH**/ ?>