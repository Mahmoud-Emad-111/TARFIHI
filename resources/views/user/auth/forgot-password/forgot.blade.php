
@extends('layouts.master')

@push('css')

@endpush

@section('content')

    <section class="forgot-password ptb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-5">
                    <div class="forgot-password-area">
                        <div class="account-wrapper">
                            <div class="account-logo text-center">
                                <a href="{{ setRoute('frontend.index') }}" class="site-logo">
                                    <img src="{{ get_logo($basic_settings) }}"  data-white_img="{{ get_logo($basic_settings,'white') }}"
                                    data-dark_img="{{ get_logo($basic_settings,'dark') }}"
                                        alt="site-logo">
                                </a>
                            </div>
                            <div class="forgot-password-content ptb-30">
                                <h3 class="title">{{ __("Password Forgot") }}</h3>
                                <p>{{ __("Enter your account email or username to verify") }}</p>
                            </div>
                            <form action="{{ setRoute('user.password.forgot.send.code') }}" class="account-form" method="POST">
                                @csrf
                                <div class="row ml-b-20">
                                    <div class="col-lg-12 form-group">
                                        <input type="text" required class="form-control form--control" name="credentials" placeholder="{{ __('Email') }}" spellcheck="false" data-ms-editor="true" required>
                                    </div>
                                    <div class="col-lg-12 form-group text-center">
                                        <button type="submit" class="btn--base w-100">{{ __("Send Code") }}</button>
                                    </div>
                                    <div class="col-lg-12 text-center">
                                        <div class="account-item">
                                            <label>{{ __("Already have an account?") }} <a href="{{ setRoute('frontend.index') }}" class="header-account text--base">{{ __('Home') }}
                                                    </a></label>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')

@endpush
