@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp
@push('css')

@endpush

@section('content')

<section class="banner-wrapper">

    @include('frontend.partials.banner')

    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    {{-- @include('frontend.partials.banner') --}}
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Property
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <section class="property-section pt-80">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12">
                    <div class="section-header-wrapper">
                        <div class="section-header">
                            <h2 class="section-title">{{ __('Search Results') }} </h2>
                            <div class="section-border"></div>
                            <p>{{ __('Luxury real estate is sometimes used as a way to store value, especially by foreigners') }}</p>
                        </div>
                        <div class="see-all-btn">
                            <a href="{{ route('properties') }}" class="btn--base">{{ __('See All Properties') }} <i class="las la-chevron-circle-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row justify-content-center mb-30-none mb-2">

                @forelse ($properties as $item)
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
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
                                    <span class="sale-badge">{{ __('FOR SALE') }}</span>
                                @else
                                    <span class="sale-badge">{{ __('FOR RENT') }}</span>
                                @endif

                                @if (@$item->featured==1)
                                    <span class="feature-badge">{{ __('Featured') }}</span>
                                @endif
                            </div>
                            <div class="property-content-wrapper">
                                <div class="property-content">
                                    <h3 class="title"><a href="{{ route('property.details',$item->slug) }}">{{ @$item->data?->language?->$default?->title ?? @$item->data?->language?->$default_lang?->title }}</a></h3>
                                    <span class="sub-title">{{ @$item->data?->language?->$default?->address ?? @$item->data?->language?->$default_lang?->address }}</span>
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

                                        @if (@$item->offer_price)
                                            <span class="price"> <s class="text--danger"> {{ get_default_currency_symbol() }} {{ get_amount(@$item->price) }} </s></span>
                                            <span class="price "> {{ get_default_currency_symbol() }} {{ get_amount(@$item->offer_price) }} </span>
                                        @else
                                            <span class="price"> {{ get_default_currency_symbol() }} {{ get_amount(@$item->price) }} </span>
                                        @endif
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
                        <div class="my-5">
                            <h6 class="text-center">{{ __('Result Not Found') }}</h6>
                        </div>
                    @endforelse

                    @php
                        $auth_status = auth()->guard("web")->check();
                    @endphp




            </div>
        </div>
    </section>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        End Property
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->





</section>



@endsection


@push("script")
    <script>



        $(document).ready(function () {
            // Get initial values from the hidden inputs or set defaults
            var minPrice = parseFloat($('input[name="min_price"]').val());
            var maxPrice = parseFloat($('input[name="max_price"]').val());

            // Initialize the slider with the retrieved values
            $(".slider-range").slider({
                range: true,
                min: 12.00,
                max: 15000.00,
                values: [minPrice, maxPrice], // Set initial slider values
                slide: function (event, ui) {
                    // Update the amount display and hidden inputs on slide
                    $(".amount").val("$" + ui.values[0] + " - $" + ui.values[1]);
                    $('input[name="min_price"]').val(ui.values[0]);
                    $('input[name="max_price"]').val(ui.values[1]);
                },
                change: function () {
                    // Additional actions on slider value change (e.g., AJAX)
                    var brand = [];
                    var min = $('input[name="min_price"]').val();
                    var max = $('input[name="max_price"]').val();
                    $('.brand-filter input:checked').each(function () {
                        brand.push(parseInt($(this).attr('value')));
                    });

                    var category_id = $(document).find('.filter-category li a.active').data('id');
                }
            });

            // Set the initial display for the amount input
            $(".amount").val(
                "$" +
                $(".slider-range").slider("values", 0) +
                " - $" +
                $(".slider-range").slider("values", 1)
            );
        });





        $('.rent').click(function () {
            $('#search_type').val('FOR RENT');
        });

        $('.sale').click(function () {
            $('#search_type').val('FOR SALE');
        });

        $(document).ready(function () {
            $('.clearButton').click(function () {
                // Clear all input and textarea fields in the form
                $('#filterForm').find('input, textarea').val('');

                $('#filterForm').find('input[type="text"], input[type="email"], input[type="password"], textarea').val('');
                $('#filterForm').find('select').prop('selectedIndex', 0); // Reset select to the first option
                $('#filterForm').find('input[type="checkbox"]').prop('checked', false); // Uncheck all checkboxes


            });
        });


    </script>
@endpush
