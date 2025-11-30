<section class="featured-property-section pt-80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-12">
                <div class="section-header-wrapper center">
                    <div class="section-header">
                        <h2 class="section-title">{{ __('Check Out Our Featured Properties') }}</h2>
                        <div class="section-border"></div>
                        <p>{{ __('Luxury real estate is sometimes used as a way to store value, especially by foreigners') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="featured-property-slider">
            <div class="swiper-wrapper">
                @forelse ($featured_properties as $item)
                    <div class="swiper-slide">
                        <div class="featured-property-wrapper">
                            <div class="featured-property-thumb">
                                <img src="{{ isset($item->propertyImage[0]) ? get_image($item->propertyImage[0]->image, 'property-image') : asset(files_asset_path_basename("default")) }}" alt="banner">

                                @if (@$item->type == 'FOR SALE')
                                    <span class="sale-badge">{{ __('FOR SALE') }}</span>
                                @else
                                    <span class="sale-badge">{{ __('FOR RENT') }}</span>
                                @endif

                                @if (@$item->featured==1)
                                    <span class="feature-badge">{{ __('Featured') }}</span>
                                @endif
                            </div>
                            <div class="featured-property-content">
                                <h3 class="title"><a href="{{ route('property.details',$item->slug) }}"> {{  @$item->data?->language?->$default?->title ?? @$item->data?->language?->$default_lang?->title  }} </a></h3>
                                <span class="sub-title"> {{  @$item->data?->language?->$default?->address ?? @$item->data?->language?->$default_lang?->address  }}</span>
                                <p>{{ @$item->data?->language?->$default?->description ?? @$item->data?->language?->$default_lang?->description }}</p>
                                <ul class="property-widget-list">
                                    <li><i class="las la-bed"></i> {{ @$item->bedrooms }} Br</li>
                                    <li><i class="las la-shower"></i> {{ @$item->bathrooms }} Ba</li>
                                    <li><i class="las la-vector-square"></i> {{ @$item->sqft }} sq.Ft</li>
                                    <li><i class="las la-warehouse"></i> {{ @$item->garages }} Gr</li>
                                </ul>
                                @auth
                                    @php
                                        $favourite = DB::table('favourites')->where('user_id', auth()->user()->id)->where('property_id', $item->id)->exists();
                                    @endphp
                                @endauth
                                <div class="featured-property-footer-content">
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

                @endforelse

            </div>
            <div class="slider-prev slider-nav">
                <i class="las la-angle-left"></i>
            </div>
            <div class="slider-next slider-nav">
                <i class="las la-angle-right"></i>
            </div>
        </div>
    </div>
</section>

