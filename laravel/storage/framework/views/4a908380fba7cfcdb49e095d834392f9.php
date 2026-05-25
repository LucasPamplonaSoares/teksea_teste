<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TekSea Intranet</title>
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.png')); ?>">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('intranet/style.css')); ?>">

    
    

</head>
<body>

<!-- HEADER -->
<header class="bg-teal py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="<?php echo e(route('index')); ?>">
            <img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="" height="35">
        </a>
        <nav class="nav text-white">
            <a class="nav-link text-white" href="<?php echo e(route('index')); ?>">início</a>
            <a class="nav-link text-white" href="<?php echo e(route('galerias')); ?>">galerias</a>
            <a class="nav-link text-white" href="<?php echo e(route('ramais')); ?>">ramais</a>
            <a class="nav-link text-white" href="<?php echo e(route('comunicados')); ?>">comunicados</a>
            <a class="nav-link text-white" href="<?php echo e(route('index')); ?>">canal de apoio </a>
            <a class="nav-link text-white" href="<?php echo e(route('noticias')); ?>">notícias</a>
            <a class="nav-link text-white" href="<?php echo e(route('index')); ?>">compliance </a>
        </nav>
        <a href="<?php echo e(route('login')); ?>">
            <div class="user-icon text-white">
                <i class="bi bi-person"></i>
            </div>
        </a>
    </div>
</header>

<?php echo $__env->yieldContent('content'); ?>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
        function onScrollFadeUp() {
            const elements = document.querySelectorAll('.fade-up:not(.show)');
            let delay = 0;

            elements.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top <= window.innerHeight * 0.85) {
                    el.style.transitionDelay = `${delay}s`;
                    el.classList.add('show');
                    delay += 0.2; // cada elemento seguinte atrasa 0.1s a mais
                }
            });
        }

        document.addEventListener('DOMContentLoaded', onScrollFadeUp);
        window.addEventListener('scroll', onScrollFadeUp);
    </script>

</body>
</html>
<?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/intranet/layouts/app.blade.php ENDPATH**/ ?>