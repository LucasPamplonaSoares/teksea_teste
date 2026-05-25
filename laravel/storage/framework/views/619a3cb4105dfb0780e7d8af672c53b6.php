<?php $__env->startSection('content'); ?>	

<main class="container my-5">
    <h4 class="mb-4">Resultados para: <span class="text-teal">"<?php echo e($query); ?>"</span></h4>

    
    <?php if($avisos->count()): ?>
    <section>
        <h5 class="mt-4">Avisos</h5>
        <ul>
            <?php $__currentLoopData = $avisos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('comunicados.show', $item->slug)); ?>"><?php echo e($item->title); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </section>
    <?php endif; ?>

    
    <?php if($blogs->count()): ?>
    <section>
        <h5 class="mt-4">Blog</h5>
        <ul>
            <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('blog.show', $item->slug)); ?>"><?php echo e($item->title); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </section>
    <?php endif; ?>

    
    <?php if($eventos->count()): ?>
    <section>
        <h5 class="mt-4">Eventos</h5>
        <ul>
            <?php $__currentLoopData = $eventos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                        <?php echo e($item->title); ?> - <?php echo e(\Carbon\Carbon::parse($item->date)->format('d/m/Y')); ?> <?php echo e(\Carbon\Carbon::parse($item->time)->format('H:i')); ?>

                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </section>
    <?php endif; ?>

    
    <?php if($ramais->count()): ?>
    <section>
        <h5 class="mt-4">Ramais</h5>
        <ul>
            <?php $__currentLoopData = $ramais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($item->contact); ?> - Ramal: <?php echo e($item->number); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </section>
    <?php endif; ?>

    
    <?php if($galerias->count()): ?>
    <section>
        <h5 class="mt-4">Galeria de Imagens</h5>
        <ul>
            <?php $__currentLoopData = $galerias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('galerias.show', $item->id)); ?>"><?php echo e($item->title); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </section>
    <?php endif; ?>

    
    <?php if(
        !$avisos->count() &&
        !$blogs->count() &&
        !$ramais->count() &&
        !$eventos->count() &&
        !$galerias->count()
    ): ?>
        <p class="mt-4">Nenhum resultado encontrado.</p>
    <?php endif; ?>
</main>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('intranet.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/busca.blade.php ENDPATH**/ ?>