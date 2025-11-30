@extends('user.layouts.master')
@php
    $app_local = get_default_language_code();
    $default = language_const()::NOT_REMOVABLE;
@endphp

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
        overflow: scroll;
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
                <h4 class="title">{{ __('Edit Listing') }}</h4>
            </div>
            <div class="card-body multi_step_form">
                <div class="mb-2 step-tracker"></div>
                <form action="{{ route('user.property.update') }}" method="post" enctype="multipart/form-data" class="card-form" id="msform">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="target" value="{{ $properties->id }}">
                    <ul id="progressbar">
                        <li class="active done"><span></span></li>
                        <li><span></span></li>
                        <li><span></span></li>
                    </ul>
                    <fieldset>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 form-group my-5">

                                <div class="row">
                                    <div class="my-2">
                                        <h6 class="float-start"> {{ __("Slider Image") }}* ({{ __('recommended size') }}: 856X450) </h6>
                                        <button class="btn--base float-end" id="file_add_button"> {{ __("Add Image") }} </button>
                                    </div>
                                </div>
                                <div class="row file_prepend" id="file_prepend">
                                    @foreach ($properties->propertyImage as $item)

                                        <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">

                                            <div class="input-group appent-input">
                                                {{-- <span class="input-group-append"> --}}
                                                    <button data-image="{{ $item->id }}" class="btn btn-dark  remove-image" style="height:30px;width:30px;padding:8px" type="button">
                                                        <i class="fas fa-times"></i> <!-- Font Awesome icon for remove -->
                                                    </button>
                                                {{-- </span> --}}
                                                <input type="hidden" name="retained_images[]" value="{{ $item->id }}">
                                                @include('admin.components.form.property-input-file',[
                                                    'name'              => "replace_images".$item->id,
                                                    'class'             => "file-holder",
                                                    'old_files'         => $item->image,
                                                    'old_files_path'    => files_asset_path('property-image'),
                                                ])
                                            </div>

                                        </div>
                                    @endforeach
                                </div>

                                {{-- <label>Image<span>*</span></label>
                                <div class="file-holder-wrapper">
                                    <input type="file" class="file-holder" name="file" id="fileUpload" data-height="130" accept="image/*" data-max_size="20" data-file_limit="15" multiple>
                                </div> --}}
                            </div>

                            <div class="language-tab">
                                <nav>
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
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
                                                        'name'  => $item->code . "_title_edit",
                                                        'value'     => old($item->code . "_title_edit",$properties->data?->language?->$lang_code?->title ?? null)
                                                    ])
                                                </div>
                                                <div class="col-xl-6 col-lg-6 form-group mt-2">
                                                    @include('admin.components.form.input',[
                                                        'label' => __("Address")."*",
                                                        'name'  => $item->code . "_address_edit",
                                                        'value'     => old($item->code . "_address_edit",$properties->data?->language?->$lang_code?->address ?? null)
                                                    ])
                                                </div>

                                                <div class="col-xl-12 col-lg-12 form-group">
                                                    @include('admin.components.form.textarea',[
                                                        'label'         => __("Description"),
                                                        'label_after'   => "*",
                                                        'name'  => $item->code . "_description_edit",
                                                        'value'     => old($item->code . "_description_edit"),
                                                        'value'     => old($item->code . "_description_edit",$properties->data?->language?->$lang_code?->description ?? null)
                                                    ])
                                                </div>

                                                <div class="col-xl-6 col-lg-6 form-group mt-2">
                                                    @include('admin.components.form.input',[
                                                        'label' => __("Country")."*",
                                                        'name'  => $item->code . "_country_edit",
                                                        'value'     => old($item->code . "_country_edit",$properties->data?->language?->$lang_code?->country ?? null)

                                                    ])
                                                </div>
                                                <div class="col-xl-6 col-lg-6 form-group mt-2">
                                                    @include('admin.components.form.input',[
                                                        'label' => __("City")."*",
                                                        'name'  => $item->code. "_city_edit",
                                                        'value'     => old($item->code . "_city_edit",$properties->data?->language?->$lang_code?->city ?? null)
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
                                    <option value="">{{ __('Select Type') }}</option>
                                    <option value="FOR SALE" {{ $properties->type=='FOR SALE'? 'selected':'' }}>{{ __('FOR SALE') }}</option>
                                    <option value="FOR RENT" {{ $properties->type=='FOR RENT'? 'selected':'' }}>{{ __('FOR RENT') }}</option>
                                </select>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="category">{{ __('Category') }}*</label>
                                <select class="form--control nice-select" name="category" id="category">
                                    @foreach ($categories ?? [] as $item)
                                        <option value="{{ $item->id }}"> {{ @$item->data?->language?->$app_local?->name ?? @$item->data?->language?->$default?->name }}</option>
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
                                    'label'       => __("Amount")."*",
                                    'name'        => "price",
                                    'value'       => get_amount($properties->price),
                                    'placeholder' => __("Enter price"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'       => __("Offer Price"),
                                    'name'        => "offer_price",
                                    'value'       => @$properties->offer_price ? get_amount($properties->offer_price) : @$properties->offer_price,
                                    'placeholder' => __("Offer Price"),
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'       => __("Quantity")."*",
                                    'name'        => "qty",
                                    'value'       => @$properties->qty,
                                    'placeholder' => __("Enter Quantity"),
                                    'attribute'   => 'readonly',
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Area")."*",
                                    'name'  => "area",
                                    'value' => @$properties->area,
                                    'placeholder' => __("Enter area"),
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Rooms")."*",
                                    'name'  => "rooms",
                                    'value' => @$properties->rooms,
                                    'type'  => 'number',
                                    'placeholder' => __("Enter rooms"),
                                ])
                            </div>


                        </div>
                        <button type="button" class="action-button previous_button bg-danger btn--base">{{ __('Back') }}</button>
                        <button type="button" class="next action-button btn--base">{{ __('Next') }}</button>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="featured">{{ __('Featured') }}*</label>
                                <select name="featured" class="form--control nice-select" id="featured">
                                    <option value="1" {{ $properties->featured==1? 'selected' : '' }}>{{ __('Yes') }}</option>
                                    <option value="0" {{ $properties->featured==0? 'selected' : '' }}>{{ __('No') }}</option>
                                </select>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'       => __("Sqft")."*",
                                    'name'        => "sqft",
                                    'value'       => @$properties->sqft,
                                    'placeholder' => __("Enter sqft"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'       => __("Sqft Price")."*",
                                    'name'        => "per_sqft_price",
                                    'value'       => get_amount(@$properties->per_sqft_price),
                                    'placeholder' => __("Enter sqft price"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="year">{{ __('Select Year') }}:</label>
                                <select class="form--control nice-select" name="year_build">
                                    @for ($year = (int)date('Y'); $year >= 1900; $year--)
                                        <option value="{{ $year }}" {{ $properties->year_build == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Heating")."*",
                                    'name'  => "heating",
                                    'value' => @$properties->heating,
                                    'placeholder' => __("Enter heating"),
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("property ID")."*",
                                    'name'  => "property_id",
                                    'value' => @$properties->property_id,
                                    'placeholder' => __("Enter property id"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Area Size")."*",
                                    'name'  => "area_size",
                                    'value' => @$properties->area_size,
                                    'placeholder' => __("Enter Area Size"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Size Prefix")."*",
                                    'name'  => "size_prefix",
                                    'value' => @$properties->size_prefix,
                                    'placeholder' => __("Enter Size Prefix"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Land Area")."*",
                                    'name'  => "land_area",
                                    'value' => @$properties->land_area,
                                    'placeholder' => __("Enter Land Area"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Land Area Side Postfix")."*",
                                    'name'  => "land_area_side_postfix",
                                    'value' => @$properties->land_area_side_postfix,
                                    'placeholder' => __("Enter Land Area Side Postfix"),
                                ])
                            </div>


                        </div>
                        <button type="button" class="previous action-button previous_button bg-danger btn--base">{{ __('Back') }}</button>
                        <button type="button" class="next action-button btn--base">{{ __('Next') }}</button>
                    </fieldset>

                    <fieldset>
                        <div class="advanced-checkbox-wrapper">
                            @foreach (@$amenities ?? [] as $item)
                                <div class="form-group">
                                    <div class="custom-check-group">
                                        <input type="checkbox" name="amenities[]" id="{{ @$item->id }}" value="{{ @$item->id }}"
                                        {{ in_array(@$item->id, @$properties->amenities ?? []) ? 'checked' : '' }}>
                                        <label for="{{ $item->id }}"> {{ @$item->data?->language?->$app_local?->name ?? @$item->data?->language?->$default?->name }}</label>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div class="row">

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Bedrooms")."*",
                                    'name'  => "bedrooms",
                                    'value' => @$properties->bedrooms,
                                    'placeholder' => __("Enter Bedrooms"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Bathrooms")."*",
                                    'name'  => "bathrooms",
                                    'value' => @$properties->bathrooms,
                                    'placeholder' => __("Enter Bathrooms"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Bathrooms Sqft")."*",
                                    'name'  => "bathrooms_sqft",
                                    'value' => @$properties->bathrooms_sqft,
                                    'placeholder' => __("Enter bathrooms sqft"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Garages")."*",
                                    'name'  => "garages",
                                    'value' => @$properties->garages,
                                    'placeholder' => __("Enter Garages"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Garage Size")."*",
                                    'name'  => "garage_size",
                                    'value' => @$properties->garage_size,
                                    'placeholder' => __("Enter garage size"),
                                ])
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Map")."*",
                                    'name'  => "map",
                                    'value' => @$properties->map,
                                    'placeholder' => __("Enter map"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Book Appointment link")."*",
                                    'name'  => "book_appointment",
                                    'value' => @$properties->book_appointment,
                                    'placeholder' => __("Enter book appointment link"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label' => __("Visual Tour"),
                                    'name'  => "visual_tour",
                                    'value' => @$properties->visual_tour,
                                    'placeholder' => __("Enter visual tour link"),
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="property_attachment">{{ __('Property Attachments') }} <span class="text--secondary text-sm"> <small>({{ __('supported file pdf, docx') }} )</small> </span></label>
                                <input type="file" id="property_attachment" name="property_attachment" class="form--control">
                            </div>
                        </div>

                        <button type="button" class="previous action-button previous_button bg-danger btn--base">{{ __('Back') }}</button>
                        <button type="submit" class="next action-button btn--base">{{__('Update')}}</button>
                    </fieldset>
                    <fieldset class="text-center">
                        <div class="add-loader text-center">
                            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                            </svg>
                        </div>
                        <h3 class="title">{{ __('Your Property Is Successfully Updated') }}</h3>
                        <a href={{ route('user.property.index') }}>{{__('Back To Home')}}</a>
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
        fileHolderPreview(".appent-input .image");
    });

    function fileHolderPreview(selector) {
        var inputFields = document.querySelectorAll(selector);
        inputFields.forEach(function(inputField) {
            fileHolderAfterLoad.previewReInit(inputField);
        });
    }



    // Event delegation to handle dynamically added elements
    $(".file_prepend").on("click", ".remove-input", function(e) {
        e.preventDefault();
        $(this).closest('.form-group').remove(); // Remove the entire input group
    });



    $(document).ready(function() {
       $('#category').change(function (e) {
        var categoryId = $(this).val();

            $.ajax({
                url: "{{ route('user.property.subcategory.get') }}",
                type: "post",
                data: {_token:_token,id:categoryId},
                dataType: 'html',
                success: function(response) {
                    $('#subcategory').html(response);

                    // Refresh nice-select
                    $('#subcategory').niceSelect('update');
                },
                error: function(xhr, status, error) {
                    console.log("Error: " + error);
                }
            });

       });
    });


    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.file-holder').forEach(function(input) {
            input.addEventListener('change', function() {
                let imageContainer = $(this).closest('.form-group');
                imageContainer.addClass('replacing-image'); // jQuery's addClass method
            });
        });
        document.querySelectorAll('.remove-image').forEach(function(button) {

            button.addEventListener('click', function() {
                let imageContainer = $(this).closest('.form-group');
                imageContainer.remove(); // Remove the image container from the DOM
                imageContainer.querySelector('input[name="retained_images[]"]').remove(); // Remove the hidden input
            });
        });
    });



</script>



@endpush
