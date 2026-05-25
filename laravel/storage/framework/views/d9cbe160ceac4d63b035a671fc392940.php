<?php $__env->startSection('content'); ?>	

<main class="container my-5">
    <h2 class="text-teal mb-4">Álbum: <?php echo e($gallery->title); ?></h2>

    <div class="row g-3">
        <!-- Repita para todas as fotos -->
        <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-3 col-lg-2">
            <img src="<?php echo e(asset('storage/' . $img->image_path)); ?>" class="img-fluid gallery-thumb" data-bs-toggle="modal" data-bs-target="#modal<?php echo e($loop->index); ?>">
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</main>

<!-- Modal 1 -->
<?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="modal fade" id="modal<?php echo e($loop->index); ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <img src="<?php echo e(asset('storage/' . $img->image_path)); ?>" class="img-fluid" alt="Zoom">
    </div>
  </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/galeria.blade.php ENDPATH**/ ?>