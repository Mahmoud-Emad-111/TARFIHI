@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::ANNOUNCEMENT_SECTION);
    $announcements_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
    $announcements = App\Models\Frontend\Announcement::orderByDesc("id")->get();
@endphp

<section class="blog-section ptb-80">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">
                <div class="section-header-wrapper">
                    <div class="section-header">
                        <h2 class="section-title">{{ $announcements_section?->value?->language?->$default->heading ?? $announcements_section?->value?->language?->$default_lang->heading }}</h2>
                        <div class="section-border"></div>
                        <p>{{ $announcements_section?->value?->language?->$default->sub_heading ?? $announcements_section?->value?->language?->$default_lang->sub_heading }}</p>
                    </div>
                    <div class="see-all-btn">
                        <a href="blog.html" class="btn--base">{{ __('See All Blogs') }} <i class="las la-chevron-circle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mb-30-none">
            @forelse ($announcements as $item)
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-30">
                    <div class="blog-item">
                        <div class="blog-thumb">
                            <img src="{{ get_image($item->data->image, 'site-section') }}" alt="blog">
                            <span class="category">{{ @$item->category?->name?->language?->$default?->name ?? @$item->category?->name?->language?->$default_lang?->name }}</span>
                        </div>
                        <div class="blog-content">
                            <span class="date">{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</span>
                            <h4 class="title"><a href="{{ route('blogs.details', encrypt($item->id) ) }}">{{ Str::limit($item->data->language?->$default?->title ?? $item->data->language?->$default_lang?->title, 50, '....')  }}</a></h4>
                            <p>{!! Str::limit($item->data->language?->$default?->description ?? $item->data->language?->$default_lang?->description, 100, '....')  !!}</p>
                            <div class="blog-btn">
                                <a href="{{ route('blogs.details', encrypt($item->id) ) }}" class="custom-btn">{{ __('Read More') }} <i class="las la-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty

            @endforelse





        </div>
    </div>
</section>
