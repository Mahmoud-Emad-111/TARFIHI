@extends('frontend.layouts.master')
@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@push('css')
    <style>
        .radio-wrapper {
          display: -webkit-box;
          display: -ms-flexbox;
          display: flex;
          -ms-flex-wrap: wrap;
              flex-wrap: wrap;
          margin: -3px -7px;
          justify-content: space-between;
        }
        .radio-wrapper .radio-item {
          margin: 3px 7px;
          flex-grow: 1;
        }

        .radio-item [type=radio]:checked {
          position: absolute;
          left: -9999px;
        }

        .radio-item [type=radio]:not(:checked) {
          position: absolute;
          left: -9999px;
        }

        .radio-item [type=radio]:checked + label {
          position: relative;
          font-size: 14px;
          font-weight: 500;
          line-height: 20px;
          cursor: pointer;
          border: 2px solid var(--primary-color);
          background-color: #f7f7f7;
          border-radius: 5px;
          padding: 12px 30px;
          display: inline-block;
          color: #ffffff;
          text-align: center;
          height: 60px;
          display: flex;
          align-items: center;
          justify-content: center;
        }
        .radio-item [type=radio]:checked + label::before {
          content: "";
          position: absolute;
          left: 12px;
          top: 23px;
          width: 15px;
          height: 15px;
          border-radius: 100%;
          background: transparent;
          border: 1px solid rgba(255, 255, 255, 0.1254901961);
        }
        .radio-item [type=radio]:checked + label::after {
          content: "";
          width: 10px;
          height: 10px;
          background: #ffffff;
          position: absolute;
          top: 25px;
          left: 15px;
          border-radius: 100%;
          -webkit-transition: all 0.2s ease;
          transition: all 0.2s ease;
          opacity: 1;
          -webkit-transform: scale(1);
                  transform: scale(1);
        }

        .radio-item [type=radio]:not(:checked) + label {
          position: relative;
          font-size: 14px;
          font-weight: 500;
          line-height: 20px;
          cursor: pointer;
          border: 2px solid #e5e5e5;
          background-color: #ffffff;
          border-radius: 5px;
          padding: 12px 30px;
          display: inline-block;
          color: #425466;
          width: 100%;
          text-align: center;
          height: 60px;
          display: flex;
          align-items: center;
          justify-content: center;
        }
        .radio-item [type=radio]:not(:checked) + label::before {
          content: "";
          position: absolute;
          left: 12px;
          top: 23px;
          width: 15px;
          height: 15px;
          border-radius: 100%;
          background: transparent;
          border: 1px solid #e5e5e5;
        }
        .radio-item [type=radio]:not(:checked) + label::after {
          content: "";
          width: 10px;
          height: 10px;
          background: #ffffff;
          position: absolute;
          top: 25px;
          left: 15px;
          border-radius: 100%;
          -webkit-transition: all 0.2s ease;
          transition: all 0.2s ease;
          opacity: 0;
          -webkit-transform: scale(0);
                  transform: scale(0);
        }
        .radio-item [type=radio]:not(:checked) + label img {
            max-height: 40px;
            margin-left: 5px;
        }
        .radio-item [type=radio]:checked + label img {
            max-height: 40px;
            margin-left: 5px;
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
                <h1 class="title">{{ __($page_title) }}</h1>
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
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Membership') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Plan
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

{{-- <div class="body-wrapper"> --}}
    <section class="gallery-section ptb-80">
        <div class="container">
            <div class="row justify-content-center mb-30-none">


                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-30">
                        <div class="plan-item">
                            <div class="plan-header">
                                @if(isset($plans->tag) && $plans->tag == 1)
                                    <span class="popular-package">{{ __("Popular") }}</span>
                                @endif

                                <span class="sub-title"> {{ (__(@$plans->type->language?->$default_lang->type ?? @$plans->type->language?->$default->type )) }}</span>
                                <h2 class="title">
                                    @if (@$plans->price == 0)
                                        {{ __('Free') }}
                                    @else
                                        {{ get_amount(@$plans->price,'',2) }} {{ get_default_currency_symbol() }}
                                    @endif

                                </h2>
                            </div>
                            <div class="plan-body">
                                <ul class="plan-list">
                                    <li>{{ __('Expiration Date') }}
                                        <span>
                                            @if (@$plans->expiration_date == 0 )
                                            {{ __('Lifetime') }}
                                         @else
                                             {{ @$plans->expiration_date }}

                                             @if (@$plans->expiration_day=='d')
                                                 {{ __('Days') }}
                                             @elseif(@$plans->expiration_day =='m')
                                                 {{ __('Month') }}
                                             @else
                                                 {{ __('Year') }}
                                             @endif

                                         @endif
                                        </span>
                                    </li>
                                    <li>{{ __('Property Listing') }} <span>{{ @$plans->property_listing }}</span></li>
                                    <li>{{ __('Listings') }} <span> {{ @$plans->listings }}</span></li>
                                    <li>{{ __('Featured Property') }} <span> {{ @$plans->featured_property }} </span></li>
                                </ul>
                                {{-- <div class="plan-btn">
                                    <a href="{{ route('membership.payment',['plan_id' => $plans->id]) }}" class="btn--base w-100">{{ __('Current Plan') }} <i class="las la-arrow-right"></i></a>
                                </div> --}}
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-xl-8 col-lg-6 col-md-6 col-sm-6 mb-30">
                        <div class="col-xl-12 form-group">
                            <form action="{{ route('membership.submit') }}" method="post">
                                @csrf
                                <input type="hidden" name="amount" value="{{ $plans->price }}">
                                <input type="hidden" name="plan_id" value="{{ $plans->id }}">
                                <div class="payment-form-area">
                                    <div class="payment-form-wrapper">
                                        <div class="radio-wrapper">
                                            @foreach (@$payment_gateways as $item)
                                                <div class="radio-item">
                                                    <input type="radio" id="radio-{{ @$item->alias }}" name="payment_gateway" value="{{ @$item->alias }}">
                                                    <label for="radio-{{ @$item->alias }}"><img src="{{ get_image(@$item->image, 'payment-gateways') }}" alt="gateway"></label>
                                                </div>
                                            @endforeach

                                            <select name="currency" class="form--control nice-select">
                                                @foreach ($payment_gateways_currencies ?? [] as $item)
                                                    <@foreach ($item->currencies as $currency)
                                                        <option value="{{ $currency->alias }}">{{ $currency->currency_code }}</option>
                                                    @endforeach
                                                @endforeach
                                            </select>

                                            <button type="submit" class="btn mt-5 btn--base float-right"> {{ __('Confirm') }} </button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>




            </div>
        </div>
    </section>

{{-- </div> --}}

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Plan
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



@endsection


@push("script")

@endpush
