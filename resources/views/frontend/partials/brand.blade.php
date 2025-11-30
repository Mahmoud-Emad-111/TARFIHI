
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::BRAND_SECTION);
    $brand_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
@endphp

<section class="brand-section ptb-60">
    <div class="container">
        <div class="brand-slider">
            <div class="swiper-wrapper">
                @forelse ($brand_section?->value?->items as $item)
                    <div class="swiper-slide">
                        <div class="brand-item">
                            <img src="{{ get_image(@$item->image ?? '',"site-section") }}" alt="brand">
                        </div>
                    </div>
                @empty
                    <div><span class="text-center text">{{ __("No Data Found") }}</span></div>
                @endforelse


            </div>
        </div>
    </div>
</section>

