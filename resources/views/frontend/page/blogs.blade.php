@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp
@extends('frontend.layouts.master')

@push("css")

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
                    <li class="breadcrumb-item active" aria-current="page">{{__('Blogs')}}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>


<section class="blog-section ptb-80">
    <div class="container">
        <div class="row justify-content-center mb-30-none">
            <div class="col-xl-4 col-lg-5 mb-30">
                <div class="blog-sidebar">
                    <div class="widget-box mb-30">
                        <h4 class="widget-title">{{ __('Categories') }}</h4>
                        <div class="category-widget-box">
                            <ul class="category-list">
                                @forelse ($categories ?? [] as $item)
                                    <li><a href="#0">{{ $item->name?->language?->$default?->name ?? $item->name?->language?->$default_lang?->name }}<span>{{ $item->announcements()->count() }}</span></a></li>
                                @empty
                                    <span>{{ __('No Data Found') }}</span>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <div class="widget-box mb-30">
                        <h4 class="widget-title">{{ __('Recent Posts') }}</h4>
                        <div class="popular-widget-box">
                            @forelse ($recent_announcements as $item)
                                <div class="single-popular-item d-flex flex-wrap align-items-center">
                                    <div class="popular-item-thumb">
                                        <a href="{{ route('blogs.details', encrypt($item->id) ) }}"><img src="{{ get_image($item->data->image, 'site-section') }}" alt="blog"></a>
                                    </div>
                                    <div class="popular-item-content">
                                        <span class="date">{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</span>
                                        <h6 class="title"><a href="{{ route('blogs.details', encrypt($item->id) ) }}">{{ Str::limit($item->data->language?->$default?->title ?? $item->data->language?->$default_lang?->title, 50, '....')  }}</a></h6>
                                    </div>
                                </div>
                            @empty

                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7 mb-30">
                <div class="row justify-content-center mb-30-none">
                    @forelse ($announcements as $item)
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mb-30">
                            <div class="blog-item">
                                <div class="blog-thumb">
                                    <img src="{{ get_image($item->data->image, 'site-section') }}" alt="blog">
                                    <span class="category"> {{ @$item->category?->name?->language?->$default?->name ?? @$item->category?->name?->language?->$default_lang?->name }}</span>
                                </div>
                                <div class="blog-content">
                                    <span class="date">{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</span>
                                    <h4 class="title"><a href="{{ route('blogs.details', encrypt($item->id) ) }}">{{ Str::limit($item->data->language?->$default?->title ?? $item->data->language?->$default_lang?->title, 50, '....')  }}</a></h4>
                                    <p> {!! Str::limit($item->data->language?->$default?->description ?? $item->data->language?->$default_lang?->description, 100, '....')  !!}</p>
                                    <div class="blog-btn">
                                        <a href="{{ route('blogs.details', encrypt($item->id) ) }}" class="custom-btn"> {{ __('Read More') }} <i class="las la-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty

                    @endforelse




                </div>
            </div>
        </div>
    </div>
</section>



@foreach ($page_section->sections ?? [] as $item)
    @if ($item->section->key == 'gallery-section')
        @include('frontend.partials.gallery')

    @elseif ($item->section->key == 'help-center-section')
        @include('frontend.partials.call-center')

    @elseif ($item->section->key == 'agent-section')
        @include('frontend.partials.team')

    @elseif ($item->section->key == 'testimonials-section')
        @include('frontend.partials.testimonial')

    @elseif ($item->section->key == 'announcement-section')
        @include('frontend.partials.blog')

    @elseif ($item->section->key == 'services-section')
        @include('frontend.partials.service')

    @elseif ($item->section->key == 'brand-section')
        @include('frontend.partials.brand')

    @endif
@endforeach



@endsection


@push("script")

@endpush
