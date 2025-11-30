@php
    $breadcrumd_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::BREADCRUMB_SECTION);
    $breadcrum = App\Models\Admin\SiteSections::getData( $breadcrumd_slug)->first();
@endphp
<section class="inner-banner-section bg_img" data-background="{{ get_image(@$breadcrum->value->images->banner_image,'site-section') }}">
    <div class="container">
        <div class="col-xl-12">
            <div class="inner-banner-content">
                <h1 class="title">{{ __($page_title) }}</h1>
            </div>
        </div>
    </div>
</section>



