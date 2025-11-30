@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp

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
    .fileholder{
        min-height: 150px !important;
    }
    .fileholder-drag-drop-title{
        font-size: 12px;
    }

    ::-webkit-scrollbar {
      width: 5px;
    }


    .file_prepend {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        padding: 10px;
        max-width: 100%;
        border: 1px solid #ddd;
    }

    .file_prepend .form-group {
        flex: 0 0 auto;                /* Keep each item the same size */
        margin-right: 8px;            /* Add spacing between items */
        min-width: 230px;              /* Ensure each item has a minimum width */
    }
</style>
@endpush

@section('content')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Dashboard
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<div class="row mb-20-none">
    <div class="col-xl-12 col-lg-12 mb-20">
        <div class="custom-card mt-10">
            <div class="dashboard-header-wrapper">
                <h4 class="title">{{ __('Add Listing') }}</h4>
            </div>
            <div class="card-body multi_step_form">
                <div class="mb-2 step-tracker"></div>
                <form action="{{ route('user.property.store') }}" method="post" enctype="multipart/form-data" class="card-form" id="msform">
                    @csrf
                    <input type="hidden" name="draft_id" value="{{ $draft_data->id ?? null }}">
                    <ul id="progressbar">
                        <li class="active done"><span></span></li>
                        <li><span></span></li>
                        <li><span></span></li>
                    </ul>
                    <fieldset>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 form-group my-5">

                                <div class="row">
                                    <div class="my-2 ml-0">
                                        <h6 class="float-start"> {{ __("Slider Image") }}* ({{ __('recommended size') }}: 856X450) </h6>
                                        <button class="btn--base float-end" id="file_add_button"> {{ __("Add Image") }} </button>
                                    </div>
                                </div>
                                <div class="row file_prepend" id="file_prepend">
                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                                    </div>
                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                                    </div>
                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                                    </div>
                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                                    </div>
                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                                    </div>

                                </div>
                            </div>


                            <div class="language-tab">
                                <nav>
                                    <div class="nav nav-tabs mb-2" id="nav-tab" role="tablist">
                                        @foreach ($languages as $item)
                                            <button class="nav-link @if (get_default_language_code() == $item->code) active @endif" id="modal-{{$item->name}}-tab" data-bs-toggle="tab" data-bs-target="#modal-{{$item->name}}" type="button" role="tab" aria-controls="modal-{{ $item->name }}" aria-selected="true">{{ $item->name }}</button>
                                        @endforeach

                                    </div>
                                </nav>
                                <div class="tab-content" id="nav-tabContent">

                                    @foreach ($languages as $item)
                                        @php
                                            $lang_code = $item->code;
                                        @endphp
                                        <div class="tab-pane @if (get_default_language_code() == $item->code) fade show active @endif" id="modal-{{ $item->name }}" role="tabpanel" aria-labelledby="modal-{{$item->name}}-tab">

                                            <div class="row">
                                                <div class="col-xl-6 col-lg-6 form-group mt-2">
                                                    @include('admin.components.form.input',[
                                                        'label' => __("Title")."*",
                                                        'name'  => $lang_code . "_title",
                                                        'value'     => old($item->code . "_title",$draft_data->data?->language?->$lang_code?->title ?? null)
                                                    ])
                                                </div>
                                                <div class="col-xl-6 col-lg-6 form-group mt-2">
                                                    @include('admin.components.form.input',[
                                                        'label' => __("Address")."*",
                                                        'name'  => $lang_code . "_address",
                                                        'value' => old("address"),
                                                        'value'     => old($item->address . "_address",$draft_data->data?->language->$lang_code->address ?? ""),
                                                    ])
                                                </div>

                                                <div class="col-xl-12 col-lg-12 form-group">
                                                    @include('admin.components.form.textarea',[
                                                        'label'         => __("Description"),
                                                        'label_after'   => "*",
                                                        'name'  => $lang_code . "_description",
                                                        'value'     => old($item->description . "_description",$draft_data->data?->language->$lang_code->description ?? ""),
                                                    ])
                                                </div>

                                                <div class="col-xl-6 col-lg-6 form-group mt-2">
                                                    @include('admin.components.form.input',[
                                                        'label' => __("Country")."*",
                                                        'name'  => "country",
                                                        'name'  => $lang_code . "_country",
                                                        'value'     => old($item->country . "_country",$draft_data->data?->language->$lang_code->country ?? ""),
                                                    ])
                                                </div>
                                                <div class="col-xl-6 col-lg-6 form-group mt-2">
                                                    @include('admin.components.form.input',[
                                                        'label' => __("City")."*",
                                                        'name'  => $lang_code. "_city",
                                                        'value' => old("city"),
                                                        'value'     => old($item->city . "_city",$draft_data->data?->language->$lang_code->city ?? ""),
                                                    ])
                                                </div>

                                            </div>

                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group">
                                <label>{{ __('Type') }}<span>*</span></label>
                                <select name="type" class="form--control nice-select">
                                    <option value="FOR SALE" {{ @$draft_data->type=='FOR SALE'? 'selected':'' }}>{{ __('FOR SALE') }}</option>
                                    <option value="FOR RENT" {{ @$draft_data->type=='FOR RENT'? 'selected':'' }}>{{ __('FOR RENT') }}</option>
                                </select>
                            </div>


                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="category">{{ __('Category') }}*</label>
                                <select class="form--control nice-select" name="category" id="category">
                                    @foreach ($categories ?? [] as $item)
                                        <option value="{{ $item->id }}" {{ $item->id == @$draft_data->category ? 'selected' : '' }}> {{ @$item->data?->language?->$app_local?->name ?? @$item->data?->language?->$default?->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="category">{{ __('Subcategory') }}*</label>
                                <select name="subcategory" class="form--control nice-select" id="subcategory">
                                    <option value="">{{ __("Select Subcategory") }}</option>
                                    @foreach ($subcategories ?? [] as $item)
                                        <option value="{{ $item->id }}" {{ $item->id == $properties->subcategory ? 'selected' : '' }}>{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Amount")."*",
                                    'name'  => "price",
                                    'value' => get_amount(@$draft_data->price ?? '0'),
                                    'placeholder' => __("Enter price"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Offer Price"),
                                    'name'  => "offer_price",
                                    'value' => @$draft_data->offer_price ? get_amount($draft_data->offer_price) : @$draft_data->offer_price,
                                    'placeholder' => __("Enter offer price"),
                                    'type' => 'number',
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Quantity")."*",
                                    'name'  => "qty",
                                    'value' => @$draft_data->qty,
                                    'type' => 'number',
                                    'placeholder' => __("Enter Quantity"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Area")."*",
                                    'name'  => "area",
                                    'value' => @$draft_data->area,
                                    'placeholder' => __("Enter area"),
                                    'type' => 'number',
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Rooms")."*",
                                    'name'  => "rooms",
                                    'value' => @$draft_data->rooms,
                                    'type'  => 'number',
                                    'placeholder' => __("Enter rooms"),
                                ])
                            </div>


                        </div>
                        <button type="button" class="action-button previous_button bg-danger btn--base">{{ __('Back') }}</button>
                        <button type="button" class="action-button btn--base bg-info draft_button">{{ __('Draft') }}</button>
                        <button type="button" class="next action-button btn--base">{{ __('Next') }}</button>
                    </fieldset>

                    <fieldset>
                        <div class="row">

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="featured">{{ __('Featured') }}*</label>
                                <select name="featured" class="form--control nice-select" id="featured">
                                    <option value="1" {{ @$draft_data->featured==1? 'selected' : '' }}>{{ __('Yes') }}</option>
                                    <option value="0" {{ @$draft_data->featured==0? 'selected' : '' }}>{{ __('No') }}</option>
                                </select>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Sqft")."*",
                                    'name'  => "sqft",
                                    'value'       => @$draft_data->sqft,
                                    'placeholder' => __("Enter sqft"),
                                    'type' => 'number',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Sqft Price")."*",
                                    'name'  => "per_sqft_price",
                                    'value'       => get_amount(@$draft_data->per_sqft_price ?? '0'),
                                    'placeholder' => __("Enter sqft price"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="year">{{ __('Select Year') }}:</label>
                                <select class="form--control nice-select" name="year_build">
                                    @for ($year = (int)date('Y'); $year >= 1900; $year--)
                                        <option value="{{ $year }}" {{ @$draft_data->year_build == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>

                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Heating")."*",
                                    'name'  => "heating",
                                    'value' => @$draft_data->heating,
                                    'placeholder' => __("Enter heating"),
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("property ID")."*",
                                    'name'  => "property_id",
                                    'value' => @$draft_data->property_id,
                                    'placeholder' => __("Enter property id"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Area Size")."*",
                                    'name'  => "area_size",
                                    'value' => @$draft_data->area_size,
                                    'placeholder' => __("Enter Area Size"),
                                    'type' => 'number',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Size Prefix")."*",
                                    'name'  => "size_prefix",
                                    'value' => @$draft_data->size_prefix,
                                    'placeholder' => __("Enter Size Prefix"),
                                    'type' => 'number',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Land Area")."*",
                                    'name'  => "land_area",
                                    'value' => @$draft_data->land_area,
                                    'placeholder' => __("Enter Land Area"),
                                    'type' => 'number',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Land Area Side Postfix")."*",
                                    'name'  => "land_area_side_postfix",
                                    'value' => @$draft_data->land_area_side_postfix,
                                    'placeholder' => __("Enter Land Area Side Postfix"),
                                    'type' => 'number',
                                ])
                            </div>


                        </div>
                        <button type="button" class="previous action-button previous_button bg-danger btn--base">{{ __('Back') }}</button>
                        <button type="button" class="action-button draft_button bg-info btn--base">{{ __('Draft') }}</button>
                        <button type="button" class="next action-button btn--base">{{ __('Next') }}</button>
                    </fieldset>

                    <fieldset>

                        <div class="advanced-checkbox-wrapper">
                            @foreach ($amenities as $item)
                                <div class="form-group">
                                    <div class="custom-check-group">
                                        <input type="checkbox" name="amenities[]" id="{{ $item->id }}" value="{{ $item->id }}" checked>
                                        <label for="{{ $item->id }}">{{ $item->name }}</label>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div class="row">

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Bedrooms")."*",
                                    'name'  => "bedrooms",
                                    'value' => @$draft_data->bedrooms,
                                    'placeholder' => __("Enter Bedrooms"),
                                    'type' => 'number',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Bathrooms")."*",
                                    'name'  => "bathrooms",
                                    'value' => @$draft_data->bathrooms,
                                    'placeholder' => __("Enter Bathrooms"),
                                    'type' => 'number',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Bathrooms Sqft")."*",
                                    'name'  => "bathrooms_sqft",
                                    'value' => @$draft_data->bathrooms_sqft,
                                    'placeholder' => __("Enter bathrooms sqft"),
                                    'type' => 'number',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Garages")."*",
                                    'name'  => "garages",
                                    'value' => @$draft_data->garages,
                                    'type' => 'number',

                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Garage Size")."*",
                                    'name'  => "garage_size",
                                    'value' => @$draft_data->garage_size,
                                    'placeholder' => __("Enter garage size"),
                                    'type' => 'number',
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Map")."*",
                                    'name'  => "map",
                                    'value' => @$draft_data->map,
                                    'placeholder' => __("Enter map"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Book Appointment link")."*",
                                    'name'  => "book_appointment",
                                    'value' => @$draft_data->book_appointment,
                                    'placeholder' => __("Enter book appointment link"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Visual Tour"),
                                    'name'  => "visual_tour",
                                    'value' => @$draft_data->visual_tour,
                                    'placeholder' => __("Enter visual tour link"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="property_attachment">{{ __('Property Attachments') }} <span class="text--secondary text-sm"> <small>({{ __('supported file pdf, docx') }} )</small> </span></label>
                                <input type="file" id="property_attachment" name="property_attachment" class="form--control">
                            </div>
                        </div>

                        <button type="button" class="previous action-button previous_button bg-danger btn--base">{{ __('Back') }}</button>
                        <button type="button" class="action-button draft_button bg-info btn--base">{{ __('Draft') }}</button>
                        <button type="submit" class="next action-button btn--base">{{__('Add')}}</button>
                    </fieldset>
                    <fieldset class="text-center">
                        <div class="add-loader text-center">
                            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                            </svg>
                        </div>
                        {{-- <h3 class="title"> {{ __('Your Property Is Successfully Added') }} </h3> --}}
                        <a href="{{ route('user.property.index') }}" class="btn--base">{{ __('Back To Home') }}</a>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection


@push('script')
<script>

    ; (function ($) {
        "use strict";

        calculateStepTracker()
        function calculateStepTracker(){
            let totalLength = $('#progressbar li').length;
            let doneStep    = $('#progressbar li.done').length;

            $('.step-tracker').text(`${doneStep}/${totalLength}`)
        }

        //* Form js
        function verificationForm() {
            //jQuery time
            var current_fs, next_fs, previous_fs; //fieldsets
            var left, opacity, scale; //fieldset properties which we will animate
            var animating; //flag to prevent quick multi-click glitches

            $(".next").click(function () {
                if (animating) return false;
                animating = true;

                current_fs = $(this).parent();
                next_fs = $(this).parent().next();

                //activate next step on progressbar using the index of next_fs
                $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active done");



                //show the next fieldset
                next_fs.show();
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function (now, mx) {
                        //as the opacity of current_fs reduces to 0 - stored in "now"
                        //1. scale current_fs down to 80%
                        scale = 1 - (1 - now) * 0.2;
                        //2. bring next_fs from the right(50%)
                        left = (now * 50) + "%";
                        //3. increase opacity of next_fs to 1 as it moves in
                        opacity = 1 - now;
                        current_fs.css({
                            'transform': 'scale(' + scale + ')',
                            'position': 'absolute'
                        });
                        next_fs.css({
                            'left': left,
                            'opacity': opacity
                        });
                    },
                    duration: 800,
                    complete: function () {
                        current_fs.hide();
                        animating = false;
                    },
                    //this comes from the custom easing plugin
                    easing: 'easeInOutBack'
                });
                calculateStepTracker();
            });

            $(".previous").click(function () {
                if (animating) return false;
                animating = true;

                current_fs = $(this).parent();
                previous_fs = $(this).parent().prev();

                //de-activate current step on progressbar
                $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active done");

                //show the previous fieldset
                previous_fs.show();
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function (now, mx) {
                        //as the opacity of current_fs reduces to 0 - stored in "now"
                        //1. scale previous_fs from 80% to 100%
                        scale = 0.8 + (1 - now) * 0.2;
                        //2. take current_fs to the right(50%) - from 0%
                        left = ((1 - now) * 50) + "%";
                        //3. increase opacity of previous_fs to 1 as it moves in
                        opacity = 1 - now;
                        current_fs.css({
                            'left': left
                        });
                        previous_fs.css({
                            'transform': 'scale(' + scale + ')',
                            'opacity': opacity
                        });
                    },
                    duration: 800,
                    complete: function () {
                        current_fs.hide();
                        animating = false;
                    },
                    //this comes from the custom easing plugin
                    easing: 'easeInOutBack'
                });
                calculateStepTracker();
            });

            $(".submit").click(function () {
                return false;
            })
        };
        /*Function Calls*/
        verificationForm();
    })(jQuery);


    let file_append = `
    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
        <div class="input-group appent-input">
            <span class="input-group-append">
                <button class="btn btn-dark btn-sm remove-input" style="height:30px;width:30px;padding:8px" type="button">
                    <i class="fas fa-times"></i> <!-- Font Awesome icon for remove -->
                </button>
            </span>
            <input type="file" class="file-holder image" name="images[]" accept="image/*">

        </div>
    </div>`;





    $("#file_add_button").click(function(e) {
        e.preventDefault();
        $(".file_prepend").append(file_append);
        fileHolderPreviewReInit(".appent-input .image");
    });

    function fileHolderPreviewReInit(selector) {
        console.log("Reinitializing preview for selector: ", selector);
        var inputFields = document.querySelectorAll(selector);
        inputFields.forEach(function(inputField) {
            console.log("Reinitializing for input field: ", inputField);
            fileHolderAfterLoad.previewReInit(inputField);
        });
    }



    // Event delegation to handle dynamically added elements
    $(".file_prepend").on("click", ".remove-input", function(e) {
        e.preventDefault();
        $(this).closest('.form-group').remove(); // Remove the entire input group
    });



    $(document).ready(function() {
        let _token = "{{ csrf_token() }}";

        function fetchSubcategories() {
            let categoryId = $('#category').val();

            if (!categoryId) return;

            $.ajax({
                url: "{{ route('user.property.subcategory.get') }}",
                type: "POST",
                data: { _token: _token, id: categoryId },
                dataType: 'html',
                success: function(response) {
                    $('#subcategory').html(response);

                    // Refresh nice-select (if you're using it)
                    $('#subcategory').niceSelect('update');
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                }
            });
        }

        // ✅ Run once on page load
        fetchSubcategories();

        // ✅ Run again when #category changes
        $('#category').on('change', function() {
            fetchSubcategories();
        });
    });



    $(document).ready(function() {
        $('.draft_button').click(function (e) {
            e.preventDefault();
            let form = $(this).closest('form');
            form.attr('action', "{{ route('user.property.draft.save') }}");
            form.submit();
        });
    });



</script>



@endpush
