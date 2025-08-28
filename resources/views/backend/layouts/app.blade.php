<!DOCTYPE html>
<html lang="en">

<head>
    <!-- META SECTION -->
    <title>{{ !empty($meta_title) ? $meta_title : '' }} - School</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="icon" href="favicon.ico" type="image/x-icon" />
    <!-- END META SECTION -->

    <!-- CSS INCLUDE -->
    <link rel="stylesheet" type="text/css" id="theme" href="{{ asset('css/theme-default.css') }}" />
    <!-- EOF CSS INCLUDE -->
    <style>
        .required {
            color: red;
        }

        .global-search {
            background: #f8f9fa;
            padding: 10px 15px;
            border-bottom: 1px solid #ddd;
        }

        .global-search form {
            display: flex;
            gap: 8px;
        }

        .global-search input {
            flex: 1;
        }
    </style>
</head>

<body>
    <!-- START PAGE CONTAINER -->
    <div class="page-container">

        <!-- START PAGE SIDEBAR -->
        @include('backend.layouts._sidebar')
        <!-- END PAGE SIDEBAR -->

        <div class="page-content">

            <!-- START X-NAVIGATION VERTICAL -->
            @include('backend.layouts._header')
            <!-- END X-NAVIGATION VERTICAL -->

            @yield('content')
        </div>
    </div>
    <!-- END PAGE CONTAINER -->

    <!-- MESSAGE BOX-->
    <div class="message-box animated fadeIn" data-sound="alert" id="mb-signout">
        <div class="mb-container">
            <div class="mb-middle">
                <div class="mb-title"><span class="fa fa-sign-out"></span> Log <strong>Out</strong> ?</div>
                <div class="mb-content">
                    <p>Are you sure you want to log out?</p>
                    <p>Press No if you want to continue work. Press Yes to logout current user.</p>
                </div>
                <div class="mb-footer">
                    <div class="pull-right">
                        <a href="{{ url('logout') }}" class="btn btn-success btn-lg">Yes</a>
                        <button class="btn btn-default btn-lg mb-control-close">No</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END MESSAGE BOX-->

    <!-- START PRELOADS -->
    <audio id="audio-alert" src="{{ asset('audio/alert.mp3') }}" preload="auto"></audio>
    <audio id="audio-fail" src="{{ asset('audio/fail.mp3') }}" preload="auto"></audio>
    <!-- END PRELOADS -->

    <!-- START SCRIPTS -->
    <script src="{{ asset('js/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('js/plugins/jquery/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap/bootstrap.min.js') }}"></script>

    <script src="{{ asset('js/plugins/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js') }}"></script>

    @yield('script')

    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/actions.js') }}"></script>

    <!-- FIX: Always rebind sidebar toggle + remove stale overlays -->
    <script>
        // This works even if content is replaced via AJAX/PJAX
        $(document).on('click', '#sidebarToggle, .x-navigation-control', function(e) {
            e.preventDefault();
            $('.page-container').toggleClass('page-navigation-toggled');
            $('.x-navigation').toggleClass('x-navigation-open');
            $('.page-overlay').remove();
        });

        $(document).ready(initSidebarToggle);
    </script>
</body>

</html>
