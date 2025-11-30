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

    <section class="gallery-section ptb-80">
        <div class="container">
            <div class="row justify-content-center mb-30-none">

                @forelse ($plans as $item)
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-30">
                        <div class="plan-item">
                            <div class="plan-header">
                                @if(isset($item->tag) && $item->tag == 1)
                                    <span class="popular-package">{{ __("Popular") }}</span>
                                @endif

                                <span class="sub-title"> {{ (__(@$item->type->language?->$default_lang->type ?? @$item->type->language?->$default->type )) }}</span>
                                <h2 class="title">
                                    @if (@$item->price == 0)
                                        {{ __('Free') }}
                                    @else
                                        {{ get_amount(@$item->price,'',2) }} {{ get_default_currency_symbol() }}
                                    @endif

                                </h2>
                            </div>
                            <div class="plan-body">
                                <ul class="plan-list">
                                    <li>{{ __('Expiration Date') }}
                                        <span>
                                            @if (@$item->expiration_date == 0 )
                                                {{ __('Lifetime') }}
                                            @else
                                                {{ @$item->expiration_date }}

                                                @if (@$item->expiration_day=='d')
                                                    {{ __('Days') }}
                                                @elseif(@$item->expiration_day =='m')
                                                    {{ __('Month') }}
                                                @else
                                                    {{ __('Year') }}
                                                @endif

                                            @endif
                                        </span>
                                    </li>
                                    <li>{{ __('Property Listing') }} <span>{{ @$item->property_listing }}</span></li>
                                    <li>{{ __('Listings') }} <span> {{ @$item->listings }}</span></li>
                                    <li>{{ __('Featured Property') }} <span> {{ @$item->featured_property }} </span></li>
                                </ul>
                                <div class="plan-btn">
                                    @if ($item->slug != 'free-pack')
                                        <a href="{{ route('membership.payment',['plan_id' => $item->id]) }}" class="btn--base w-100">{{ __('Purchase Plan') }} <i class="las la-arrow-right"></i></a>
                                    @else
                                        <a class="btn--base free_plan_button w-100">{{ __('Free Plan') }} <i class="las la-arrow-right"></i></a>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                @empty

                @endforelse



            </div>
        </div>
    </section>


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Plan
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->



@endsection


@push("script")

@endpush
