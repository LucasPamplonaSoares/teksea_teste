<?php $__env->startSection('content'); ?>	

<main class="container my-5">
    <div class="card">
        <img src="<?php echo e(asset('storage/' . $post->cover_image)); ?>" class="card-img-top" alt="Notícia completa">
        <div class="card-body">
            <h2 class="card-title text-teal"><?php echo e($post->title); ?></h2>
            <p class="text-muted">Publicado por <strong><?php echo e($post->user->name ?? '-'); ?></strong> <?php echo e($post->published_at ? $post->published_at->format('d/m/Y H:i') : '-'); ?></p>
            <hr>
            <?php echo $post->content; ?>

        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/noticia.blade.php ENDPATH**/ ?>