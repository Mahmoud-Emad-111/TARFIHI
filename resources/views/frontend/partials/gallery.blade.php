@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::GALLERY_SECTION);
    $gallery_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
@endphp

<section class="gallery-section ptb-80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">
                <div class="section-header-wrapper center">
                    <div class="section-header">
                        <h2 class="section-title">{{ $gallery_section->value?->language->$default->section_title ?? $gallery_section->value?->language->$default_lang->section_title }}</h2>
                        <div class="section-border"></div>
                        <p>{{ $gallery_section->value?->language->$default->title ?? $gallery_section->value?->language->$default_lang->title }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-xl-5 col-lg-6 col-md-6 mb-30">
                <div class="gallery-item">
                    @foreach (array_slice((array)$gallery_section?->value?->items,0,1) as $item )
                        <a class="img-popup" data-rel="lightcase:myCollection" href="{{ get_image($item->image, 'site-section') }}">
                            <div class="gallery-thumb big">
                                <img src="{{ get_image($item->image, 'site-section') }}" alt="gallery">
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="col-xl-7 col-lg-6 col-md-6 mb-30">
                <div class="row mb-30-none">
                    @forelse (array_slice((array)$gallery_section?->value?->items,1) as $item)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-30">
                            <div class="gallery-item">
                                <a class="img-popup" data-rel="lightcase:myCollection" href="{{ get_image($item->image, 'site-section') }}">
                                    <div class="gallery-thumb">
                                        <img src="{{ get_image($item->image, 'site-section') }}" alt="gallery">
                                    </div>
                                </a>
                            </div>
                        </div>
                    @empty
                        <span class="d-block text-center"> {{ __('No Data Found') }}</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
