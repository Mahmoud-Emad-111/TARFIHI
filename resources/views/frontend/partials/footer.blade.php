@php
    $useful_link = App\Models\Admin\UsefulLink::orderBy('id')->where('status',1)->get();
    $footer_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::FOOTER_SECTION);
    $footer = App\Models\Admin\SiteSections::getData($footer_slug)->first();
    $default = selectedLang();
    $default_lang = system_default_lang();

@endphp

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Footer
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<footer class="footer-section section--bg pt-60 pb-20">
    <div class="container">
        <div class="footer-top-area">
            <div class="footer-widget-wrapper">
                <div class="footer-widget">
                    <div class="footer-logo">
                        <a class="site-logo site-title" href="{{ url('/') }}"><img src="{{ get_logo($basic_settings) }}" data-white_img="{{ get_logo($basic_settings,'white') }}"
                            data-dark_img="{{ get_logo($basic_settings,'dark') }}" alt="site-logo">
                        </a>
                    </div>

                    <p> {{ @$footer->value->contact?->language?->$default?->heading ?? @$footer->value->contact?->language?->$default_lang?->heading }} </p>
                </div>
                @php
                    $categories = App\Models\Admin\Category::orderBy('id')->where('status',1)->get();
                @endphp
                <div class="footer-widget mx-5">
                    <h4 class="widget-title">{{ __('Popular Category') }}</h4>
                    <ul class="footer-list">
                        @forelse ($categories as $item)
                            <li><a href="{{ route('footer.category.link',['category_id'=>$item->id]) }}">{{ $item->data?->language?->$default?->name ?? $item->data?->language?->$default_lang?->name }}</a></li>
                        @empty

                        @endforelse

                    </ul>
                    <div class="footer-more-btn-area">
                        <button type="button" class="footer-more-btn">
                          <span class="more-text">{{__('More')}}</span>
                          <span class="less-text">{{__('Less')}}</span>
                        </button>
                    </div>
                </div>
                {{-- <div class="footer-widget">
                    <h4 class="widget-title">ADEstate Markets</h4>
                    <ul class="footer-list">
                        <li><a href="#0">Los Angeles Offices</a></li>
                        <li><a href="#0">Las Vegas Apartments</a></li>
                        <li><a href="#0">Sacramento Townhome</a></li>
                        <li><a href="#0">San Francisco Offices</a></li>
                        <li><a href="#0">Philadelphia Apartments</a></li>
                        <li><a href="#0">Philadelphia Townhome</a></li>
                    </ul>
                    <div class="footer-more-btn-area">
                        <button type="button" class="footer-more-btn">
                          <span class="more-text">More</span>
                          <span class="less-text">Less</span>
                        </button>
                    </div>
                </div> --}}
                <div class="footer-widget">
                    <h4 class="widget-title">{{ __('Quick Links') }}</h4>
                    <ul class="footer-list">
                        @foreach ($useful_link as $key=> $data)
                            {{-- <li><a href="{{ setRoute('useful.link',$data->slug) }}">{{ @$data->title->language->$default->title ?? $data->title->language->$default_lang->title }} </a></li> --}}
                            <li><a href="{{ route('useful.link',$data->slug) }}">{{ @$data->title->language->$default->title ?? $data->title->language->$default_lang->title }} </a></li>
                        @endforeach

                    </ul>
                    <div class="footer-more-btn-area">
                        <button type="button" class="footer-more-btn">
                          <span class="more-text">{{ __('More') }}</span>
                          <span class="less-text">{{ __('Less') }}</span>
                        </button>
                    </div>
                </div>
                <div class="footer-widget">
                    <h4 class="widget-title">{{ __('Subscribe') }}</h4>
                    <form action="{{ route('frontend.subscribe') }}" method="post" class="subscribe-form">
                        @csrf
                        <div class="form-group">
                            <label class="subscribe-icon"><i class="fa fa-user"></i></label>
                            <input name="name" type="text" class="form--control" placeholder="{{ __('Full Name') }}">
                        </div>
                        <div class="form-group">
                            <label class="subscribe-icon"><i class="fa fa-envelope"></i></label>
                            <input name="email" type="email" class="form--control" placeholder="{{ __('Your Email Address...') }}">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn--base w-100">{{ __('Subscribe') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-bottom-area">
            <div class="copyright-area">
                <p>{{ @$footer->value->contact->language?->$default?->copyright ?? $footer->value->contact?->language?->$default_lang?->copyright }}</p>
            </div>
            <div class="social-area">
                <ul class="footer-social">
                    @forelse ($footer->value->contact->social_links as $item)
                        <li><a href="{{ $item->link }}"><i class="{{ $item->icon }}"></i></a></li>
                    @empty

                    @endforelse

                </ul>
            </div>
        </div>
    </div>
</footer>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Footer
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

