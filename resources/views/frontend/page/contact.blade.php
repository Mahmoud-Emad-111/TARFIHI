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
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Contact') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End breadcrumb
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Contact
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="contact-section ptb-80">
    <div class="container">
        <div class="row justify-content-center mb-30-none">
            <div class="col-xl-8 col-lg-8 mb-30">
                <div class="contact-form-area">
                    <div class="contact-header">
                        <h3 class="title">{{ @$contact_section->value?->language?->$default->left_title ?? @$contact_section->value?->language?->$default_lang->left_title }}</h3>
                    </div>
                    <form class="contact-form">
                        @csrf
                        <div class="row justify-content-center mb-10-none">
                            <div class="col-xl-6 col-lg-6 col-md-12 form-group">
                                <label>{{ __('Name') }}<span>*</span></label>
                                <input type="text" name="name" class="form--control" placeholder="{{ __('Enter Name') }}" required>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-12 form-group">
                                <label>{{ __('Email') }}<span>*</span></label>
                                <input type="email" name="email" class="form--control" placeholder="{{ __('Enter Email') }}" required>
                            </div>
                            <div class="col-xl-12 col-lg-12 form-group">
                                <label>{{ __('Message') }}<span>*</span></label>
                                <textarea name="message" class="form--control" placeholder="{{ __('Write Here...') }}" required></textarea>
                            </div>
                            <div class="col-lg-12 form-group">
                                <button type="submit" class="btn--base">{{ __('Send Message') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="map-wrapper pt-30">
                    <div class="map-area">
                        <iframe src="{{ @$contact_section->value?->language?->$default->map ?? @$contact_section->value?->language?->$default_lang->map }}" width="800" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <div class="map-marker"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 mb-30">
                <div class="contact-information">
                    <h3 class="title">{{ __('Information') }}</h3>
                    <p>{{ @$contact_section->value?->language?->$default->right_heading ?? @$contact_section->value?->language?->$default_lang->right_heading }}</p>
                </div>
                <div class="contact-widget-box">
                    <div class="contact-widget-item-wrapper">
                        <div class="contact-widget-item">
                            <div class="contact-widget-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="fill-jacarta-400"><path fill="none" d="M0 0h24v24H0z"></path><path d="M9.366 10.682a10.556 10.556 0 0 0 3.952 3.952l.884-1.238a1 1 0 0 1 1.294-.296 11.422 11.422 0 0 0 4.583 1.364 1 1 0 0 1 .921.997v4.462a1 1 0 0 1-.898.995c-.53.055-1.064.082-1.602.082C9.94 21 3 14.06 3 5.5c0-.538.027-1.072.082-1.602A1 1 0 0 1 4.077 3h4.462a1 1 0 0 1 .997.921A11.422 11.422 0 0 0 10.9 8.504a1 1 0 0 1-.296 1.294l-1.238.884zm-2.522-.657l1.9-1.357A13.41 13.41 0 0 1 7.647 5H5.01c-.006.166-.009.333-.009.5C5 12.956 11.044 19 18.5 19c.167 0 .334-.003.5-.01v-2.637a13.41 13.41 0 0 1-3.668-1.097l-1.357 1.9a12.442 12.442 0 0 1-1.588-.75l-.058-.033a12.556 12.556 0 0 1-4.702-4.702l-.033-.058a12.442 12.442 0 0 1-.75-1.588z"></path></svg>
                            </div>
                            <div class="contact-widget-content">
                                <h4 class="title">{{ __('Phone') }}</h4>
                                <span class="sub-title"><a href="tel:123123456">{{ @$contact_section->value?->language?->$default->phone ?? @$contact_section->value?->language?->$default_lang->phone }}</a></span>
                            </div>
                        </div>
                        <div class="contact-widget-item">
                            <div class="contact-widget-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="fill-jacarta-400"><path fill="none" d="M0 0h24v24H0z"></path><path d="M12 20.9l4.95-4.95a7 7 0 1 0-9.9 0L12 20.9zm0 2.828l-6.364-6.364a9 9 0 1 1 12.728 0L12 23.728zM12 13a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm0 2a4 4 0 1 1 0-8 4 4 0 0 1 0 8z"></path></svg>
                            </div>
                            <div class="contact-widget-content">
                                <h4 class="title">{{ __('Address') }}</h4>
                                <span class="sub-title">{{ @$cotact_section->value?->language?->$default->address ?? @$contact_section->value?->language?->$default_lang->address }}</span>
                            </div>
                        </div>
                        <div class="contact-widget-item">
                            <div class="contact-widget-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="fill-jacarta-400"><path fill="none" d="M0 0h24v24H0z"></path><path d="M2.243 6.854L11.49 1.31a1 1 0 0 1 1.029 0l9.238 5.545a.5.5 0 0 1 .243.429V20a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7.283a.5.5 0 0 1 .243-.429zM4 8.133V19h16V8.132l-7.996-4.8L4 8.132zm8.06 5.565l5.296-4.463 1.288 1.53-6.57 5.537-6.71-5.53 1.272-1.544 5.424 4.47z"></path></svg>
                            </div>
                            <div class="contact-widget-content">
                                <h4 class="title">{{ __('Email') }}</h4>
                                <span class="sub-title"><a href="mailto:">{{ @$cotact_section->value?->language?->$default->email ?? @$contact_section->value?->language?->$default_lang->email }}</a></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Contact
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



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
    <script>

           $(document).on('submit', '.contact-form', function(e){
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "{{ setRoute('contact.store') }}",
                    data: new FormData(this),
                    dataType: "json",
                    contentType: false,
                    processData: false,
                    cache: false,
                    success: function (data) {
                        $('.contact-form')[0].reset();
                        throwMessage('success',data.message.success);
                    },
                    error: function(xhr, ajaxOption, thrownError){
                        var errorObj = JSON.parse(xhr.responseText);
                        console.log(errorObj.message.error);
                        throwMessage('error',errorObj.message.error);
                    },
                });
            });

    </script>

@endpush
