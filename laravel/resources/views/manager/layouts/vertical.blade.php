<!DOCTYPE html>
<html lang="pt_BR">

<head>
    @include('manager.layouts.shared/title-meta', ['title' => $page_title])

    @include('manager.layouts.shared/head-css', ["mode" => $mode ?? '', "demo" => $demo ?? ''])

</head>


<body class="loading" data-layout='{"mode": "{{$theme ?? "light" }}", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "{{$theme ?? "dark" }}", "size": "default", "showuser": false}, "topbar": {"color": "light"}, "showRightSidebarOnPageLoad": false}' @yield('body-extra')>
    <!-- Begin page -->
    <div id="wrapper">
        @include('manager.layouts.shared/topbar')

        @include('manager.layouts.shared/left-sidebar')

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                @yield('content')
            </div>
            <!-- content -->

            @include('manager.layouts.shared/footer')

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    @include('manager.layouts.shared/right-sidebar')

    @include('manager.layouts.shared/footer-script')

</body>

</html>