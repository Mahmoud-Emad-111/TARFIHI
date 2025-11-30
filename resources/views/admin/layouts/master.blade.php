<!DOCTYPE html>
<html lang="{{ get_default_language_code() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ (isset($page_title) ? __($page_title) : __("Admin")) }}</title>
    <!-- favicon -->
    <link rel="shortcut icon" href="{{ get_fav($basic_settings) }}" type="image/x-icon">
    <link href="//fonts.googleapis.com/css2?family=Karla:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <!-- fontawesome css link -->
	<link rel="stylesheet" href="{{ asset('backend/css/fontawesome-all.min.css') }}">
    <!-- bootstrap css link -->
    <link rel="stylesheet" href="{{ asset('backend/css/bootstrap.min.css') }}">
    <!-- line-awesome-icon css -->
    <link rel="stylesheet" href="{{ asset('backend/css/line-awesome.min.css') }}">
    <!-- animate.css -->
    <link rel="stylesheet" href="{{ asset('backend/css/animate.css') }}">
    <!-- nice select css -->
    <link rel="stylesheet" href="{{ asset('backend/css/nice-select.css') }}">
    <!-- select2 css -->
    <link rel="stylesheet" href="{{ asset('backend/css/select2.min.css') }}">
    <!-- rte css -->
    <link rel="stylesheet" href="{{ asset('backend/css/rte_theme_default.css') }}">
    <!-- Popup  -->
    <link rel="stylesheet" href="{{ asset('backend/library/popup/magnific-popup.css') }}">
    <!-- Light case   -->
    <link rel="stylesheet" href="{{ asset('backend/css/lightcase.css') }}">

    <!-- Fileholder CSS CDN -->
    <link rel="stylesheet" href="https://appdevs.cloud/cdn/fileholder/v1.0/css/fileholder-style.css" type="text/css">

    <!-- main style css link -->
    <link rel="stylesheet" href="{{ asset('backend/css/style.css') }}">

    <style>
        .fileholder-single-file-view{
            min-width: 130px;
        }

        /* Ensure body uses RTL direction when Arabic is active */
        [dir="rtl"] body, [lang="ar"] body { direction: rtl !important; }

        /* Arabic / RTL specific overrides requested */
        [dir="rtl"] body.dark-sidebar .sidebar,
        [lang="ar"] body.dark-sidebar .sidebar {
            margin-right: 40px !important;
            margin-left: 0 !important;
        }

        [dir="rtl"] .sidebar,
        [lang="ar"] .sidebar {
            right: 0 !important;
            left: auto !important;
        }

        [dir="rtl"] .header,
        [lang="ar"] .header {
            right: 0 !important;
            left: auto !important;
        }

            /* User requested: when Arabic, adjust body-wrapper padding and navbar margin */
            [dir="rtl"] .body-wrapper, [lang="ar"] .body-wrapper {
                padding-right: 280px !important;
                padding-left: 15px !important;
            }

            [dir="rtl"] .navbar-wrapper, [lang="ar"] .navbar-wrapper {
                margin-right: 265px !important;
                margin-left: 0 !important;
            }

            /* Ensure settings sidebar flips to left and uses RTL direction */
            [dir="rtl"] .settings-sidebar-area, [lang="ar"] .settings-sidebar-area {
                direction: rtl !important;
                right: auto !important;
                left: 0 !important;
            }

            [dir="rtl"] .settings-sidebar-area.active, [lang="ar"] .settings-sidebar-area.active {
                left: 0 !important;
                right: auto !important;
            }

            /* Mobile-toggle helper: apply these styles when sidebar is opened in RTL on small screens */
            @media (max-width: 1199px) {
                /* Default small-screen Arabic: navbar and body align for RTL */
                [dir="rtl"] .navbar-wrapper, [lang="ar"] .navbar-wrapper {
                    margin-left: 0 !important;
                    margin-right: 0 !important;
                }
                [dir="rtl"] .body-wrapper, [lang="ar"] .body-wrapper {
                    padding-left: 15px !important;
                    padding-right: 15px !important;
                }

                /* When the user opens the sidebar (toggled), apply the requested RTL open-state styles */
                [dir="rtl"] body.rtl-sidebar-open .header,
                [lang="ar"] body.rtl-sidebar-open .header {
                    right: auto !important;
                }

                [dir="rtl"] body.rtl-sidebar-open .sidebar,
                [lang="ar"] body.rtl-sidebar-open .sidebar {
                    left: auto !important;
                    right: 0 !important;
                    margin-right: 40px !important;
                }

                [dir="rtl"] body.rtl-sidebar-open .body-wrapper,
                [lang="ar"] body.rtl-sidebar-open .body-wrapper {
                    padding-right: 115px !important;
                    padding-left: 15px !important;
                }

                [dir="rtl"] body.rtl-sidebar-open .navbar-wrapper,
                [lang="ar"] body.rtl-sidebar-open .navbar-wrapper {
                    margin-right: 100px !important;
                    margin-left: 0 !important;
                }
            }

            /* User request: on Arabic and small screens (<1200px) shift header and sidebar left offsets */
            @media (max-width: 1199px) {
                [dir="rtl"] .header, [lang="ar"] .header {
                    left: -100px !important;
                    right: auto !important;
                }
                [dir="rtl"] .sidebar, [lang="ar"] .sidebar {
                    left: -300px !important;
                    right: auto !important;
                }
            }

            /* Responsive & toggle button RTL adjustments */
            /* Position the mini toggle button inside sidebar-logo on the opposite side */
            [dir="rtl"] .sidebar .sidebar-logo .sidebar-menu-bar,
            [lang="ar"] .sidebar .sidebar-logo .sidebar-menu-bar {
                right: 12px !important;
                left: auto !important;
            }

            /* When sidebar is active on small screens in RTL, slide from right */
            @media (max-width: 1199px) {
                [dir="rtl"] .sidebar { right: -300px !important; left: auto !important; }
                [dir="rtl"] .sidebar.active { right: 0 !important; }
                [dir="rtl"] .header.mini-sidebar { right: auto !important; left: 0 !important; }
            }

            /* Ensure mini-sidebar appears when toggled in RTL on small screens */
            @media (max-width: 1199px) {
                [dir="rtl"] .header.active, [lang="ar"] .header.active {
                    right: 0 !important;
                    left: auto !important;
                }
                [dir="rtl"] .header.mini-sidebar.active, [lang="ar"] .header.mini-sidebar.active {
                    right: 0 !important;
                    left: auto !important;
                }
            }

            /* Make sidebar-menu-bar appear reversed visually (icons/padding) */
            [dir="rtl"] .sidebar-menu-bar i,
            [lang="ar"] .sidebar-menu-bar i {
                transform: scaleX(-1);
            }
        


    </style>
    @stack('css')
</head>
<body>

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Admin
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="page-wrapper">
    <div id="body-overlay" class="body-overlay"></div>
    @include('admin.partials.right-settings')
    @include('admin.partials.side-nav-mini')
    @include('admin.partials.side-nav')
    <div class="main-wrapper">
        <div class="main-body-wrapper">
            <nav class="navbar-wrapper">
                <div class="dashboard-title-part">
                    @yield('page-title')
                    @yield('breadcrumb')
                </div>
            </nav>
            <div class="body-wrapper">
                @yield('content')
            </div>
        </div>
        @include('admin.partials.footer')
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Admin
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!-- jquery -->
<script src="{{ asset('backend/js/jquery-3.6.0.min.js') }}"></script>
<!-- bootstrap js -->
<script src="{{ asset('backend/js/bootstrap.bundle.min.js') }}"></script>
<!-- smooth scroll js -->
<script src="{{ asset('backend/js/smoothscroll.min.js') }}"></script>
<!-- easypiechart js -->
<script src="{{ asset('backend/js/jquery.easypiechart.js') }}"></script>
<!-- apexcharts js -->
<script src="{{ asset('backend/js/apexcharts.min.js') }}"></script>
<!-- chart js -->
<script src="{{ asset('backend/js/chart.js') }}"></script>
<!-- nice select js -->
<script src="{{ asset('backend/js/jquery.nice-select.js') }}"></script>
<!-- select2 js -->
<script src="{{ asset('backend/js/select2.min.js') }}"></script>
<!-- rte js -->
<script src="{{ asset('backend/js/rte.js') }}"></script>
<!-- rte plugins js -->
<script src='{{ asset('backend/js/all_plugins.js') }}'></script>
<!--  Popup -->
<script src="{{ asset('backend/library/popup/jquery.magnific-popup.js') }}"></script>
<!--  ligntcase -->
<script src="{{ asset('backend/js/lightcase.js') }}"></script>
<!--  Rich text Editor JS -->
<script src="{{ asset('backend/js/ckeditor.js') }}"></script>
<!-- main -->
<script src="{{ asset('backend/js/main.js') }}"></script>

@include('admin.partials.notify')
@include('admin.partials.auth-control')
@include('admin.partials.push-notification')

<script>
    var fileHolderAfterLoad = {};
</script>

<script src="https://appdevs.cloud/cdn/fileholder/v1.0/js/fileholder-script.js" type="module"></script>

<script type="module">
    import { fileHolderSettings } from "https://appdevs.cloud/cdn/fileholder/v1.0/js/fileholder-settings.js";
    import { previewFunctions } from "https://appdevs.cloud/cdn/fileholder/v1.0/js/fileholder-script.js";

    var inputFields = document.querySelector(".file-holder");
    fileHolderAfterLoad.previewReInit = function(inputFields){
        previewFunctions.previewReInit(inputFields)
    };

    fileHolderSettings.urls.uploadUrl = "{{ setRoute('fileholder.upload') }}";
    fileHolderSettings.urls.removeUrl = "{{ setRoute('fileholder.remove') }}";

</script>

<script>
    function fileHolderPreviewReInit(selector) {
        var inputField = document.querySelector(selector);
        fileHolderAfterLoad.previewReInit(inputField);
    }
</script>

<script>
    var _token = "{{ csrf_token() }}";
    // lightcase
    $(window).on('load', function () {
      $("a[data-rel^=lightcase]").lightcase();
    })
</script>

@stack('script')

<script>
    // Ensure RTL mobile sidebar open state toggles when language is Arabic or dir=rtl
    (function(){
        function isArabic() {
            try {
                var lang = document.documentElement.lang || document.documentElement.getAttribute('lang');
                var dir = document.documentElement.dir || document.documentElement.getAttribute('dir');
                return (lang === 'ar' || lang === 'ar-AR' || dir === 'rtl');
            } catch(e) { return false; }
        }

        $(document).on('click', '.sidebar-menu-bar', function () {
            if (!isArabic()) return;
            if (window.innerWidth <= 1199) {
                document.body.classList.toggle('rtl-sidebar-open');
            } else {
                document.body.classList.remove('rtl-sidebar-open');
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1199) {
                document.body.classList.remove('rtl-sidebar-open');
            }
        });
    })();
</script>

<script>
    function openDeleteModal(URL,target,message,actionBtnText = "{{ __('Remove') }}",method = "DELETE"){
      if(URL == "" || target == "") {
          return false;
      }

      if(message == "") {
          message = "Are you sure to delete ?";
      }
      var method = `<input type="hidden" name="_method" value="${method}">`;
      openModalByContent(
          {
              content: `<div class="card modal-alert border-0">
                          <div class="card-body">
                              <form method="POST" action="${URL}">
                                  <input type="hidden" name="_token" value="${laravelCsrf()}">
                                  ${method}
                                  <div class="head mb-3">
                                      ${message}
                                      <input type="hidden" name="target" value="${target}">
                                  </div>
                                  <div class="foot d-flex align-items-center justify-content-between">
                                      <button type="button" class="modal-close btn btn--info">{{ __("Close") }}</button>
                                      <button type="submit" class="alert-submit-btn btn btn--danger btn-loading">${actionBtnText}</button>
                                  </div>
                              </form>
                          </div>
                      </div>`,
          },

      );
    }
</script>

</body>
</html>
