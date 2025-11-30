
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::AGENT_SECTION);
    $agent_section = App\Models\Admin\SiteSections::getData($section_slug)->first();
@endphp

<section class="team-section pt-80">
    <div class="team-element-one">
        <img src="{{ asset('frontend/images/element/left-pattern.png') }}" alt="element">
    </div>
    <div class="team-element-two">
        <img src="{{ asset('frontend/images/element/right-pattern.png') }}" alt="element">
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">
                <div class="section-header-wrapper center">
                    <div class="section-header">
                        <h2 class="section-title">
                            {{ $agent_section?->value?->language?->$default->title ?? $agent_section?->value?->language?->$default_lang->title  }}

                        </h2>
                        <div class="section-border"></div>
                        <p>{{ $agent_section?->value?->language?->$default->heading ?? $agent_section?->value?->language?->$default_lang->heading  }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="team-wrapper">
            <div class="row justify-content-center mb-30-none">

                @forelse ($agent_section->value?->items ?? [] as $item)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-30">
                        <div class="team-item">
                            <div class="team-thumb">
                                <img src="{{ get_image($item->image, 'site-section') }}" alt="team">
                            </div>
                            <div class="team-content">
                                <h5 class="title"><a href="#0">{{  @$item->language?->$default?->name ?? $item->language?->$default_lang?->name}}</a></h5>
                                <span class="sub-title">{{  @$item->language?->$default?->agent_title ?? $item->language?->$default_lang?->agent_title}}</span>
                                <div class="team-review">
                                    <span class="ratings">{{  @$item->language?->$default?->average_rating ?? $item->language?->$default_lang?->average_rating}}/5</span>
                                    <span class="ratings-icon">
                                        @php
                                            $rating = @$item->language?->$default?->rating ?? $item->language?->$default_lang?->rating;
                                        @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $rating ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                    </span>

                                    <span class="reviews">({{  @$item->language?->$default?->review ?? $item->language?->$default_lang?->review}} {{ __('reviews') }})</span>
                                </div>
                                <ul class="team-social">
                                    @foreach ($item->social_links ?? [] as $link)
                                        <li><a href="{{ $link->link ?? '#' }}"><i class="{{ $link->icon ?? 'far fa-grin-alt' }}"></i></a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty

                @endforelse


            </div>

            <div class="team-action-area">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-8">
                        <div class="team-action-wrapper">
                            <div class="team-action-content">
                                <h4 class="title">{{ $agent_section?->value?->language?->$default->bottom_heading ?? $agent_section?->value?->language?->$default_lang->bottom_heading  }}</h4>
                                <p>{{ $agent_section?->value?->language?->$default->bottom_title ?? $agent_section?->value?->language?->$default_lang->bottom_title  }}</p>
                            </div>
                            <div class="team-action-btn">

                                @auth
                                <a href="{{ route('user.dashboard') }}" class="btn--base">
                                    {{ $agent_section?->value?->language?->$default->button_name ?? $agent_section?->value?->language?->$default_lang->button_name  }}
                                </a>
                                @else
                                <a href="#" class="btn--base header-account-bar">
                                    {{ $agent_section?->value?->language?->$default->button_name ?? $agent_section?->value?->language?->$default_lang->button_name  }}
                                </a>
                                @endauth
                            </div>
                            <div class="team-action-icon">
                                <i class="las la-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
