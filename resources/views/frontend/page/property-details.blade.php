@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@extends('frontend.layouts.master')

@push("css")

@endpush


@push("meta")
    @php
        $meta_description = Str::limit(strip_tags($properties->data?->language?->en?->description), 150);
        $meta_title = $properties->data->language->en->title ?? $page_title ?? 'Default Title';
        $meta_image = isset($properties->propertyImage[0])
            ? get_image($properties->propertyImage[0]->image, 'property-image')
            : asset(files_asset_path_basename('default'));
    @endphp

    <!-- Open Graph for Facebook & LinkedIn -->
    <meta property="og:title" content="{{ $meta_title }}" />
    <meta property="og:description" content="{{ $meta_description }}" />
    <meta property="og:image" content="{{ $meta_image }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />


@endpush

@section('content')

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Inner Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@include('frontend.partials.breadcrumb')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Inner Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start breadcrumb
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-8 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Property') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End breadcrumb
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

@php
    $auth_status = auth()->guard("web")->check();
@endphp

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Property Details
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="property-details-section pt-80">
    <div class="container">
        <div class="row justify-content-center mb-30-none">
            <div class="col-xl-8 col-lg-7 mb-30">
                <div class="property-details-item">
                    <div class="property-details-content-wrapper">
                        <div class="property-details-content-top">
                            <div class="left">
                                @if (@$properties->type == 'FOR SALE')
                                    <span class="sale-badge">{{ __('For Sale') }}</span>
                                @else
                                    <span class="sale-badge">{{ __('For Rent') }}</span>
                                @endif

                                @if (@$properties->featured==1)
                                    <span class="feature-badge">{{ __('Featured') }}</span>
                                @endif

                                <span class="date"><i class="las la-clock"></i> {{ $properties->created_at->diffForHumans() }}</span>
                                <span class="view"><i class="las la-eye"></i> {{ @$properties->view }}</span>
                            </div>
                            @auth
                                @php
                                    $favourite = DB::table('favourites')->where('user_id', auth()->user()->id)->where('property_id', $properties->id)->exists();
                                @endphp
                            @endauth
                            <div class="right">
                                <div class="property-widget-btn">
                                    @if (auth()->check() && $properties->user_id != auth()->id())
                                        <a class="share report-btn" data-id="{{ $properties->id }}"><i class="las la-flag"></i> {{ __('Report') }}</a>
                                    @endif

                                    @if ($favourite ?? [])
                                        <a href="{{ route('property.favorite', $properties->id) }}" class="favorite">
                                            <i class="las la-heart" style="color: red;"></i> {{ __('Save') }}
                                        </a>
                                    @else
                                        @if (auth()->check() && $properties->user_id != auth()->id())
                                            <a href="{{ route('property.favorite', $properties->id) }}" class="favorite">
                                                <i class="lar la-heart"></i> {{ __('Save') }}
                                            </a>
                                        @endif
                                    @endif
                                    <a href="{{ route('compare.property',$properties->id) }}" class="share"><i class="las la-exchange-alt"></i> {{ __('Compare') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="property-details-content-center">
                            <h2 class="title"> {{  $properties->data?->language?->$default?->title ?? $properties->data?->language?->$default_lang?->title  }}</h2>
                            <h4 class="price">{{ get_default_currency_symbol() }} {{ get_amount($properties->price) }}</h4>
                        </div>
                        <div class="property-details-content-bottom">
                            <span class="location"><i class="las la-map-marker-alt"></i> {{ $properties->data?->language?->$default?->address ?? $properties->data?->language?->$default_lang?->address }}</span>
                            <span class="size">{{ get_default_currency_symbol() }} {{ get_amount(@$properties->per_sqft_price) }}/SqFt</span>
                        </div>
                    </div>
                    <div class="property-details-thumb-wrapper">
                        <div class="property-thumb-overlay">
                            <div class="share-area">
                                <div class="share-icon">
                                    <i class="fas fa-share-alt"></i>
                                </div>
                                <ul class="social-list">
                                    @foreach (@$socialShare ?? [] as $socialShare)
                                        @if ($socialShare->slug == 'whatsapp')
                                            <li><a href="https://wa.me/?text={{ urlencode($meta_title . ' ' . url()->current()) }}" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
                                        @endif
                                        @if ($socialShare->slug == 'twitter')
                                            <li><a href="https://twitter.com/intent/tweet?text={{ urlencode($meta_title) }}&url={{ urlencode(url()->current()) }}" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                        @endif
                                        @if ($socialShare->slug == 'linkedin')
                                            <li><a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                                        @endif
                                        @if ($socialShare->slug == 'facebook')
                                            <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                        @endif
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                        <div class="property-details-thumb-slider swiper-container">
                            <div class="swiper-wrapper">
                                @foreach ($properties->propertyImage as $images)
                                    <div class="swiper-slide">
                                        <div class="propert-details-big-thumb">
                                            <img src="{{ get_image(@$images->image,'property-image') }}" alt="{{ @$images->image }}">
                                        </div>
                                    </div>
                                @endforeach


                            </div>
                            <div class="slider-prev slider-nav">
                                <i class="las la-angle-left"></i>
                            </div>
                            <div class="slider-next slider-nav">
                                <i class="las la-angle-right"></i>
                            </div>
                        </div>
                        <div thumbsSlider="" class="property-details-small-thumb-slider swiper-container mt-10">

                            <div class="swiper-wrapper">
                                @foreach ($properties->propertyImage as $images)
                                    <div class="swiper-slide">
                                        <div class="propert-details-small-thumb">
                                            <img src="{{ get_image(@$images->image,'property-image') }}" alt="">
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                    <div class="property-description-content">
                        <h4 class="title">{{ __('Description') }}</h4>
                        <p> {{ $properties->data?->language?->$default?->description ?? $properties->data?->language?->$default_lang?->description }}</p>
                    </div>


                    <div class="property-feature-content-wrapper">
                        <h4 class="title">{{ __('Facts and Features') }}</h4>
                        <div class="property-feature-item-wrapper">
                            <div class="property-feature-item">
                                <div class="property-feature-icon">
                                    <i class="las la-solar-panel"></i>
                                </div>
                                <div class="property-feature-content">
                                    <span class="sub-title">{{ __('Type') }}</span>
                                    <h6 class="title">{{ @$properties->categoryData->data?->language?->$default->name ??  @$properties->categoryData->data?->language?->$default_lang->name}}</h6>
                                </div>
                            </div>
                            <div class="property-feature-item">
                                <div class="property-feature-icon">
                                    <i class="lab la-simplybuilt"></i>
                                </div>
                                <div class="property-feature-content">
                                    <span class="sub-title">{{ __("Year Built") }}</span>
                                    <h6 class="title">{{ @$properties->year_build }}</h6>
                                </div>
                            </div>
                            <div class="property-feature-item">
                                <div class="property-feature-icon">
                                    <i class="las la-dumpster-fire"></i>
                                </div>
                                <div class="property-feature-content">
                                    <span class="sub-title">{{ __('Heating') }}</span>
                                    <h6 class="title">{{ @$properties->heating }}</h6>
                                </div>
                            </div>
                            <div class="property-feature-item">
                                <div class="property-feature-icon">
                                    <i class="lab la-foursquare"></i>
                                </div>
                                <div class="property-feature-content">
                                    <span class="sub-title">{{ __('Sqft') }}</span>
                                    <h6 class="title">{{ @$properties->sqft }}</h6>
                                </div>
                            </div>
                            <div class="property-feature-item">
                                <div class="property-feature-icon">
                                    <i class="las la-bed"></i>
                                </div>
                                <div class="property-feature-content">
                                    <span class="sub-title">{{ __('Bedrooms') }}</span>
                                    <h6 class="title">{{ @$properties->bedrooms }}</h6>
                                </div>
                            </div>
                            <div class="property-feature-item">
                                <div class="property-feature-icon">
                                    <i class="las la-bath"></i>
                                </div>
                                <div class="property-feature-content">
                                    <span class="sub-title">{{ __('Bathrooms') }}</span>
                                    <h6 class="title"> {{ @$properties->bathrooms }}</h6>
                                </div>
                            </div>
                            <div class="property-feature-item">
                                <div class="property-feature-icon">
                                    <i class="las la-warehouse"></i>
                                </div>
                                <div class="property-feature-content">
                                    <span class="sub-title">{{ __('Garage') }}</span>
                                    <h6 class="title"> {{ @$properties->garages }} </h6>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="additional-details-content">
                        <h4 class="title">{{ __('Additional Details') }}</h4>
                        <div class="additional-details-list-wrapper">
                            <ul class="additional-details-list">
                                <li>{{__('property ID')}}  <span> {{ @$properties->property_id }} </span></li>
                                <li>{{__('Property type')}}  <span>{{ @$properties->subcategoryData->data?->language?->$default->name ?? @$properties->subcategoryData->data?->language?->$default_lang->name }}</span></li>
                                <li>{{__('Rooms')}} <span>{{ @$properties->rooms }}</span></li>
                                <li>{{__('Size')}} <span> {{ @$properties->sqft }}  SqFt</span></li>
                                <li>{{__('Garage')}} <span> {{ @$properties->garages }}</span></li>
                                <li>{{__('Garage size')}}  <span>{{ @$properties->garage_size }} SqFt</span></li>
                            </ul>
                            <ul class="additional-details-list">
                                <li>{{ __('Amount') }} <span> {{ get_default_currency_symbol() }} {{ get_amount(@$properties->price) }}</span></li>
                                <li>{{ __('Property status') }}
                                    @if (@$properties->type == 'FOR BUY')
                                        <span>For Buy</span>
                                    @else
                                        <span>For Sale</span>
                                    @endif
                                </li>

                                <li>{{ __('Bedrooms') }} <span>{{ @$properties->bedrooms }}</span></li>
                                <li>{{ __('Bathrooms') }} <span> {{ @$properties->bathrooms }}</span></li>
                                <li>{{ __('Bathrooms') }} <span>{{ @$properties->bathrooms_sqft }} SqFt</span></li>
                                <li>{{ __('Year build') }} <span>{{ @$properties->year_build }}</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="amenities-content">
                        <h4 class="title">{{ __('Offices Amenities') }}</h4>
                        <ul class="amenities-list">
                            @foreach ($amenities as $item)
                                <li> {{ @$item->data?->language?->$default->name ?? @$item->data?->language?->$default_lang->name }}</li>
                            @endforeach

                        </ul>
                    </div>

                    <div class="property-plan-wrapper">
                        <h4 class="title">{{ __('Floor Plans') }}</h4>
                        <div class="property-plan-list-wrapper">

                            @foreach ($floor_plans ?? [] as $item)
                                <div class="property-plan-list-item-wrapper {{ $loop->first ? 'show active' : '' }}">
                                    <div class="property-plan-list-item">
                                        <div class="property-plan-list-left">
                                            <h6 class="title">{{ @$item->title }}</h6>
                                        </div>
                                        <div class="property-plan-list-right">
                                            <ul class="property-plan-widget-list">
                                                <li>{{ __('Beds') }} : <span>{{ @$item->bedrooms }}</span></li>
                                                <li>{{__('Bath') }} : <span> {{ @$item->bathrooms }}</span></li>
                                                <li>{{ __('Sqft') }} : <span>{{ @$item->sqft }}</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="property-thumb-list-wrapper">
                                        <a href="{{ get_image($item->image,'property-image') }}" target="_blank">
                                            <img height="200" width="200" src="{{ get_image($item->image,'property-image') }}" alt="element">
                                        </a>

                                    </div>
                                </div>
                            @endforeach


                        </div>
                    </div>




                    <div class="property-ratings-wrapper">
                        <h4 class="title"> {{ __('Ratings & Reviews') }} </h4>
                        <div class="property-ratings-area">
                            <div class="property-ratings-widget">
                                <h5 class="title">{{ __('Avarage User Rating') }}</h5>
                                <h2 class="ratings-title">{{ @$averageRating }} <span>/5</span></h2>
                                <ul class="ratings-list">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($averageRating))
                                            <li class="bg--warning"><i class="fas fa-star"></i></li>
                                        @elseif ($i - $averageRating < 1)
                                        <li class="bg--warning"><i class="fas fa-star-half-alt"></i></li>
                                        @else
                                            <li class="bg--warning"><i class="far fa-star"></i></li>
                                        @endif
                                    @endfor
                                </ul>
                            </div>

                            <div class="property-ratings-breakdown">
                                <h5 class="title">{{ __('Rating Breakdown') }}</h5>
                                <div class="property-ratings-breakdown-wrapper">
                                    @foreach ($ratingCounts as $stars => $count)
                                        <div class="property-ratings-breakdown-area">
                                            <ul class="ratings-list">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <li class="{{ $i <= $stars ? 'bg--warning' : 'bg--gray' }}">
                                                        <i class="fas fa-star"></i>
                                                    </li>
                                                @endfor
                                            </ul>
                                            <div class="ratings-progress-wrapper">
                                                <div class="ratings-progress">
                                                    <div class="progress-bar" role="progressbar"
                                                         style="width: {{ $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0 }}%;"
                                                         aria-valuenow="{{ $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0 }}"
                                                         aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="breakdown-title">
                                                {{ $totalRatings > 0 ? round(($count / $totalRatings) * 100) : 0 }}%
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>




                        </div>
                    </div>
                    <div class="property-review-wrapper">
                        <h4 class="title"> {{ $review->count() }} {{ __('Reviews') }} </h4>
                        <div class="property-review-item-wrapper">

                            @foreach ($review as $item)
                                <div class="property-review-item">
                                        <div class="property-review-user-wrapper">
                                            <div class="property-review-thumb">
                                                <img src="{{ @$item->user->userImage }}" alt="client">
                                            </div>
                                            <div class="property-review-content">
                                                <h6 class="title">{{ @$item->user->fullname }}</h6>
                                                <p>{{ @$item->review }}</p>
                                                <span class="date">{{ @$item->created_at }}</span>

                                            </div>
                                        </div>

                                        <div class="property-review-ratings">
                                            @for ($i = 1; $i <= $item->rating; $i++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                        </div>

                                </div>
                            @endforeach

                        </div>
                        <div class="property-review-form-wrapper">
                            <h5 class="title">{{ __('Write A Review') }}</h5>
                            <form action="{{ route('property.review') }}" method="post" class="property-review-form">
                                @csrf
                                <input type="hidden" name="property_id" value="{{ $properties->id }}">

                                <div class="row">
                                    <div class="col-xl-12 col-lg-12 form-group rating">
                                        <input type="radio" id="star1" name="rating" value="5" /><label for="star1" title="Rocks!">&nbsp;</label>
                                        <input type="radio" id="star2" name="rating" value="4" /><label for="star2" title="Pretty good">&nbsp;</label>
                                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="Meh">&nbsp;</label>
                                        <input type="radio" id="star4" name="rating" value="2" /><label for="star4" title="Kinda bad">&nbsp;</label>
                                        <input type="radio" id="star5" name="rating" value="1" /><label for="star5" title="Sucks big time">&nbsp;</label>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 form-group">
                                        <textarea class="form--control" name="review" placeholder="{{ __('Your Review...') }}"></textarea>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 form-group">
                                        <button type="submit" class="btn--base">{{ __('Submit') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                    <div class="property-nearby-wrapper">

                        @isset($properties->property_attachment)
                            <div class="property-attachments-wrapper">
                                <h4 class="title">{{ __('Property Attachments') }}</h4>
                                <div class="attachments-box-wrapper">
                                    @php
                                        // Get the file extension
                                        $fileExtension = pathinfo(@$properties->property_attachment, PATHINFO_EXTENSION);
                                    @endphp
                                    <div class="attachments-box">
                                        <div class="attachments-body">
                                            <div class="attachments-thumb">
                                                @if($fileExtension === 'pdf')
                                                    <img src="{{ asset('frontend/images/element/pdf.png') }}" alt="element">
                                                @elseif(in_array($fileExtension, ['doc', 'docx']))
                                                    <img src="{{ asset('frontend/images/element/word.png') }}" alt="element">
                                                @endif
                                            </div>
                                            <div class="attachments-content">
                                                <span>{{ @$properties->property_attachment }}</span>
                                            </div>
                                        </div>
                                        <div class="attachments-footer">
                                            <a href="{{ route('attachment.download',$properties->id) }}" class="download-btn">{{ __('Download') }} <i class="las la-arrow-circle-down"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endisset


                    </div>

                    @if (!empty($properties->visual_tour))
                        <div class="visual-tour-wrapper">
                            <h4 class="title">{{ __('Visual Tour') }}</h4>
                            <iframe height="430" src="{{ @$properties->visual_tour }}" allowfullscreen="" class="w-100"></iframe>
                        </div>
                    @endif


                    <div class="property-map-wrapper">
                        <h4 class="title">{{ __('Location') }}</h4>
                        <div class="map-wrapper pt-20">
                            <div class="map-area">
                                {!! @$properties->map !!}
                                <div class="map-marker"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-xl-4 col-lg-5 mb-30">
                <div class="property-sidebar">
                    <div class="property-user-wrapper mb-30">
                        <div class="property-user-thumb">
                            <img src="{{ get_image(isset($properties->admin_id) ? @$properties->admin->image : @$properties->user->image, null, isset($properties->admin_id) ? 'admin-profile' : 'profile') }}" alt="client">


                        </div>
                        <div class="property-user-content">
                            <h5 class="title">
                                @if(isset($properties->admin_id))
                                    {{ $properties->admin->username }}
                                @elseif(isset($properties->user_id))
                                    {{ @$properties->user->full_name }}
                                @endif
                            </h5>
                            <span class="badge badge--success">{{__('Varified')}}</span>
                            @php
                                $email = isset($properties->admin_id) ? $properties->admin->email : $properties->user->email;
                                $phone = isset($properties->admin_id) ? $properties->admin->full_mobile  : $properties->user->full_mobile;
                            @endphp

                            @auth
                                <div class="property-user-content-meta">
                                    @if ($email != null)
                                        <span class="mail"><i class="las la-envelope"></i> {{ @$email }}   </span>
                                    @endif
                                    @if ($phone != null)
                                        <span class="phone"><i class="las la-phone"></i> {{ @$phone }}</span>
                                    @endif

                                </div>
                                <div class="property-user-btn">
                                    @if (auth()->check() && $properties->user_id == auth()->user()->id)
                                        <a class="btn--base w-100">{{__('Chat Now')}}</a>
                                    @else
                                        <a href="{{ route('user.conversation.chat.user', encrypt($properties->id)) }}" class="btn--base w-100">{{ __('Chat Now') }}</a>
                                    @endif
                                    <a href="{{ @$properties->book_appointment??'' }}" class="btn--base active w-100">{{__('Book an appointment')}}</a>
                                </div>
                            @else
                                <div class="property-user-btn">
                                    <button class="btn--base w-100 header-account-bar">{{__('Login')}}</button>
                                </div>
                            @endauth



                        </div>
                    </div>

                    @php

                    @endphp
                    <div class="widget-box mb-30">
                        <h4 class="widget-title">{{ __('Related Properties') }}</h4>
                        <div class="popular-widget-box">

                            @foreach ($related_properties as $item)
                                <div class="single-popular-item d-flex flex-wrap align-items-center">
                                    <div class="popular-item-thumb">
                                        <a href="{{ route('property.details',$item->slug) }}"><img src="{{ isset($item->propertyImage[0]) ? get_image($item->propertyImage[0]->image, 'property-image') : asset(files_asset_path_basename("default")) }}" alt="property"></a>
                                    </div>

                                    <div class="popular-item-content">
                                        <span class="location">{{ @$item->data?->language?->$default->address ?? @$item->data?->language?->$default_lang->address }}</span>
                                        <h6 class="title"><a href="{{ route('property.details',$item->slug) }}">{{ @$item->data?->language?->$default->title ?? @$item->data?->language?->$default_lang->title }}</a></h6>
                                    </div>
                                </div>
                            @endforeach


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Property Details
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


 {{-- report Popup modal --}}
<div class="modal fade" id="reportModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="rejectModalLabel">
                <h5 class="modal-title">{{ __("Report Confirmation") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modal-form" action="{{ route('property.report') }}" method="POST">
                    @csrf
                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group">
                            <input type="hidden" name="id" value="">
                            @include('admin.components.form.textarea',[
                                'label'         => __('Explain Your Report').'*',
                                'name'          => 'report_message',
                                'value'         => old('report_message')
                            ])
                        </div>
                    </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ __("Cancel") }}</button>
                <button type="submit" class="btn btn--base">{{ __("Confirm") }}</button>
            </div>
        </form>
        </div>
    </div>
</div>



@endsection


@push("script")

<script>

    var auth_status = {{ $auth_status ? '1' : '0' }};
    auth_status = parseInt(auth_status);

    var propertyThumbs = new Swiper('.property-details-small-thumb-slider', {
        spaceBetween: 10,
        slidesPerView: 5,
        loop: true,
        freeMode: true,
        centeredSlides: true,
        watchSlidesVisibility: true,
        watchSlidesProgress: true,
    });
    var propertySmall = new Swiper('.property-details-thumb-slider', {
        spaceBetween: 10,
        loop: true,
        centeredSlides: true,
        navigation: {
            nextEl: '.slider-next',
            prevEl: '.slider-prev',
        },
        thumbs: {
            swiper: propertyThumbs,
        }
    });

    $(".report-btn").click(function(){
        var modal = $('#reportModal');
        var id = $(this).data('id');
        $("#reportModal input[name='id']").val(id);
        modal.modal('show');
    });

</script>

@endpush
