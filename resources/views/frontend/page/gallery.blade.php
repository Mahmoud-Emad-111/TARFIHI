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
                    <li class="breadcrumb-item active" aria-current="page">{{__('Gallery')}}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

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
