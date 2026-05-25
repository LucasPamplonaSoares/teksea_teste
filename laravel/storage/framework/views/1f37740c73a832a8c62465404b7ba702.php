<!-- ========== Left Sidebar Start ========== -->
<div class="left-side-menu">

    <div class="h-100" data-simplebar>

        <!-- User box -->
        <div class="user-box text-center">
            <img src="<?php echo e(asset('assets/images/users/user-9.jpg')); ?>" alt="user-img" title="Mat Helme" class="rounded-circle avatar-md">
            <div class="dropdown">
                <a href="javascript: void(0);" class="text-dark dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown">James Kennedy</a>
                <div class="dropdown-menu user-pro-dropdown">

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-user me-1"></i>
                        <span>My Account</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-settings me-1"></i>
                        <span>Settings</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-lock me-1"></i>
                        <span>Lock Screen</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-log-out me-1"></i>
                        <span>Logout</span>
                    </a>

                </div>
            </div>
            <p class="text-muted">Admin Head</p>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <ul id="side-menu">
                <li>
                    <a href="<?php echo e(route('dashboard')); ?>">
                        <i data-feather="airplay"></i>
                        <span> Dashboard </span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('sectors.index')); ?>">
                        <i data-feather="grid"></i>
                        <span> Setores </span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('documents.index')); ?>">
                        <i data-feather="file"></i>
                        <span> Documentos </span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('events.index')); ?>">
                        <i data-feather="calendar"></i>
                        <span> Eventos </span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('extensions.index')); ?>">
                        <i data-feather="phone"></i>
                        <span> Ramais </span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('gallery.index')); ?>">
                        <i data-feather="image"></i>
                        <span> Galeria de Imagens </span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('blog.index')); ?>">
                        <i data-feather="file-text"></i>
                        <span> News </span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('warnings.index')); ?>">
                        <i data-feather="alert-triangle"></i>
                        <span> Avisos </span>
                    </a>
                </li>
                
                <li>
                    <a href="<?php echo e(route('users.index')); ?>">
                        <i data-feather="user-check"></i>
                        <span> Usuários </span>
                    </a>
                </li>

            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>
<!-- Left Sidebar End --><?php /**PATH /home/tekseane/public_html/intranet.teksea.net/laravel/resources/views/backend/layouts/shared/left-sidebar.blade.php ENDPATH**/ ?>