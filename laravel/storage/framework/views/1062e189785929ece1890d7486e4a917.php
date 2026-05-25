<?php $__env->startComponent('mail::message'); ?>
# Olá, <?php echo e($user->name); ?>


Seu acesso à Intranet Teksea foi criado com sucesso!

**Login:** <?php echo e($user->email); ?>  
**Senha:** <?php echo e($password); ?>


<?php $__env->startComponent('mail::button', ['url' => url('/')]); ?>
Acessar Intranet
<?php echo $__env->renderComponent(); ?>

Você poderá alterar sua senha após o primeiro acesso.

Obrigado,  
Equipe Teksea
<?php echo $__env->renderComponent(); ?>
<?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/emails/usuario/criado.blade.php ENDPATH**/ ?>