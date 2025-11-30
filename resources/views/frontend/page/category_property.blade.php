@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@extends('frontend.layouts.master')

@push("css")

@endpush

@section('content')

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Inner Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="inner-banner-section bg_img" data-background="{{ asset('frontend/images/banner/banner-1.jpg') }}">
    <div class="container">
        <div class="col-xl-12">
            <div class="inner-banner-content">
                <h1 class="title">{{ __('Properties') }}</h1>
            </div>
        </div>
    </div>
</section>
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
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Properties') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>


<section class="property-section ptb-80">
    <div class="container">
        <div class="row justify-content-center mb-30-none">

            <div class="col-xl-8 col-lg-7 mb-30">
                <div class="row justify-content-center mb-30-none">

                    @forelse ($properties as $item)
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-30">
                            <div class="property-item">
                                <div class="property-thumb-wrapper">
                                    <div class="property-thumb-slider">
                                        <div class="swiper-wrapper">
                                            @foreach ($item->propertyImage ?? [] as $images)
                                                <div class="swiper-slide">
                                                    <div class="property-thumb">
                                                        <img src="{{ get_image(@$images->image,'property-image') }}" alt="property">
                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>
                                        <div class="swiper-pagination"></div>
                                        <div class="slider-prev slider-nav">
                                            <i class="las la-angle-left"></i>
                                        </div>
                                        <div class="slider-next slider-nav">
                                            <i class="las la-angle-right"></i>
                                        </div>
                                    </div>
                                    @if (@$item->type == 'FOR SALE')
                                        <span class="sale-badge">{{ __('For Sale') }}</span>
                                    @else
                                        <span class="sale-badge">{{ __('For Rent') }}</span>
                                    @endif

                                    @if (@$item->featured==1)
                                        <span class="feature-badge">{{ __('Featured') }}</span>
                                    @endif
                                </div>
                                <div class="property-content-wrapper">
                                    <div class="property-content">
                                        <h3 class="title"><a href="{{ route('property.details',$item->slug) }}">{{ @$item->data?->language?->$default->title ?? @$item->data?->language?->$default_lang->title }}</a></h3>
                                        <span class="sub-title">{{ @$item->data?->language?->$default->address ?? @$item->data?->language?->$default_lang->address }}</span>
                                        <ul class="property-widget-list">
                                            <li><i class="las la-bed"></i> {{ @$item->bedrooms }}  Br</li>
                                            <li><i class="las la-shower"></i> {{ @$item->bathrooms }} Ba</li>
                                            <li><i class="las la-vector-square"></i> {{ @$item->sqft }} sq.Ft</li>
                                            <li><i class="las la-warehouse"></i> {{ @$item->garages }} Gr</li>
                                        </ul>
                                    </div>
                                    @auth
                                        @php
                                            $favourite = DB::table('favourites')->where('user_id', auth()->user()->id)->where('property_id', $item->id)->exists();
                                        @endphp
                                    @endauth
                                    <div class="property-content-footer">
                                        <div>
                                            <span class="price"> <s class="text--danger"> {{ get_default_currency_symbol() }} {{ get_amount(@$item->price) }} </s></span>
                                            <span class="price"> {{ get_default_currency_symbol() }} {{ get_amount(@$item->offer_price) }}</span>
                                        </div>
                                        <div class="property-content-footer-btn">
                                            @if ($favourite ?? [])
                                                <a href="{{ route('property.favorite', $item->id) }}" class="favorite">
                                                    <i class="las la-heart" style="color: red;"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('property.favorite', $item->id) }}" class="favorite">
                                                    <i class="lar la-heart"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('compare.property',$item->id) }}"><i class="las la-exchange-alt"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty

                    @endforelse


                    {{-- {{ $properties->links() }} --}}

                </div>
            </div>
        </div>
    </div>
</section>



@endsection


@push("script")
    <script>

        $(".slider-range").slider({
            range: true,
            min: 12.00,
            max: 15000.00,
            values: [12.00, 15000.00],
            slide: function (event, ui) {
                $(".amount").val("$" + ui.values[0] + " - $" + ui.values[1]);
                $('input[name=min_price]').val(ui.values[0]);
                $('input[name=max_price]').val(ui.values[1]);
            },
            change: function () {
                var brand = [];
                var min = $('input[name="min_price"]').val();
                var max = $('input[name="max_price"]').val();
                $('.brand-filter input:checked').each(function () {
                    brand.push(parseInt($(this).attr('value')));
                });

                var category_id = $(document).find('.filter-category li a.active').data('id');
            }
        });

        $(".amount").val("$" + $(".slider-range").slider("values", 0) + " - $" + $(".slider-range").slider("values", 1));

    </script>
@endpush
