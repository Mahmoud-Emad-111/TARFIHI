<!DOCTYPE html>
<html lang="{{ get_default_language_code() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ (isset($page_title) ? __($page_title) : __("Dashboard")) }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://appdevs.cloud/cdn/fileholder/v1.0/css/fileholder-style.css" type="text/css">
    @include('partials.header-asset')

    @stack("css")
</head>
<body>


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Preloader
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
{{-- <div id="preloader"></div> --}}
{{-- @include('frontend.partials.preloader') --}}
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Preloader
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Dashboard
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="page-wrapper">

    @include('user.partials.side-nav')

    <div class="main-wrapper">
        <div class="main-body-wrapper">
            @include('user.partials.top-nav')
            <div class="body-wrapper">
                @yield('content')
            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Dashboard
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@include('partials.footer-asset')
<script src="{{ asset('frontend/js/apexcharts.js') }}"></script>
{{-- @include('admin.partials.notify') --}}
@include('user.partials.push-notification')

<script>
    var _token = "{{ csrf_token() }}";
</script>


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


@stack("script")

<script>

    function laravelCsrf() {
        return $("head meta[name=csrf-token]").attr("content");
    }
    //for popup
    function openAlertModal(URL,target,message,actionBtnText = "Remove",method = "DELETE"){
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
                                        <button type="button" class="modal-close btn btn--info rounded text-light">Close</button>
                                        <button type="submit" class="alert-submit-btn btn btn--danger btn-loading rounded text-light">${actionBtnText}</button>
                                    </div>
                                </form>
                            </div>
                        </div>`,
            },

        );
    }

    function openModalByContent(data = {
    content:"",
    animation: "mfp-move-horizontal",
    size: "medium",
    }) {
    $.magnificPopup.open({
        removalDelay: 500,
        items: {
        src: `<div class="white-popup mfp-with-anim ${data.size ?? "medium"}">${data.content}</div>`, // can be a HTML string, jQuery object, or CSS selector
        },
        callbacks: {
        beforeOpen: function() {
            this.st.mainClass = data.animation ?? "mfp-move-horizontal";
        },
        open: function() {
            var modalCloseBtn = this.contentContainer.find(".modal-close");
            $(modalCloseBtn).click(function() {
            $.magnificPopup.close();
            });
        },
        },
        midClick: true,
    });
    }

</script>





</body>
</html>
