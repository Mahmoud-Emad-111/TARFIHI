@extends('layouts.master')

@push('css')

@endpush

@section('content')
    <section class="account-section verify ptb-80">
        <div class="right float-end">
            <div class="account-header text-center">
                <a class="site-logo" href="{{ setroute('frontend.index') }}"><img src="{{ get_logo($basic_settings) }}" data-white_img="{{ get_logo($basic_settings,'white') }}" data-dark_img="{{ get_logo($basic_settings,'dark') }}" alt="site-logo"></a>
            </div>
            <div class="account-middle">
                <div class="account-form-area">
                    <h3 class="title">{{ __("Password Reset") }}</h3>
                    <p>{{ __("Reset your password") }}</p>
                    <form action="{{ setRoute('user.password.reset',$token) }}" class="account-form" method="POST">
                        @csrf
                        <div class="row ml-b-20">
                            <div class="col-lg-12 form-group">
                                @include('admin.components.form.input',[
                                    'name'          => "password",
                                    'type'          => 'password',
                                    'placeholder'   => __("Enter New Password"),
                                    'required'      => true,
                                ])
                            </div>
                            <div class="col-lg-12 form-group">
                                @include('admin.components.form.input',[
                                    'name'          => "password_confirmation",
                                    'type'          => 'password',
                                    'placeholder'   => __("Enter Confirm Password"),
                                    'required'      => true,
                                ])
                            </div>
                            <div class="col-lg-12 form-group">
                                <div class="forgot-item">
                                    <label><a href="{{ setRoute('frontend.index') }}" class="text--base">{{ __("Home") }}</a></label>
                                </div>
                            </div>
                            <div class="col-lg-12 form-group text-center">
                                <button type="submit" class="btn--base w-100">{{ __("Reset") }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="account-footer text-center">
                <p>{{ __("Copyright") }} © {{ date("Y",time()) }} {{ __("All Rights Reserved.") }}</a></p>
            </div>
        </div>
    </section>
@endsection

@push('script')

@endpush
