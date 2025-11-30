
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::TESTIMONIALS_SECTION);
    $testiminials_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
@endphp

<section class="testimonial-section pt-80">
    <div class="container">
        <div class="row align-items-center mb-30-none">
            <div class="col-xl-6 col-lg-6 mb-30">
                <div class="testimonial-thumb">
                    <img src="{{ get_image(@$testiminials_section->value->image ?? '',"site-section") }}" alt="element">
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 mb-30">
                <div class="section-header-wrapper">
                    <div class="section-header">
                        <h2 class="section-title">{{ $testiminials_section?->value?->language?->$default->title ?? $testiminials_section?->value?->language?->$default_lang->title }}</h2>
                        <div class="section-border"></div>
                        <p>{{ $testiminials_section?->value?->language?->$default->heading ?? $testiminials_section?->value?->language?->$default_lang->heading }}</p>
                    </div>
                </div>
                <div class="testimonial-slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                          @forelse (@$testiminials_section->value->items as $item)
                            <div class="swiper-slide">
                                <div class="swiper-image" data-swiper-parallax-y="35%">
                                    <div class="swiper-image-inner">
                                        <div class="testimonial-item">
                                            <div class="testimonial-content">
                                                <h4 class="title">{{  @$item->language?->$default?->details ?? $item->language?->$default_lang?->details }}</h4>
                                                {{-- <p>{{ @$item->language?->$default?->testimonials_title ?? $item->language?->$default_lang?->testimonials_title }}</p> --}}
                                                <div class="testimonial-user-wrapper">
                                                    <div class="testimonial-user-thumb">
                                                        <img src="{{ get_image(@$item->image ?? '',"site-section") }}" alt="client">
                                                    </div>
                                                    <div class="testimonial-user-content">
                                                        <h5 class="title">{{  @$item->language?->$default?->name ?? $item->language?->$default_lang?->name }}</h5>
                                                        <span class="sub-title">/ {{  @$item->language?->$default?->testimonials_title ?? $item->language?->$default_lang?->testimonials_title }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          @empty
                          <div class="no-data-found">
                              <span class="text-center text--danger">{{ __('No Data Found') }}</span>
                          </div>
                          @endforelse



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
