
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::BANNER_SECTION);
    $banner_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
@endphp

<section class="banner-wrapper">
    <div class="banner-slider">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                @forelse ($banner_section->value?->items ?? [] as $item)
                    <div class="swiper-slide">
                        <div class="swiper-image" data-swiper-parallax-y="35%">
                            <div class="swiper-image-inner bg_img" data-background="{{ get_image(@$item->image,'site-section') }}">
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-xl-8">
                                            <div class="banner-content">
                                                <h1 class="title">{{  @$item->language->$default->title ?? $item->language->$default_lang->title}}</h1>
                                                <p> {{ Str::words(@$item->language->$default->description ?? @$item->language->$default_lang->description, 25, '...') }} </p>
                                                <div class="section-border"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <span> {{ __('No Data Found') }} </span>
                @endforelse

            </div>
        </div>
    </div>
    <div class="banner-tab-wrapper">
        <div class="container">
            <form action="{{ route('banner.filter') }}" method="GET">
                @csrf
                <div class="banner-tab">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link sale active" id="sale-tab" data-bs-toggle="tab" data-bs-target="#sale" type="button" role="tab" aria-controls="sale" aria-selected="false"><i class="las la-hospital"></i> {{__('FOR SALE')}}</button>
                            <button class="nav-link rent" id="rent-tab" data-bs-toggle="tab" data-bs-target="#rent" type="button" role="tab" aria-controls="rent" aria-selected="true"><i class="las la-industry"></i> {{ __('FOR RENT') }}</button>
                        </div>
                    </nav>
                    <input type="hidden" name="search_type" value="FOR SALE" id="search_type">

                    <div class="tab-content" id="nav-tabContent">

                        <div class="tab-pane show active" id="sale" role="tabpanel" aria-labelledby="sale-tab">
                            <div class="banner-form-wrapper">
                                <div class="banner-form">
                                    {{-- <form class="banner-form"> --}}
                                    <div class="form-group">
                                        <input type="text" name="title" class="form--control" placeholder="{{ __('Enter Title') }}">
                                    </div>
                                    <div class="form-group">
                                        <select class="form--control nice-select" name="category">
                                            <option value="">{{ __('Property type') }}</option>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->slug }}"> {{ @$item->data?->language?->$default?->name ?? @$item->data?->language?->$default_lang?->name }} </option>
                                            @endforeach

                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="location-icon"><i class="las la-map-marker-alt"></i></label>
                                        <input type="text" name="country" class="form--control" placeholder="{{ __('Location') }}">
                                    </div>
                                    <div class="form-group">
                                        <div class="price-input form--control">{{ __('Amount') }}</div>
                                        <div class="widget-range-area">
                                            <div class="slider-range"></div>
                                            <div class="price-range">
                                                <input type="text" class="amount" readonly>
                                                <input type="hidden" name="min_price" value="12.00">
                                                <input type="hidden" name="max_price" value="15000.00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn--base w-100">{{ __('Search') }}</button>
                                    </div>
                                    {{-- </form> --}}
                                </div>
                            </div>



                            <div class="advanced-options-wrapper">
                                <div class="arrow-thumb">
                                    <img src="assets/images/element/arrow.png" alt="element">
                                </div>
                                <button type="button" class="advanced-options-btn">{{ __('Advanced Options') }}</button>
                                <div class="advanced-form-wrapper" style="width: 100%">
                                    <h4 class="main-title">{{ __('Amenities') }}</h4>
                                    <div class="advanced-form">
                                        {{-- <form class="advanced-form"> --}}
                                        <div class="advanced-checkbox-wrapper">

                                            @forelse ($amenities as $item)
                                                <div class="form-group">
                                                    <div class="custom-check-group">
                                                        <input name="amenities[]" type="checkbox" id="{{ $item->id }}" value="{{ $item->id }}">
                                                        <label for="{{ $item->id }}">{{ @$item->data?->language?->$default?->name ?? @$item->data?->language?->$default_lang?->name }}</label>
                                                    </div>
                                                </div>
                                            @empty

                                            @endforelse

                                        </div>
                                        <div class="advanced-feature-wrapper">
                                            <div class="form-group">
                                                <label>{{ __('Bedrooms') }}</label>
                                                <select class="form--control" name="bedrooms">
                                                    <option value="">{{ __('Bedrooms') }}</option>
                                                    <?php for ($i = 1; $i <= 50; $i++): ?>
                                                        <option value="<?= $i ?>"><?= $i ?></option>
                                                    <?php endfor; ?>
                                                </select>

                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('Bathrooms') }}</label>
                                                <select class="form--control" name="bathrooms">
                                                    <option value="">{{ __('Bathrooms') }}</option>
                                                    <?php for ($i = 1; $i <= 50; $i++): ?>
                                                        <option value="<?= $i ?>"><?= $i ?></option>
                                                    <?php endfor; ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('Year built') }}</label>

                                                <select class="form--control" name="year_build">
                                                    <option value="">{{ __('Year built') }}</option>
                                                    <?php
                                                    for ($year = (int)date('Y'); 1900 <= $year; $year--): ?>
                                                        <option value="<?=$year;?>"><?=$year;?></option>
                                                    <?php endfor; ?>
                                                    </select>

                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('Built-up Area') }}</label>
                                                <input type="text" name="city" class="form--control" placeholder="{{ __('Enter Keyword') }}">
                                            </div>
                                        </div>
                                        <div class="filter-btn text-end pt-20">
                                            <button type="submit" class="btn--base">{{ __('Filter') }}</button>
                                            <button  class="btn--base bg--danger border--danger">{{ __('Clear') }}</button>
                                        </div>
                                        {{-- </form> --}}
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
