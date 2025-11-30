@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __($page_title)])
@endsection

@section('content')

    <div class="dashboard-header-wrapper">
        <h4 class="title">{{ __('My Plan') }}</h4>
        <a href="{{ route('membership') }}" class="btn--base"> Plan Update</a>
    </div>
    <div class="row mb-30-none">

        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-30">
            <div class="plan-item">
                <div class="plan-header">
                    @if(isset($plan->tag) && $plan->tag == 1)
                        <span class="popular-package">{{ __("Popular") }}</span>
                    @endif
                    <span class="sub-title"><span>{{ (__(@$item->type->language?->$app_local->type ?? @$item->type->language?->$default->type )) }}</span>
                    <h2 class="title">
                        @if (@$plan->price==0)
                            {{ __('Free') }}
                        @else
                        {{ get_amount(@$plan->price,'',2) }} {{ get_default_currency_symbol() }}
                        @endif


                    </h2>
                </div>
                <div class="plan-body">
                    <ul class="plan-list">
                        <li>{{ __('Expiration Date') }}
                            <span>
                                @if (@$plan->expiration_date == 0 )
                                {{ __('Lifetime') }}
                             @else
                                 {{ @$plan->expiration_date }}

                                 @if (@$plan->expiration_day=='d')
                                     {{ __('Days') }}
                                 @elseif(@$plan->expiration_day =='m')
                                     {{ __('Month') }}
                                 @else
                                     {{ __('Year') }}
                                 @endif

                             @endif
                            </span>
                        </li>
                        <li>{{ __('Property Listing') }} <span>{{ @$plan->property_listing }}</span></li>
                        <li>{{ __('Total Property Quantity') }} <span>{{ @$plan->listings }}</span></li>
                        <li>{{ __('Featured Property') }} <span>{{ @$plan->featured_property }}</span></li>
                    </ul>
                    {{-- <div class="plan-btn">
                        <button class="btn--base w-100">Current Plan <i class="las la-arrow-right"></i></button>
                    </div> --}}
                </div>
            </div>
        </div>

    </div>



@endsection

@push('script')
    <script>


    </script>
@endpush
