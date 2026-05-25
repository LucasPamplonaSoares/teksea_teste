<!DOCTYPE html>
<html lang="pt_BR">

<head>
    @include('user.layouts.shared/title-meta', ['title' => $page_title])

    @include('user.layouts.shared/head-css', ["mode" => $mode ?? '', "demo" => $demo ?? ''])

</head>


<body class="loading" data-layout='{"mode": "{{$theme ?? "light" }}", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "{{$theme ?? "dark" }}", "size": "default", "showuser": false}, "topbar": {"color": "light"}, "showRightSidebarOnPageLoad": false}' @yield('body-extra')>
    <!-- Begin page -->
    <div id="wrapper">
        @include('user.layouts.shared/topbar')

        @include('user.layouts.shared/left-sidebar')

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                @yield('content')
            </div>
            <!-- content -->

            @include('user.layouts.shared/footer')

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    @include('user.layouts.shared/right-sidebar')

    @include('user.layouts.shared/footer-script')

</body>

</html>