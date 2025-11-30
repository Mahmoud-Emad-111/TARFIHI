@extends('admin.layouts.master')
@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp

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
        <form class="card-form" method="POST" action="{{ setRoute('admin.property.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="my-2">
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
                                            'name'  => $lang_code . "_title",
                                            'value'     => old($lang_code . "_title",$data->value->language->$lang_code->title ?? ""),
                                        ])
                                    </div>
                                    <div class="col-xl-6 col-lg-6 form-group mt-2">
                                        @include('admin.components.form.input',[
                                            'label' => __("Address")."*",
                                            'name'  => $lang_code . "_address",
                                            'value' => old("address"),
                                            'value'     => old($lang_code . "_address",$data->value->language->$lang_code->address ?? ""),
                                        ])
                                    </div>

                                    <div class="col-xl-12 col-lg-12 form-group">
                                        @include('admin.components.form.textarea',[
                                            'label'         => __("Description"),
                                            'label_after'   => "*",
                                            'name'  => $lang_code . "_description",
                                            'value'     => old($lang_code . "_description",$data->value->language->$lang_code->description ?? ""),
                                        ])
                                    </div>

                                    <div class="col-xl-6 col-lg-6 form-group mt-2">
                                        @include('admin.components.form.input',[
                                            'label' => __("Country")."*",
                                            'name'  => "country",
                                            'name'  => $lang_code . "_country",
                                            'value'     => old($lang_code . "_country",$data->value->language->$lang_code->country ?? ""),
                                            'placeholder' => __("Enter country"),
                                        ])
                                    </div>
                                    <div class="col-xl-6 col-lg-6 form-group mt-2">
                                        @include('admin.components.form.input',[
                                            'label' => __("City")."*",
                                            'name'  => $lang_code. "_city",
                                            'value' => old("city"),
                                            'value'     => old($lang_code . "_city",$data->value->language->$lang_code->city ?? ""),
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
                        <option value="FOR SALE">{{ __('FOR SALE') }}</option>
                        <option value="FOR BUY">{{ __('FOR RENT') }}</option>
                    </select>
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="category">{{ __('Category') }}*</label>
                    <select name="category" class="form--control" id="category">
                        <option value="">{{ __("Select Category") }}</option>
                        @foreach ($categories ?? [] as $item)
                            <option value="{{ $item->id }}">{{ @$item->data?->language?->$app_local?->name ?? $item->data?->language?->$default?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="category">{{ __('Subcategory') }}*</label>
                    <select name="subcategory" class="form--control" id="subcategory">
                        <option value="">{{ __("Select Subcategory") }}</option>
                    </select>
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Amount")."*",
                        'name'  => "price",
                        'value' => old("price"),
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Offer Price"),
                        'name'  => "offer_price",
                        'value' => old("offer_price"),
                    ])
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Quantity")."*",
                        'name'  => "qty",
                        'value' => old("qty"),
                        'placeholder' => __("Enter Quantity"),
                        'type' => 'number',
                    ])
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Area")."*",
                        'name'  => "area",
                        'value' => old("area"),
                        'placeholder' => __("Enter area"),
                        'type' => 'number',
                    ])
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Rooms")."*",
                        'name'  => "rooms",
                        'value' => old("rooms"),
                        'type'  => 'number',
                        'placeholder' => __("Enter rooms"),

                    ])
                </div>


                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="featured">{{ __('Featured') }}*</label>
                    <select name="featured" class="form--control" id="featured">
                        <option value="1">{{ __('Yes') }}</option>
                        <option value="0">{{ __('No') }}</option>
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
                                    <input type="checkbox" name="amenities[]" id="{{ $item->id }}" value="{{ $item->id }}" checked>
                                    <label for="{{ $item->id }}">{{ @$item->data?->language?->$app_local?->name ?? $item->data?->language?->$default?->name }}</label>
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
                        'value' => old("sqft"),
                        'placeholder' => __("Enter sqft"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Sqft Amount")."*",
                        'name'  => "per_sqft_price",
                        'value' => old("per_sqft_price"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    <label for="year">{{ __('Select Year') }}:</label>
                    <select class="form--control" name="year_build">
                        <?php
                        for ($year = (int)date('Y'); 1900 <= $year; $year--): ?>
                          <option value="<?=$year;?>"><?=$year;?></option>
                        <?php endfor; ?>
                       </select>

                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Heating")."*",
                        'name'  => "heating",
                        'value' => old("heating"),
                        'placeholder' => __("Enter heating"),
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("property ID")."*",
                        'name'  => "property_id",
                        'value' => old("property_id"),
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Area Size")."*",
                        'name'  => "area_size",
                        'value' => old("area_size"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Size Prefix")."*",
                        'name'  => "size_prefix",
                        'value' => old("size_prefix"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Land Area")."*",
                        'name'  => "land_area",
                        'value' => old("land_area"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Land Area Side Postfix")."*",
                        'name'  => "land_area_side_postfix",
                        'value' => old("land_area_side_postfix"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Bedrooms")."*",
                        'name'  => "bedrooms",
                        'value' => old("bedrooms"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Bathrooms")."*",
                        'name'  => "bathrooms",
                        'value' => old("bathrooms"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Bathrooms Sqft")."*",
                        'name'  => "bathrooms_sqft",
                        'value' => old("bathrooms_sqft"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Garages")."*",
                        'name'  => "garages",
                        'value' => old("garages"),
                        'type' => 'number',
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Garage Size")."*",
                        'name'  => "garage_size",
                        'value' => old("garage_size"),
                        'type' => 'number',
                    ])
                </div>

                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Map")."*",
                        'name'  => "map",
                        'value' => old("map"),
                    ])
                </div>
                <div class="col-xl-6 col-lg-6 form-group mt-2">
                    @include('admin.components.form.input',[
                        'label' => __("Book Appointment link")."*",
                        'name'  => "book_appointment",
                        'value' => old("book_appointment"),
                        'placeholder' => __("Enter book appointment link"),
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
                        'value' => old("map"),
                    ])
                </div>

            </div>

                <div class="col-xl-12 col-lg-12 form-group">
                    @include('admin.components.button.form-btn',[
                        'class'         => "w-100 btn-loading",
                        'text'          => __("Save"),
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
                <input type="file" class="file-holder image" name="images[]" accept="image/*">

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

    </script>
@endpush
