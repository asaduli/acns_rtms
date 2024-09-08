@include('layouts.default.header')
<body id="addFullMenuClass" class="page-header-fixed page-content-white page-sidebar-closed-hide-logo page-sidebar-fixed">
    <div class="page-wrapper">
        @include('layouts.default.topNavbar')
        <div class="clearfix"> </div>
        <div class="page-container">
            @include('layouts.default.sidebar')
            <div class="page-content-wrapper">
                @if($controllerName == 'dashboard')
                <div class="page-content dashboard-content">
                    @else
                    <div class="page-content">
                        @endif
                        @yield('data_count')
                        <div class="clearfix"></div>
                    </div>
                </div>
                <a href="javascript:;" class="page-quick-sidebar-toggler">
                    <i class="icon-login"></i>
                </a>

            </div>
            @include('layouts.default.footer')
        </div>

        <div class="quick-nav-overlay"></div>
         @include('layouts.default.footerScript')

        <script type="text/javascript">
            <?php
            $routeName = strtolower(Route::getFacadeRoot()->current()->uri());
            ?>

            // sidebar overlay script
            function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
            }
            // sidebar overlay
            $(function () {

            //sidebar overlay
                @if ($routeName == 'dynamicsearch')
                    document.getElementById("mySidenav").style.width = "300px";
                @endif

                $(document).on("click", "#showDynamicNav", function () {
                    document.getElementById("mySidenav").style.width = "300px";
                });
            //End sidebar overlay

            $(document).on("click", "#fullMenu", function () {
                var fullMenu = $("#fullMenu").attr("data-fullMenu");
                if (fullMenu == '1') {
                    console.log('hello1');
                    localStorage.setItem('fullMenu', fullMenu);
                    $("#fullMenu").attr("data-fullMenu", "2");
                    $("#addFullMenuClass").addClass("page-sidebar-closed");
                    $("#addsidebarFullMenu").addClass("page-sidebar-menu-closed");
                    $("#fullMenu").html('<i class="fa fa-list" aria-hidden="true"></i>');
                    $("#fullMenu").parent().attr('title', "Screen With Full Menu" );
                   // $('.page-footer .page-footer-inner').removeClass('margin-left-235');
                    //$('.page-footer .page-footer-inner').addClass('margin-left-40');
                } else {
                    console.log('hello2');
                    localStorage.removeItem('fullMenu');
                    $("#fullMenu").attr("data-fullMenu", "1");
                    $("#addFullMenuClass").removeClass("page-sidebar-closed");
                    $("#addsidebarFullMenu").removeClass("page-sidebar-menu-closed");
                    $("#fullMenu").html('<i class="fa fa-arrows-alt" aria-hidden="true"></i>');
                    $('#fullMenu').parent().attr('title', "Full Screen" );
                    //$('.page-footer .page-footer-inner').removeClass('margin-left-40');
                    //$('.page-footer .page-footer-inner').addClass('margin-left-235');

                }
            });


            if (localStorage.getItem('fullMenu') == '1') {
                $("#fullMenu").attr("data-fullMenu", "2");
                $("#addFullMenuClass").addClass("page-sidebar-closed");
                $("#addsidebarFullMenu").addClass("page-sidebar-menu-closed");
                $("#fullMenu").html('<i class="fa fa-list" aria-hidden="true"></i>');
                $("#fullMenu").parent().attr('title', "Screen With Full Menu" );
                //$('.page-footer .page-footer-inner').removeClass('margin-left-235');
               // $('.page-footer .page-footer-inner').addClass('margin-left-40');
            } else {
                $("#fullMenu").attr("data-fullMenu", "1");
                $("#addFullMenuClass").removeClass("page-sidebar-closed");
                $("#addsidebarFullMenu").removeClass("page-sidebar-menu-closed");
                $("#fullMenu").html('<i class="fa fa-arrows-alt" aria-hidden="true"></i>');
                $('#fullMenu').parent().attr('title', "Full Screen" );
                //$('.page-footer .page-footer-inner').removeClass('margin-left-40');
                //$('.page-footer .page-footer-inner').addClass('margin-left-235');
            }

            });
        </script>

</body>
</html>
