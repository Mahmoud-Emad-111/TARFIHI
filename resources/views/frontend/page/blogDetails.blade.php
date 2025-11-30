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
<section class="inner-banner-section bg_img" data-background="{{ asset('frontend/images/banner/banner-1.jpg') }}">
    <div class="container">
        <div class="col-xl-12">
            <div class="inner-banner-content">
                <h1 class="title">{{ __('Blogs') }}</h1>
            </div>
        </div>
    </div>
</section>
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


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Blog
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="blog-section blog-details-section ptb-80">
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
                    <div class="widget-box">
                        <h4 class="widget-title">{{ __('Tags') }}</h4>
                        <div class="tag-widget-box">
                            <ul class="tag-list">
                                @forelse ($blogTag as $tag_data)
                                    @foreach ($tag_data->tags->language->$default->tags??$tag_data->tags->language->$default_lang->tags??[] as $tag)
                                        <li><a href="#0">{{ $tag }}</a></li>
                                    @endforeach
                                @empty

                                @endforelse

                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7 mb-30">
                <div class="blog-item">
                    <div class="blog-thumb">
                        <img src="{{ get_image($blog->data->image, 'site-section') }}" alt="blog">
                        <span class="category">{{ @$blog->category?->name?->language?->$default?->name ?? @$blog->category?->name?->language?->$default_lang?->name }}</span>
                    </div>
                    <div class="blog-content">
                        <span class="date">{{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}</span>
                        <h3 class="title">{!! @$blog->data?->language?->$default?->title ?? $blog->data?->language?->$default_lang?->title !!}</h3>
                        <p>{!! @$blog->data?->language?->$default?->description ?? $blog->data?->language?->$default_lang?->description !!}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Blog
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



@endsection


@push("script")

@endpush
