@php
    $default_lang_code = language_const()::NOT_REMOVABLE;
    $system_default_lang = get_default_language_code();
    $languages_for_js_use = $languages->toJson();
@endphp
@extends('admin.layouts.master')

@push('css')

<link rel="stylesheet" href="{{ asset('backend/css/fontawesome-iconpicker.css') }}">

    <style>
        .fileholder {
            min-height: 374px !important;
        }

        .fileholder-files-view-wrp.accept-single-file .fileholder-single-file-view,.fileholder-files-view-wrp.fileholder-perview-single .fileholder-single-file-view{
            height: 330px !important;
        }
    </style>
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
    ], 'active' => __("Setup Section")])
@endsection

@section('content')
    <div class="custom-card">
        <div class="card-header">
            <h6 class="title">{{ __($page_title) }}</h6>
        </div>

        <div class="card-body">
            <form class="card-form" action="{{ setRoute('admin.setup.sections.section.update',$slug) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center mb-10-none">
                    <div class="col-xl-12 col-lg-12">
                        <div class="product-tab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    @foreach ($languages as $item)
                                        <button class="nav-link @if (get_default_language_code() == $item->code) active @endif" id="{{$item->name}}-tab" data-bs-toggle="tab" data-bs-target="#{{$item->name}}" type="button" role="tab" aria-controls="{{ $item->name }}" aria-selected="true">{{ $item->name }}</button>
                                    @endforeach

                                </div>
                            </nav>
                            <div class="tab-content" id="nav-tabContent">

                                @foreach ($languages as $item)
                                    @php
                                        $lang_code = $item->code;
                                    @endphp
                                <div class="tab-pane @if (get_default_language_code() == $item->code) fade show active @endif" id="{{ $item->name }}" role="tabpanel" aria-labelledby="english-tab">
                                    <div class="row">
                                        <div class="col-xl-12 col-lg-12">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Title")."*",
                                                    'name'      => $lang_code . "_title",
                                                    'value'     => old($lang_code . "_title",$data->value->language->$lang_code->title ?? "")
                                                ])
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Heading")."*",
                                                    'name'      => $lang_code . "_heading",
                                                    'value'     => old($lang_code . "_heading",$data->value->language->$lang_code->heading ?? "")
                                                ])
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Bottom Heading")."*",
                                                    'name'      => $lang_code . "_bottom_heading",
                                                    'value'     => old($lang_code . "_bottom_heading",$data->value->language->$lang_code->bottom_heading ?? "")
                                                ])
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Bottom Title")."*",
                                                    'name'      => $lang_code . "_bottom_title",
                                                    'value'     => old($lang_code . "_bottom_title",$data->value->language->$lang_code->bottom_title ?? "")
                                                ])
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12">
                                            <div class="form-group">
                                                @include('admin.components.form.input',[
                                                    'label'     => __("Button Name")."*",
                                                    'name'      => $lang_code . "_button_name",
                                                    'value'     => old($lang_code . "_button_name",$data->value->language->$lang_code->button_name ?? "")
                                                ])
                                            </div>
                                        </div>
                                        {{-- <div class="col-xl-6 col-lg-6">
                                            <div class="form-group">
                                                <label for="">{{ __('Button Link') }}*</label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text" id="basic-addon1">{{ url('/') }}/</span>
                                                    <input type="text" class="form--control" placeholder="{{ __('Button link') }}" name="_button_link" value="{{ old("button_link",$data->value->language->$lang_code->button_link ?? "") }}">
                                                  </div>
                                            </div>
                                        </div> --}}
                                    </div>

                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12">
                                <div class="form-group">
                                    <label for="">{{ __('Button Link') }}*</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1">{{ url('/') }}/</span>
                                        <input type="text" class="form--control" placeholder="{{ __('Button link') }}" name="button_link" value="{{ old("button_link",$data->value->button_link ?? "") }}">
                                      </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-12 col-lg-12 form-group">
                        @include('admin.components.button.form-btn',[
                            'class'         => "w-100 btn-loading",
                            'text'          => __("Submit"),
                            'permission'    => "admin.setup.sections.section.update"
                        ])
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ __("Setup Agent Items") }}</h5>
                <div class="table-btn-area">
                    @include('admin.components.link.add-default',[
                        'text'          => __("Add Item"),
                        'href'          => "#add-item",
                        'class'         => "modal-btn",
                        'permission'    => "admin.setup-sections.section.item.store",
                    ])
                </div>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("Image") }}</th>
                            <th>{{ __("Name") }}</th>
                            <th>{{ __("Title") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse (@$data->value->items ?? [] as $key => $item)

                            <tr data-item="{{ json_encode($item) }}">
                                <td><img height="50" width="50" src="{{ get_image($item->image ?? '','site-section') }}" alt=""></td>
                                <td>{{ @$item->language->$system_default_lang->name ?? @$item->language->$default_lang_code->name }}</td>
                                <td>{{ @$item->language->$system_default_lang->agent_title ?? @$item->language->$default_lang_code->agent_title }}</td>
                                <td>
                                    <button class="btn btn--base edit-modal-button"><i class="las la-pencil-alt"></i></button>
                                    <button class="btn btn--base btn--danger delete-modal-button" ><i class="las la-trash-alt"></i></button>
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 4])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

{{-- Team Item Edit Modal --}}
<div id="edit-item" class="mfp-hide large">
    <div class="modal-data">
        <div class="modal-header px-0">
            <h5 class="modal-title">{{ __("Edit Agent") }}</h5>
        </div>
        <div class="modal-form-data">
            <form class="modal-form" method="POST" action="{{ setRoute('admin.setup.sections.section.item.update',$slug) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="target" value="{{ old('target') }}">
                <div class="row mb-10-none mt-3">
                    <div class="language-tab">
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                @foreach ($languages as $item)
                                    <button class="nav-link @if (get_default_language_code() == $item->code) active @endif" id="{{$item->name}}-tab" data-bs-toggle="tab" data-bs-target="#{{$item->name}}" type="button" role="tab" aria-controls="{{ $item->name }}" aria-selected="true">{{ $item->name }}</button>
                                @endforeach

                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">

                            @foreach ($languages as $item)
                                @php
                                    $lang_code = $item->code;
                                @endphp
                                <div class="tab-pane @if (get_default_language_code() == $item->code) fade show active @endif" id="edit-modal-{{ $item->name }}" role="tabpanel" aria-labelledby="edit-modal-{{$item->name}}-tab">
                                    <div class="form-group">
                                        @include('admin.components.form.input',[
                                            'label'     => __("Name")."*",
                                            'name'      => $lang_code . "_name_edit",
                                            'value'     => old($lang_code . "_name_edit")
                                        ])
                                    </div>

                                    <div class="form-group">
                                        @include('admin.components.form.input',[
                                            'label'     => __("Title")."*",
                                            'name'      => $lang_code . "_agent_title_edit",
                                            'value'     => old($lang_code . "_agent_title_edit")
                                        ])
                                    </div>
                                    <div class="form-group">
                                        @include('admin.components.form.input',[
                                            'label'     => __("Rating")."*",
                                            'name'      => $lang_code . "_rating_edit",
                                            'value'     => old($lang_code . "_rating_edit")
                                        ])
                                    </div>
                                    <div class="form-group">
                                        @include('admin.components.form.input',[
                                            'label'     => __("Avarage Rating")."*",
                                            'name'      => $lang_code . "_average_rating_edit",
                                            'value'     => old($lang_code . "_average_rating_edit")
                                        ])
                                    </div>
                                    <div class="form-group">
                                        @include('admin.components.form.input',[
                                            'label'     => __("Review")."*",
                                            'name'      => $lang_code . "_review_edit",
                                            'value'     => old($lang_code . "_review_edit")
                                        ])
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12 form-group">
                        <div class="custom-inner-card input-field-generator" data-source="setup_section_footer_social_link_input">
                            <div class="card-inner-header">
                                <h6 class="title">{{ __("Social Links") }}</h6>
                                <button type="button" class="btn--base add-row-btn"><i class="fas fa-plus"></i> {{ __("Add") }}</button>
                            </div>
                            <div class="card-inner-body">
                                <div class="results"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12 form-group">
                        @include('admin.components.form.input-file',[
                            'label'             => __("Image"),
                            'name'              => "image",
                            'class'             => "file-holder",
                            'old_files_path'    => files_asset_path("site-section"),
                            'old_files'         => old("old_image"),
                        ])
                    </div>
                    <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-between mt-4">
                        <button type="button" class="btn btn--danger modal-close">{{ __("Cancel") }}</button>
                        <button type="submit" class="btn btn--base">{{ __("Update") }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



{{-- Add Modal --}}
@include('admin.components.modals.site-section.add-agent')



@endsection

@push('script')
<script src="{{ asset('backend/js/fontawesome-iconpicker.js') }}"></script>
<script>
     $(".input-field-generator .add-row-btn").click(function(){

            setTimeout(() => {
                $('.icp-auto').iconpicker();
            }, 500);
        });
    // icon picker
    $('.icp-auto').iconpicker();

    $('.icp-auto').iconpicker();
    openModalWhenError("add-item","#add-item");
    openModalWhenError("edit-item","#edit-item");

    var default_language = "{{ $default_lang_code }}";
    var system_default_language = "{{ $system_default_lang }}";
    var languages = "{{ $languages_for_js_use }}";
    languages = JSON.parse(languages.replace(/&quot;/g,'"'));

    $(".edit-modal-button").click(function(){

        var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
        var  socialLinks = oldData.social_links;
        var editModal = $("#edit-item");

        editModal.find("form").first().find("input[name=target]").val(oldData.id);
        editModal.find("input[name="+default_language+"_name_edit]").val(oldData.language[default_language].name);
        editModal.find("input[name="+default_language+"_agent_title_edit]").val(oldData.language[default_language].agent_title);
        editModal.find("input[name="+default_language+"_rating_edit]").val(oldData.language[default_language].rating);
        editModal.find("input[name="+default_language+"_average_rating_edit]").val(oldData.language[default_language].average_rating);
        editModal.find("input[name="+default_language+"_review_edit]").val(oldData.language[default_language].review);
        // editModal.find("textarea[name="+default_language+"_details_edit]").val(oldData.language[default_language].details);
        // editModal.find("input[name="+default_language+"_star_edit]").val(oldData.language[default_language].star);



        $.each(languages,function(index,item) {
            console.log(oldData.language[item.code].name);
            editModal.find("input[name="+item.code+"_name_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].name);
            editModal.find("input[name="+item.code+"_agent_title_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].agent_title);
            editModal.find("input[name="+item.code+"_rating_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].rating);
            editModal.find("input[name="+item.code+"_average_rating_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].average_rating);
            editModal.find("input[name="+item.code+"_review_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].review);
            // editModal.find("textarea[name="+item.code+"_details_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].details);
            // editModal.find("input[name="+item.code+"_star_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].star);
        });


        // $.each(languages,function(index,item) {

        //     editModal.find("input[name="+item.code+"_name_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].name);
        //     editModal.find("input[name="+item.code+"_testimonials_title_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].testimonials_title);
        //     editModal.find("textarea[name="+item.code+"_details_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].details);
        //     editModal.find("input[name="+item.code+"_star_edit]").val((oldData.language[item.code] == undefined) ? '' : oldData.language[item.code].star);
        // });



        editModal.find("input[name=image]").attr("data-preview-name",oldData.image);
        fileHolderPreviewReInit("#edit-item input[name=image]");
        openModalBySelector("#edit-item");



        let linkHTML = `<div class="row align-items-end">
                            <div class="col-xl-3 col-lg-3 form-group">
                                <label>Icon</label>
                                <input type="text" class="form--control icp icp-auto iconpicker-element iconpicker-input" placeholder="{{ __('Type Here...') }}" name="icon[]">
                            </div>
                            <div class="col-xl-8 col-lg-8 form-group">
                                <label>Link</label>
                                <input type="text" class="form--control" placeholder="{{ __('Type Here...') }}" name="link[]">
                            </div>
                            <div class="col-xl-1 col-lg-1 form-group">
                                <button type="button" class="custom-btn btn--base btn--danger row-cross-btn w-100"><i class="las la-times"></i></button>
                            </div>
                        </div>`;




        if(socialLinks.length > 0) linkHTML = "";
        $.each(socialLinks, function(index,item) {
            linkHTML += `
            <div class="row align-items-end">
                <div class="col-xl-3 col-lg-3 form-group">
                    <label>Icon</label>
                    <input type="text" class="form--control icp icp-auto iconpicker-element iconpicker-input" value="${item.icon}" placeholder="{{ __('Type Here...') }}" name="icon[]">
                </div>
                <div class="col-xl-8 col-lg-8 form-group">
                    <label>Link</label>
                    <input type="text" class="form--control" value="${item.link}" placeholder="{{ __('Type Here...') }}" name="link[]">
                </div>
                <div class="col-xl-1 col-lg-1 form-group">
                    <button type="button" class="custom-btn btn--base btn--danger row-cross-btn w-100"><i class="las la-times"></i></button>
                </div>
            </div>`;
        });

        editModal.find(".results").html(linkHTML);

    });




        $(".delete-modal-button").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));

            var actionRoute =  "{{ setRoute('admin.setup.sections.section.item.delete',$slug) }}";
            var target = oldData.id;

            var message     = `{{ __('Are you sure to remove') }}`;
            openDeleteModal(actionRoute,target,message);
        });
    </script>
@endpush
