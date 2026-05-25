<!-- Topbar Start -->
<div class="navbar-custom">
    <div class="container-fluid">
        <ul class="list-unstyled topnav-menu float-end mb-0">

            

            <li class="dropdown d-none d-lg-inline-block">
                <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-toggle="fullscreen" href="#">
                    <i class="fe-maximize noti-icon"></i>
                </a>
            </li>

           

            <!--
            <li class="dropdown notification-list topbar-dropdown">
                <a class="nav-link dropdown-toggle waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="fe-bell noti-icon"></i>
                    <span class="badge bg-danger rounded-circle noti-icon-badge">9</span>
                </a>
                
            </li>-->

            <li class="dropdown notification-list topbar-dropdown">
                <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <img src="<?php echo e(asset('storage/' . auth()->user()->image )); ?>" alt="user-image" class="rounded-circle">
                    <span class="pro-user-name ms-1">
                        <?php echo e(auth()->user()->name); ?> <i class="mdi mdi-chevron-down"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                    <!-- item-->
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome !</h6>
                    </div>

                    <!-- item-->
                    <a href="<?php echo e(route('users.edit', auth()->user()->id)); ?>" class="dropdown-item notify-item">
                        <i class="fe-user"></i>
                        <span>Minha Conta</span>
                    </a>

                    <!-- item-->
                    <a href="#" class="dropdown-item notify-item">
                        <i class="fe-settings"></i>
                        <span>Configurações</span>
                    </a>

                   

                    <div class="dropdown-divider"></div>

                    <!-- item-->
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <a href="javascript:void(0);" class="dropdown-item notify-item" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                            <i class="fe-log-out"></i>
                            <span>Logout</span>
                        </a>
                    </form>

                </div>
            </li>


        </ul>

        <!-- LOGO -->
        <div class="logo-box">
            <a href="<?php echo e(route('dashboard')); ?>" class="logo logo-dark text-center">
                <span class="logo-sm">
                    <img src="<?php echo e(asset('assets/images/logo-sm.png')); ?>" alt="" height="22">
                    <!-- <span class="logo-lg-text-light">UBold</span> -->
                </span>
                <span class="logo-lg">
                    <img src="<?php echo e(asset('assets/images/logo-dark.png')); ?>" alt="" height="50">
                    <!-- <span class="logo-lg-text-light">U</span> -->
                </span>
            </a>

            <a href="<?php echo e(route('dashboard')); ?>" class="logo logo-light text-center">
                <span class="logo-sm">
                    <img src="<?php echo e(asset('assets/images/logo-sm.png')); ?>" alt="" height="22">
                </span>
                <span class="logo-lg">
                    <img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="" height="35">
                </span>
            </a>
        </div>

        <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
            <li>
                <button class="button-menu-mobile waves-effect waves-light">
                    <i class="fe-menu"></i>
                </button>
            </li>

            <li>
                <!-- Mobile menu toggle (Horizontal Layout)-->
                <a class="navbar-toggle nav-link" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
                <!-- End mobile menu toggle-->
            </li>

            
        </ul>
        <div class="clearfix"></div>
    </div>
</div>
<!-- end Topbar --><?php /**PATH C:\xampp2\htdocs\teksea-intranet\resources\views/backend/layouts/shared/topbar.blade.php ENDPATH**/ ?>