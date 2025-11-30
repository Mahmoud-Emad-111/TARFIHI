@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("Dashboard")])
@endsection

@push('css')
    <style>
        .chatbox-message-part{
            position: relative;
        }
        #file-preview{
            position: absolute;
            bottom: 4em;
        }
        .card-header-user-area-user {
          display: -webkit-box;
          display: -ms-flexbox;
          display: flex;
          -webkit-box-align: center;
              -ms-flex-align: center;
                  align-items: center;
        }
        .card-header-user-area-user .avatar {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          -webkit-box-shadow: 0px 5px 8px 5px rgba(33, 33, 33, 0.2);
                  box-shadow: 0px 5px 8px 5px rgba(33, 33, 33, 0.2);
          vertical-align: bottom;
          border: 3px solid #ffffff;
        }
        .card-header-user-area-user .card-header-user-content {
          padding-left: 15px;
        }
        .card-header-user-area-user .card-header-user-content .sub-title {
          font-size: 12px;
          font-weight: 500;
        }


    </style>
@endpush

@section('content')


    <div class="custom-card support-card mt-10">
        <div class="chat-user-wrapper">
            <div class="chat-cross-btn">
                <i class="las la-times"></i>
            </div>
            <form class="header-search-wrapper">
                <div class="position-relative">
                    <input id="search-box" class="form-control" type="text" placeholder="Search Here..." aria-label="Search">
                    <span class="las la-search"></span>
                </div>
            </form>

            <div id="search-results" class="d-none"></div>

            @foreach ($chatBoxUsers ?? [] as $item)
                @php
                    // $otherUser = ($item->property->user->id == auth()->user()->id) ? $item->property->user->id : $item->creator_id;

                    if($item->creator_type == "user" && $item->creator_id == auth()->id()) {
                        $user = $item->property->user ?? $item->property->admin;

                    }else {
                        $user = $item->creator;
                    }

                @endphp


                    <div class="card-header-user-area" id="user-area">
                        <img class="avatar" src="{{ get_image($user->image, 'user-profile') }}" alt="client">
                        {{-- <img class="avatar" src="" alt="client"> --}}
                        <div class="card-header-user-content">
                            <h6 class="title">
                                <a href="{{ route('user.conversation.page.user', encrypt($item->id)) }}">
                                    {{-- {{ $otherUser->user->fullName }} --}}
                                    <h5>{{ $user->firstname }} {{ $user->lastname }} </h5>
                                    <p>{{ $item->property->title }}</p>

                                </a>
                            </h6>
                            <h7>
                                {{-- {{ $item->property->title }} --}}
                                <span class="sub-title badge badge--success">Verified</span>
                            </h7>
                        </div>
                    </div>

            @endforeach


        </div>

        @php
            if($chatBox->creator_type == "user" && $chatBox->creator_id == auth()->id()) {
                $user = $chatBox->property->user ?? $chatBox->property->admin;

            }else {
                $user = $chatBox->creator;
            }
        @endphp

        <div class="support-card-wrapper chat-wrapper">
            <div class="card-header">
                <div class="card-header-user-area-user">
                    <img class="avatar" src="{{ get_image(@$user->image,'user-profile') }}" alt="client">

                    <div class="card-header-user-content">
                        <h6 class="title">{{ @$user->fullname }}</h6>
                        <span class="sub-title badge badge--success">Verified</span> {{-- {{ @$chatBox->user->fullname }  --}}
                    </div>
                </div>
                <div class="info-btn">
                    <i class="las la-info-circle"></i>
                </div>
            </div>
            <div class="support-chat-area">
                <div class="chat-container messages">
                    <ul>
                        @foreach ($chatBox->conversation ?? [] as $item)
                            <li class="media media-chat @if ($item->sender == auth()->user()->id) media-chat-reverse sent @else replies @endif">
                                <img class="avatar" src="{{ $item->senderImage }}" alt="Profile">
                                <div class="media-body">
                                    @if ($item->message != null)
                                        <p>{{ $item->message }}</p>
                                    @endif
                                    @if ($item->conversationsAttachments != null)
                                        @foreach ($item->conversationsAttachments as $file)
                                            @php
                                                $file_type = is_object($file->attachment_info) ? explode("/", $file->attachment_info->type)[0] : null;
                                            @endphp
                                            @if ($file_type == "image")
                                                <img src="{{ get_image($file->attachment, 'conversation') }}" style="float: right" alt="{{ $item->file_path }}" width="240">
                                            @else
                                                <div class="file-attach">
                                                    <div class="icon-area">
                                                        <div class="content">
                                                            @if (is_object($file->attachment_info))
                                                                <h6 class="title">{{ $file->attachment_info->original_name }}</h6>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <a href="{{ setRoute('file.download', ['conversation', $file->attachment]) }}" class="download-btn"><i class="las la-cloud-download-alt"></i></a>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <form class="chat-form message-input">
                    <div class="publisher">
                        <span class="publisher-btn file-group">
                            <input type="file" id="fileUpload" accept=".jpg,.jpeg,.png,.pdf,.doc,.xls,.xlsx">
                            <label for="fileUpload"><i class="fa fa-paperclip"></i></label>
                        </span>
                        <div class="chatbox-message-part">
                            <div id="file-preview"></div>
                            <input class="publisher-input" type="text" name="message" placeholder="Write something....">
                        </div>
                        <div class="chatbox-send-part">
                            <button type="button" class="chat-submit-btn"><i class="lab la-telegram-plane"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>


@endsection


@push('script')

{{-- <script>
    if (!sessionStorage.getItem('reloaded')) {
        sessionStorage.setItem('reloaded', true); // Set a flag to indicate the reload
        location.reload(); // Reload the page
        alert("Page is reloaded");
    }
</script> --}}

<script>
     $(document).ready(function() {
        $('#search-box').on('input', function() {
            var query = $(this).val().trim();

            if (query.length > 0) {
                $.ajax({
                    url: "{{ route('user.conversation.search') }}",
                    type: "GET",
                    data: { query: query },
                    success: function(data) {
                        if (data.trim() !== '') {
                            $('#search-results').html(data).removeClass('d-none');
                            $('.chat-user-wrapper > .card-header-user-area').addClass('d-none'); // Hide existing users
                        } else {
                            $('#search-results').addClass('d-none').empty();
                            $('.chat-user-wrapper > .card-header-user-area').removeClass('d-none');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error:', error);
                    }
                });
            } else {
                $('#search-results').addClass('d-none').empty();
                $('.chat-user-wrapper > .card-header-user-area').removeClass('d-none');
            }
        });
    });


</script>


@if (isset($chatBox) && isset($chatBox->id))
    @if ($basic_settings->broadcast_config != null && $basic_settings->broadcast_config->method == "pusher")
        <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
        <script>
            var primaryKey = "{{ $basic_settings->broadcast_config->primary_key ?? '' }}";
            var cluster = "{{ $basic_settings->broadcast_config->cluster ?? "" }}";
            var userProfile = "{{ get_image(auth()->user()->userImage,'user-profile') }}";
            var pusher = new Pusher(primaryKey, { cluster: cluster });
            var token = "{{ $chatBox->id ?? "" }}";
            var URL = "{{ setRoute('user.conversation.message.send') ?? "" }}";
            var fileUploadUrl = "{{ setRoute('user.conversation.file.upload') }}";
            var conversationFilePath = "{{ files_asset_path('conversation') }}";
            var channel = pusher.subscribe('support.conversation.' + token);

            console.log("token", token);

            channel.bind('conversation', function(data) {
                data = JSON.stringify(data);
                data = JSON.parse(data);

                var addClass = "";
                if (data.conversation.sender == {{ auth()->user()->id }}) {
                    addClass = "media-chat-reverse";
                }

                var imageFiles = '';
                var otherFiles = '';
                if (data.attachments.length > 0) {
                    $.each(data.attachments, function(index, item) {
                        if (item.attachment_info.type.split("/").shift() == "image") {
                            imageFiles += `
                                <div class="image-attach">
                                    <img src="${conversationFilePath}/${item.attachment}" alt="image" width="320">
                                </div>
                            `;
                        } else {
                            otherFiles += `
                                <div class="file-attach">
                                    <div class="icon-area">
                                        <div class="content">
                                            <h6 class="title">${item.attachment}</h6>
                                        </div>
                                    </div>
                                    <a href="${FileDownloadBaseURL}/${item.attachment}" class="download-btn"><i class="las la-cloud-download-alt"></i></a>
                                </div>
                            `;
                        }
                    });
                }

                var chatBlock = `
                    <li class="media media-chat ${addClass} replies">
                        <img class="avatar" src="${data.senderImage}" alt="user">
                        <div class="media-body">
                            ${data.conversation.message !== null ? `<p>${data.conversation.message}</p>` : ''}
                            <div class="image-attach-wrapper" ${imageFiles.length > 0 ? `style="min-height:30px"` : ""}>
                                ${imageFiles}
                            </div>
                            ${otherFiles}
                        </div>
                    </li>
                `;

                $(".support-chat-area .messages ul").append(chatBlock);
            });


            $(document).on("click", ".chat-submit-btn", function(e) {
                e.preventDefault();
                $(this).closest('form').submit();
            });

            $('form.chat-form').on('submit', function(e) {
                e.preventDefault();
                var CSRF = "{{ csrf_token() }}";
                var inputValue = $(".publisher-input").val();
                var fileInput = $("#fileUpload")[0];
                if (fileInput && fileInput.files && fileInput.files[0]) {
                    var formData = new FormData();
                    formData.append('_token', CSRF);
                    formData.append('file', fileInput.files[0]);
                    $.ajax({
                        url: fileUploadUrl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            sendMessage(inputValue, response.data);
                        },
                        error: function(response) {
                            handleError(response);
                        }
                    });
                } else {
                    sendMessage(inputValue, null);
                }
            });

            function sendMessage(message, fileData) {
                var data = {
                    _token: "{{ csrf_token() }}",
                    chatBox: token,
                    message: message,
                    file: fileData,
                };
                $.post(URL, data, function(response) {
                    $(".publisher-input").val("");
                    $("#file-preview").html("");
                    $("#fileUpload").val("");
                }).fail(function(response) {
                    handleError(response);
                });
            }

            function handleError(response) {
                var responseObj = JSON.parse(response.responseText);
                // alert(responseObj.message.error);
            }

            $('#fileUpload').on('change', function (e) {
                var fileInput = e.target;
                var file = fileInput.files[0];
                if (file) {
                    // Check if the file is an image
                    if (file.type.match('image.*')) {
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            $('#file-preview').html(`<div class="preview"><img src="${e.target.result}" alt="File Preview" class="previewImage" width="220"></div>`);
                        };
                        reader.readAsDataURL(file);
                    } else {
                        // For non-image files, just display the file name
                        $('#file-preview').html(`<div class="preview"><p>${file.name}</p></div>`);
                    }
                }
            });


        </script>
    @endif
@endif

@endpush
