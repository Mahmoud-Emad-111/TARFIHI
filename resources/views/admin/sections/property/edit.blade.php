@php
    $app_local = get_default_language_code();
@endphp

@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp
@extends('admin.layouts.master')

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
        margin-right: 10px;            /* Add spacing between items */
        min-width: 200px;              /* Ensure each item has a minimum width */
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
    ], 'active' => __("Property")])
@endsection

@section('content')

<div class="custom-card">
    <div class="card-header">
        <h6 class="title">{{ __($page_title) }}</h6>

    </div>
    <div class="card-body">
        <form class="card-form" method="POST" action="{{ setRoute('admin.property.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="target" value="{{ $properties->id }}">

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
                            <span class="input-group-append">
                                <button data-image="{{ $item->id }}" class="btn btn-dark btn-sm remove-image" style="height:30px" type="button">
                                    <i class="fas fa-times"></i> <!-- Font Awesome icon for remove -->
                                </button>
                            </span>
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

            <div class="row mb-10-none">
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


                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="type">{{ __('Type') }}*</label>
                    <select name="type" class="form--control" id="type">
                        <option value="FOR SALE" {{ $properties->type=='FOR SALE'? 'selected':'' }}>{{ __('FOR SALE') }}</option>
                        <option value="FOR RENT" {{ $properties->type=='FOR RENT'? 'selected':'' }}>{{ __('FOR RENT') }}</option>
                    </select>
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="category">{{ __('Category') }}*</label>
                    <select name="category" class="form--control" id="category">
                        <option value="">{{ __("Select Category") }}</option>
                        @foreach ($categories ?? [] as $item)
                            <option value="{{ $item->id }}" {{ $item->id == $properties->category ? 'selected' : '' }}>{{ @$item->data?->language?->$app_local?->name ?? $item->data?->language?->$default?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="category">{{ __('Subcategory') }}*</label>
                    <select name="subcategory" class="form--control" id="subcategory">
                        <option value="">{{ __("Select Subcategory") }}</option>
                        @foreach ($subcategories ?? [] as $item)
                            <option value="{{ $item->id }}" {{ $item->id == $properties->subcategory ? 'selected' : '' }}>{{  @$item->data?->language?->$app_local?->name ?? $item->data?->language?->$default?->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Price")."*",
                        'name'  => "price",
                        'value' => get_amount(@$properties->price),
                        'placeholder' => __("Enter price"),
                    ])
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Offer Price"),
                        'name'  => "offer_price",
                        'value' => get_amount(@$properties->offer_price),
                    ])
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Quantity")."*",
                        'name'  => "qty",
                        'value' => @$properties->qty,
                        'placeholder' => __("Enter Quantity"),
                        'attribute' => 'readonly',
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

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="featured">{{ __('Featured') }}*</label>
                    <select name="featured" class="form--control" id="featured">
                        <option value="1" {{ $properties->featured==1? 'selected' : '' }}>{{ __('Yes') }}</option>
                        <option value="0" {{ $properties->featured==0? 'selected' : '' }}>{{ __('No') }}</option>
                    </select>
                </div>
            </div>

            <fieldset>
                <div class="row">
                    <div class="advance-check-group-header mt-20">
                        <h6>{{ __('Offices Amenities') }}</h6>
                    </div>
                    <div class="advanced-checkbox-wrapper">

                        @foreach ($amenities as $item)
                            <div class="form-group">
                                <div class="custom-check-group">
                                    <input type="checkbox" name="amenities[]" id="{{ $item->id }}" value="{{ $item->id }}"
                                        {{ in_array($item->id, $properties->amenities) ? 'checked' : '' }}>
                                    <label for="{{ $item->id }}">{{  @$item->data?->language?->$app_local?->name ?? $item->data?->language?->$default?->name }}</label>
                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>

            </fieldset>

            <div class="row">
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Sqft")."*",
                        'name'  => "sqft",
                        'value' => @$properties->sqft,
                        'placeholder' => __("Enter sqft"),
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Sqft Price")."*",
                        'name'  => "per_sqft_price",
                        'value' => get_amount(@$properties->per_sqft_price),
                        'placeholder' => __("Enter sqft price"),
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="year">{{ __('Select Year') }}:</label>
                    <select class="form--control select2-auto-tokenize" name="year_build" >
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
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Area Size")."*",
                        'name'  => "area_size",
                        'value' => @$properties->area_size,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Size Prefix")."*",
                        'name'  => "size_prefix",
                        'value' => @$properties->size_prefix,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Land Area")."*",
                        'name'  => "land_area",
                        'value' => @$properties->land_area,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Land Area Side Postfix")."*",
                        'name'  => "land_area_side_postfix",
                        'value' => @$properties->land_area_side_postfix,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Bedrooms")."*",
                        'name'  => "bedrooms",
                        'value' => @$properties->bedrooms,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Bathrooms")."*",
                        'name'  => "bathrooms",
                        'value' => @$properties->bathrooms,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Bathrooms Sqft")."*",
                        'name'  => "bathrooms_sqft",
                        'value' => @$properties->bathrooms_sqft,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Garages")."*",
                        'name'  => "garages",
                        'value' => @$properties->garages,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Garage Size")."*",
                        'name'  => "garage_size",
                        'value' => @$properties->garage_size,
                    ])
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Map")."*",
                        'name'  => "map",
                        'value' => @$properties->map,
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="property_attachment">{{ __('Property Attachments') }} <span class="text--secondary text-sm"> <small>({{ __('supported file pdf, docx') }} )</small> </span></label>
                    <input type="file" id="property_attachment" name="property_attachment" class="form--control">
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Visual Tour"),
                        'name'  => "visual_tour",
                        'value' => @$properties->visual_tour,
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

            </div>

                <div class="col-xl-12 col-lg-12 form-group">
                    @include('admin.components.button.form-btn',[
                        'class'         => "w-100 btn-loading",
                        'text'          => "Update",
                        'permission'    => "admin.web.settings.image.assets.update",
                    ])
                </div>

        </form>
    </div>
</div>
@endsection

@push('script')
    <script>

        let file_append = `
        <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
            <div class="input-group appent-input">
                <span class="input-group-append">
                    <button class="btn btn-dark btn-sm remove-input" style="height:30px" type="button">
                        <i class="fas fa-times"></i> <!-- Font Awesome icon for remove -->
                    </button>
                </span>
                @include('admin.components.form.property-input-file',[
                    'name'              => "images[]",
                    'class'             => "file-holder image",
                    'old_files'         => $item->image,
                    'old_files_path'    => files_asset_path('property-image'),
                ])


            </div>
        </div>`;

        function fileHolderPreview(selector) {
            var inputFields = document.querySelectorAll(selector);
            inputFields.forEach(function(inputField) {
                fileHolderAfterLoad.previewReInit(inputField);
            });
        }

        $("#file_add_button").click(function(e) {
            e.preventDefault();
            $(".file_prepend").append(file_append);
            fileHolderPreview(".appent-input .image");
        });

        // Event delegation to handle dynamically added elements
        $(".file_prepend").on("click", ".remove-input", function(e) {
            e.preventDefault();
            $(this).closest('.form-group').remove(); // Remove the entire input group
        });


        $(document).ready(function() {
           $('#category').change(function (e) {
            var categoryId = $(this).val();

                $.ajax({
                    url: "{{ route('admin.property.subcategory.get') }}",
                    type: "post",
                    data: {_token:_token,id:categoryId},
                    dataType: 'json',
                    success: function (response) {
                        $('#subcategory').html(response);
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
