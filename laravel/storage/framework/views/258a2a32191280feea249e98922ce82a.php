<?php $__env->startSection('content'); ?>	

<main class="container my-5">
    <h2 class="text-teal mb-4">Galeria de Fotos</h2>

    <div class="row g-4">
        <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4">
            <a href="<?php echo e(route('galerias.show', $gallery->id)); ?>" class="text-decoration-none">
                <div class="card">
                    <?php if($gallery->images->isNotEmpty()): ?>
                        <img src="<?php echo e(asset('storage/' . $gallery->images->first()->image_path)); ?>" class="card-img-top">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/no-image.jpg')); ?>" class="card-img-top">
                    <?php endif; ?>
                    <div class="card-body text-center">
                        <strong><?php echo e($gallery->title); ?></strong>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/galerias.blade.php ENDPATH**/ ?>