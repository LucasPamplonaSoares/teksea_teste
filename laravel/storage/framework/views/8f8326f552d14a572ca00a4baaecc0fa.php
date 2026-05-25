<?php $__env->startSection('content'); ?>	
<main class="container my-5">
    <h2 class="text-teal mb-4">Lista de Comunicados</h2>

    <div class="row g-4">
        <?php $__currentLoopData = $avisos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aviso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4">
            <div class="card h-100">
                <a href="<?php echo e(route('comunicados.show', $aviso->slug)); ?>">
                    <img src="<?php echo e(asset('storage/' . $aviso->cover_image)); ?>" class="card-img-top">
                </a>
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($aviso->title); ?></h5>
                    <p class="card-text"><?php echo e($aviso->user->name ?? '—'); ?> | <?php echo e($aviso->date->format('d/m/Y')); ?></p>
                    <a href="<?php echo e(route('comunicados.show', $aviso->slug)); ?>" class="btn btn-teal">Ver mais</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/comunicados.blade.php ENDPATH**/ ?>