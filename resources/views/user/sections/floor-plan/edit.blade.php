@extends('user.layouts.master')
@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp


@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __($page_title)])
@endsection

@section('content')


<div class="row mb-20-none">
    <div class="col-xl-12 col-lg-12 mb-20">
        <div class="custom-card mt-10">
            <div class="dashboard-header-wrapper">
                <h4 class="title">{{ __($page_title) }}</h4>
            </div>
            <div class="card-body multi_step_form">
                <div class="mb-2 step-tracker"></div>
                <form action="{{ route('user.floor-plan.update') }}" method="post" enctype="multipart/form-data" class="card-form" id="msform">
                    @method("put")
                    @csrf
                        <div class="row">
                            <input type="hidden" name="target" value="{{ $floor_plan->id }}">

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
                                            <div class="col-xl-12 col-lg-12 form-group">
                                                @include('admin.components.form.input',[
                                                    'label'         => __('Title'),
                                                    'label_after'   => '*',
                                                    'name'          => $item->code . "_title_edit",
                                                    'value'     => old($item->code . "_title_edit",$floor_plan->data?->language?->$lang_code?->title ?? null)
                                                ])
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                <label for="">{{ __('Property title') }}</label>
                                <select name="property_id" class="form--control nice-select" id="">
                                    @foreach ($properties as $item)
                                        <option value="{{ $item->id }}" {{ isset($floor_plan->property_id) && $floor_plan->property_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->data?->language?->$app_local?->title ?? $item->data?->language?->$default?->title }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'         => __("Bedrooms")."*",
                                    'name'          => "bedrooms",
                                    'value'         => $floor_plan->bedrooms,
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'         => __("Bathrooms")."*",
                                    'name'          => "bathrooms",
                                    'value'         => $floor_plan->bathrooms,
                                ])
                            </div>
                            <div class="col-xl-6 col-lg-6 form-group mt-2">
                                @include('admin.components.form.input',[
                                    'label'         => __("Sqft")."*",
                                    'name'          => "sqft",
                                    'value'         => $floor_plan->sqft,
                                ])
                            </div>
                            <div class="col-xl-12 col-lg-12 form-group">
                                @include('admin.components.form.input-file',[
                                    'label'             => __("Image")."*",
                                    'name'              => "image",
                                    'class'             => "file-holder",
                                    'old_files_path'    => files_asset_path("property-image"),
                                    'old_files'         => $floor_plan->image ?? "",
                                ])
                            </div>
                        </div>

                        <div class="col-xl-12 col-lg-12 form-group d-flex align-items-center justify-content-end mt-4">
                            <button type="submit" class="btn btn--base">{{ __('Update') }}</button>
                        </div>

                </form>
            </div>
        </div>
    </div>
</div>


@endsection

@push('script')
    <script>
        $(document).ready(function () {
            $('.contactMessageBtn').on('click', function () {
                var reject_reason = $('.reject_reason').text();
                $('#contactMessageModal .message').text(reject_reason);

                var modal = $('#contactMessageModal');
                modal.modal('show');
            });
        });


        $(".service-delete-btn").click(function(){
            var actionRoute =  "{{ setRoute('user.property.delete') }}";
            var target = $(this).data('id');
            var message     = "Are you sure to delete this property";

            openAlertModal(actionRoute,target,message);
        });

    </script>
@endpush
