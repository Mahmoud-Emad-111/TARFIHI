@extends('admin.layouts.master')

@push('css')

@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("admin.dashboard"),
        ]
    ], 'active' => __("Conversation")])
@endsection

@section('content')

<div class="custom-card support-card mt-10">
    <div class="row" style="width:100%">
        <div class="col-md-12">
            {{-- <div class="support-card-wrapper chat-wrapper"> --}}
                <div class="card-header">
                    <div class="card-header-user-area">
                        <img class="avatar" src="{{ get_image(@$chatBox->creator->image,'user-profile') }}" alt="client">
                        <div class="card-header-user-content">
                            <h6 class="title">{{ $chatBox->creator->fullname }}</h6>
                            <span class="sub-title badge badge--success">{{ __('Verified') }}</span>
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
                                <input type="file" name="image" id="data">
                                <label for="data"><i class="fa fa-paperclip"></i></label>
                            </span>
                            <div class="chatbox-message-part">
                                <input class="publisher-input" type="text" name="message" placeholder="{{ __('Write something....') }}">
                            </div>
                            <div class="chatbox-send-part">
                                <button type="button" class="chat-submit-btn"><i class="lab la-telegram-plane"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            {{-- </div> --}}
        </div>
    </div>

</div>

@endsection

@push('script')
@if (isset($chatBox) && isset($chatBox->id))
    @if ($basic_settings->broadcast_config != null && $basic_settings->broadcast_config->method == "pusher")
        <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
        <script>
            var primaryKey = "{{ $basic_settings->broadcast_config->primary_key ?? '' }}";
            var cluster = "{{ $basic_settings->broadcast_config->cluster ?? "" }}";
            var userProfile = "{{ get_image(auth()->user()->userImage,'user-profile') }}";
            var pusher = new Pusher(primaryKey, { cluster: cluster });
            var token = "{{ $chatBox->id ?? "" }}";
            var URL = "{{ setRoute('admin.conversation.message.send') ?? "" }}";
            var fileUploadUrl = "{{ setRoute('admin.conversation.file.upload') }}";
            var conversationFilePath = "{{ files_asset_path('conversation') }}";
            var channel = pusher.subscribe('support.conversation.' + token);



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

