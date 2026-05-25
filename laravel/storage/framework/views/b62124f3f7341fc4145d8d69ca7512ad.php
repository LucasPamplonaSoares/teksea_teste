<?php $__env->startSection('content'); ?>	

<main class="container my-5">
  <h2 class="text-teal mb-4">Lista de Ramais</h2>

<?php $__currentLoopData = $ramais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectorName => $setorRamais): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <section class="mb-5">
        <h5 class="text-teal">
            📁 <?php echo e($sectorName); ?>

        </h5>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 70%">Nome</th>
                    <th style="width: 30%">Ramal</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $setorRamais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ramal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($ramal->contact); ?></td>
                        <td><?php echo e($ramal->number); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>




</main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/ramais.blade.php ENDPATH**/ ?>