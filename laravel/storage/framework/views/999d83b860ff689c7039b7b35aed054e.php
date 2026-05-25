<li>
    <a href="<?php echo e(route('setor', $sector->id)); ?>">
        <i data-feather="folder"></i>
        <span> <?php echo e($sector->name); ?> </span>
    </a>

    <?php if($sector->children->count()): ?>
        <ul class="ms-3">
            <?php $__currentLoopData = $sector->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('user.components.sector-item', ['sector' => $child], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
</li>
<?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/user/components/sector-item.blade.php ENDPATH**/ ?>