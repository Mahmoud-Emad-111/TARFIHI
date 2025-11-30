@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@push("css")

@endpush

@section('content')

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Inner Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@include('frontend.partials.breadcrumb')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Inner Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start breadcrumb
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-8 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Compare') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>



<section class="compare-section ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">
                <div class="section-header-wrapper">
                    <div class="section-header">
                        <h2 class="section-title">{{ __('Compare Properties') }}</h2>
                        <div class="section-border"></div>
                        <p>{{ __('Luxury real estate is sometimes used as a way to store value, especially by foreigners') }}</p>
                    </div>
                    <div class="see-all-btn">
                        <a href="{{ route('compare.remove') }}" class="btn--base">{{ __('All Clear') }}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-area">
            <div class="table-wrapper compare-table">
                <div class="table-responsive">
                    <div class="custom-table">
                        <div class="compare-list-wrapper">
                            <ul class="compare-list">
                                <li>{{ __('Facts and Features') }}</li>
                                <li>
                                    <a href="{{ route('compare.all.property') }}" class="compare-add-btn"><span>{{ __('Add New Properties') }}</span></a>
                                </li>
                                <li>{{ __('Type') }}</li>
                                <li>{{ __('Category') }}</li>
                                <li>{{ __('Subcategory') }}</li>
                                <li>{{ __('Quantity') }}</li>
                                <li>{{ __('Area') }}</li>
                                <li>{{ __('Rooms') }}</li>
                                <li>{{ __('Bedrooms') }}</li>
                                <li>{{ __('Bathrooms') }}</li>
                                <li>{{ __('Bathrooms Size') }}</li>
                                <li>{{ __('Garages') }}</li>
                                <li>{{ __('Garage Size') }}</li>
                                <li>{{ __('View') }}</li>
                            </ul>

                            @forelse ($properties as $item)
                                <ul class="compare-list">
                                    <li>{{ @$item->data?->language?->$default?->title ?? @$item->data?->language?->$default_lang?->title }}</li>
                                    <li>
                                        <div class="compare-property-wrapper">
                                            <div class="compare-property-thumb">
                                                <img src="{{ get_image(@$item->propertyImage[0]->image,'property-image') }}" alt="property">
                                            </div>
                                            <div class="compare-property-content">
                                                <span class="sub-title">{{ @$item->data?->language?->$default?->address ?? @$item->data?->language?->$default_lang?->address }}</span>
                                                <div class="d-flex">
                                                    @if (@$item->offer_price)
                                                        <h5 class="price"> <s class="text--danger"> {{ get_default_currency_symbol() }} {{ get_amount(@$item->price) }} </s></h5>
                                                        <h5 class="price "> {{ get_default_currency_symbol() }} {{ get_amount(@$item->offer_price) }} </h5>
                                                    @else
                                                        <h5 class="price"> {{ get_default_currency_symbol() }} {{ get_amount(@$item->price) }} </h5>
                                                    @endif

                                                </div>

                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        @if (@$item->type == 'FOR SALE')
                                            <span class="sale-badge">{{ __('FOR SALE') }}</span>
                                        @else
                                            <span class="sale-badge">{{ __('FOR RENT') }}</span>
                                        @endif
                                    </li>

                                    <li>{{ @$item->categoryData->data?->language?->$app_local?->name ?? @$item->categoryData->data?->language?->$default?->name }}</li>
                                    <li>{{ @$item->subcategoryData->data?->language?->$app_local?->name ?? @$item->subcategoryData->data?->language?->$default?->name }}</li>
                                    <li>{{ $item->qty ?? "N/A" }}</li>
                                    <li>{{ $item->area ?? "N/A" }}</li>
                                    <li>{{ $item->rooms ?? "N/A" }}</li>
                                    <li>{{ $item->bedrooms ?? "N/A" }}</li>
                                    <li>{{ $item->bathrooms ?? "N/A" }}</li>
                                    <li>{{ $item->bathrooms_sqft ?? "N/A" }} sqft</li>
                                    <li>{{ $item->garages ?? "N/A" }}</li>
                                    <li>{{ $item->garage_size ?? "N/A" }} sqft</li>
                                    <li>{{ $item->view ?? "N/A" }}</li>
                                    <li><a href="{{ route('compare.single.remove', $item->id) }}" type="button" class="btn--base bg--danger border-danger"><i class="las la-trash"></i> Clear</a></li>

                                </ul>
                            @empty
                                <div class="compare-empty-area">
                                    <p class="text-secondary">{{ __('No Property Found') }}</p>
                                </div>
                            @endforelse






                            {{-- <ul class="compare-list">
                                <li>You can add more properties here</li>
                                <li>
                                    <div class="compare-property-wrapper">
                                        <div class="compare-placeholder-thumb"></div>
                                        <div class="compare-property-content compare-placeholder-content">
                                            <div class="sub-title"></div>
                                            <div class="title"></div>
                                        </div>
                                    </div>
                                </li>
                            </ul> --}}


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



@endsection


@push("script")

@endpush
