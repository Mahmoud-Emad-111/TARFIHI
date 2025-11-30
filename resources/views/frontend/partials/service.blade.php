@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::SERVICES_SECTION);
    $service_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
@endphp

<section class="service-section bg--gray ptb-80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">
                <div class="section-header-wrapper center">
                    <div class="section-header">
                        <h2 class="section-title">{{ $service_section?->value?->language?->$default->sub_heading ?? $service_section?->value?->language?->$default_lang->sub_heading }}</h2>
                        <div class="section-border"></div>
                        <p>{{ $service_section?->value?->language?->$default->heading ?? $service_section?->value?->language?->$default_lang->heading }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mb-30-none">
            @forelse ($service_section->value->items as $item)
                <div class="col-xl-4 col-lg-6 col-md-6 mb-30">
                    <div class="service-item">
                        <div class="service-icon">
                            <img src="{{ get_image(@$item->image ?? '',"site-section") }}" alt="">
                        </div>
                        <div class="service-content">
                            <h4 class="title"><a href="#0">{{  @$item->language?->$default?->title ?? $item->language?->$default_lang?->title }} </a></h4>
                            <p>{{  @$item->language?->$default?->description ?? $item->language?->$default_lang?->description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <span>{{ __('No Data Found') }}</span>
            @endforelse


        </div>
    </div>
</section>
