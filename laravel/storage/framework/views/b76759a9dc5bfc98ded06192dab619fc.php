<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .login-container .logo {
            display: block;
            margin: 0 auto 20px;
        }
        .invalid-feedback {
            display: block;
            color: red;
            font-size: 0.875em;
        }
        .btn {
            background-color: #006161;
            color: #fff;
        }
        .btn:hover {
            background-color: #006161;
            color: #fff;
        }
        .input-group .input-group-text {
            background-color: #e9ecef;
            border-radius: 0.375rem 0 0 0.375rem;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Logo da Empresa -->
        <img src="<?php echo e(asset('assets/images/logo.svg')); ?>" alt="Logo da Empresa" class="logo img-fluid">

        <!-- Formulário de Login -->
        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <div class="msg text-center mb-4">Insira seus dados abaixo:</div>

            <!-- Campo de E-mail -->
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="material-icons">person</i>
                </span>
                <input id="email" type="email" class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email" value="<?php echo e(old('email')); ?>" placeholder="E-mail" required autofocus>
                <?php if($errors->has('email')): ?>
                    <div class="invalid-feedback">
                        <strong><?php echo e($errors->first('email')); ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Campo de Senha -->
            <div class="input-group mb-3">
                
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="material-icons">lock</i>
                    </span>
                    <input type="password" class="form-control<?php echo e($errors->has('password') ? ' is-invalid' : ''); ?>" name="password" placeholder="Senha" required>
                    <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                        <i class="material-icons" id="toggleIcon">visibility</i>
                    </span>
                </div>
                <?php if($errors->has('password')): ?>
                    <div class="invalid-feedback">
                        <strong><?php echo e($errors->first('password')); ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Botão de Login -->
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-block w-100" type="submit">ACESSAR</button>
                </div>
            </div>
        </form>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
    <!-- Bootstrap JS (incluindo Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/auth/login.blade.php ENDPATH**/ ?>