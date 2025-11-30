@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@push("css")
    <style>
        .free_plan_button{
            background-color: #61626344;
            color: #000;
            border: 1px solid #f8f9fa;
        }
    </style>
@endpush

@section('content')

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Inner Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="inner-banner-section bg_img" data-background="{{ asset('frontend/images/banner/banner-1.jpg') }}">
    <div class="container">
        <div class="col-xl-12">
            <div class="inner-banner-content">
                <h1 class="title">{{ @$page->title->language->$default->title ?? $page->title->language->$default_lang->title }}</h1>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Inner Banner
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start privacy-policy
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<section class="privacy-policy-section ptb-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="privacy-policy-wrapper">
                    <h2>{{ @$page->title->language->$default->title ?? $page->title->language->$default_lang->title }} </h2>

                    @php
                        echo @$page->content->language->$default->content ?? @$page->content->language->$default_lang->content
                    @endphp

                </div>
            </div>
        </div>
    </div>
</section>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End privacy-policy
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


@endsection


@push("script")

@endpush
