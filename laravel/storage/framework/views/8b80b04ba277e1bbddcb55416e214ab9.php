<?php $__env->startSection('content'); ?>	
<main class="container my-5">
    <h2 class="text-teal mb-4">Notícias Recentes</h2>

    <div class="row g-4">
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4">
            <div class="card h-100">
                <a href="<?php echo e(route('noticias.show', $blog->slug)); ?>">
                    <img src="<?php echo e(asset('storage/' . $blog->cover_image)); ?>" class="card-img-top" alt="Notícia 1">
                </a>
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($blog->title); ?></h5>
                    <p class="card-text"><?php echo e($blog->user->name ?? '-'); ?> | <?php echo e($blog->published_at ? $blog->published_at->format('d/m/Y H:i') : '-'); ?></p>
                    <a href="<?php echo e(route('noticias.show', $blog->slug)); ?>" class="btn btn-teal">Leia mais</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <!-- Adicione mais cards conforme necessário -->
    </div>
</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/noticias.blade.php ENDPATH**/ ?>