<section class="property-section ptb-80 bg--gray">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">
                <div class="section-header-wrapper center">
                    <div class="section-header">
                        <h2 class="section-title">{{ __('Recently Viewed Properties') }}</h2>
                        <div class="section-border"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="property-slider swiper">
            <div class="swiper-wrapper">

                @forelse ($recently_viewed as $item)
                <div class="swiper-slide">
                    <div class="property-item">
                        <div class="property-thumb-wrapper">
                            <div class="property-thumb-slider">
                                <div class="swiper-wrapper">
                                    @foreach ($item->propertyImage ?? [] as $images)
                                        <div class="swiper-slide">
                                            <div class="property-thumb">
                                                <img src="{{ isset($images->image) && !empty($images->image) ? get_image($images->image, 'property-image') : asset(files_asset_path_basename("default")) }}" alt="property">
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
                                <h3 class="title"><a href="{{ route('property.details',$item->slug) }}">{{ $item->data?->language?->$default?->title ?? $item->data?->language?->$default_lang?->title }}</a></h3>
                                <span class="sub-title">{{ $item->data?->language?->$default?->address ?? $item->data?->language?->$default_lang?->address }}</span>
                                <ul class="property-widget-list">
                                    <li><i class="las la-bed"></i> {{ @$item->bedrooms }}  Br</li>
                                    <li><i class="las la-shower"></i> {{ @$item->bathrooms }} Ba</li>
                                    <li><i class="las la-vector-square"></i> {{ @$item->sqft }} sq.Ft</li>
                                    <li><i class="las la-warehouse"></i> {{ @$item->garages }} Gr</li>
                                </ul>
                            </div>
                            {{-- <div class="property-content-footer">
                                <span class="price">$1.250.000</span>
                                <div class="property-content-footer-btn">
                                    <a href="#0"><i class="lar la-heart"></i></a>
                                    <a href="#0"><i class="las la-exchange-alt"></i></a>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
                @empty

                @endforelse

            </div>

        </div>

    </div>
</section>





