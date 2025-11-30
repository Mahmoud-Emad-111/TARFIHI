@php
    $current_url = URL::current();
    $default = selectedLang();
    $default_lang = system_default_lang();

    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::LOGIN_SECTION);
    $login_section = App\Models\Admin\SiteSections::getData($section_slug)->first();

    $section_slug = Illuminate\Support\Str::slug(App\Constants\SiteSectionConst::REGISTER_SECTION);
    $register_section = App\Models\Admin\SiteSections::getData($section_slug)->first();

@endphp
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Header
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<header class="header-section">
    <div class="header">
        <div class="header-bottom-area">
            <div class="container">
                <div class="header-menu-content">
                    <nav class="navbar navbar-expand-lg p-0">
                        <a class="site-logo site-title" href="{{ route('frontend.index') }}"><img src="{{ get_logo($basic_settings) }}" data-white_img="{{ get_logo($basic_settings,'white') }}"
                            data-dark_img="{{ get_logo($basic_settings,'dark') }}" alt="site-logo"></a>
                        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="fas fa-bars"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav main-menu ms-auto me-auto">
                                <?php
                                    $pages = DB::table('setup_pages')->where('status',1)->get();
                                ?>

                                @foreach ($pages as $item)
                                <li><a href="{{ url($item->url) }}" class="nav-link @if ($current_url == url($item->url)) active @endif">{{ __($item->title) }}</a></li>
                                @endforeach
                            </ul>

                            @php
                                $session_lan = session('local')??get_default_language_code();
                            @endphp

                            <div class="header-action">
                                <select name="langSel" id="language-select" class="language-select nice-select langSel">
                                    @foreach($__languages as $item)
                                    <option value="{{$item->code}}" @if( $session_lan == $item->code) selected  @endif>{{ __($item->name) }}</option>
                                    @endforeach
                                </select>

                                <a href="{{ route('compare') }}" title="compare" class="header-compare-btn"><i class="las la-exchange-alt"></i>

                                @php
                                    $propertyCount = session('property_ids') ? count(session('property_ids')) : 0;
                                @endphp

                                <span class="compare-badge">{{ $propertyCount }}</span>
                                </a>

                                @if (Auth::guard('web')->check())
                                    {{-- <a href="{{ setRoute('user.dashboard') }}" class="nav-link">{{ __("Dashboard") }}</a> --}}
                                    <a href="{{ setRoute('user.dashboard') }}" class="text-white mx-2"><i class="las la-user-tie"></i> {{ __('Dashboard') }}</a>
                                @else
                                    <button class="header-account-bar"><i class="las la-user-tie"></i> {{ __('Login/Register') }}</button>
                                @endif

                                {{-- <button class="header-account-bar"><i class="las la-user-tie"></i> Login/Register</button> --}}
                                {{-- <a href="add-listing.html" class="btn--base">Add Listing <i class="las la-house-damage"></i></a> --}}
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Header
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Account
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<div class="account-section">
    <div class="account-bg"></div>

    <div class="account-area change-form">
        <div class="account-close"></div>
        <div class="account-thumb">
            <img src="{{ get_image(@$login_section->value->image,'site-section') }}" alt="element">

            <h4 class="account-thumb-title">{{ @$login_section->value->language->$default->image_text ?? @$login_section->value->language->$default_lang->image_text }}</h4>
        </div>
        <div class="account-form-area">
            <h5 class="title">{{ @$login_section->value->language->$default->heading ?? @$login_section->value->language->$default_lang->heading }}</h5>
            <p>{{ @$login_section->value->language->$default->sub_heading ?? @$login_section->value->language->$default_lang->sub_heading }}</p>
            <form action="{{ setRoute('user.login.submit') }}" method="POST" class="account-form">
                @csrf
                <div class="row ml-b-20">
                    <div class="col-lg-12 form-group">
                        <input type="email" class="form-control form--control" name="credentials" placeholder="{{__('Enter Email')}}" value="{{ old('email') }}">
                    </div>
                    <div class="col-lg-12 form-group show_hide_password">
                        <input type="password" class="form-control form--control" name="password" placeholder="{{ __('Enter Password') }}">
                        <span class="show-pass"><i class="fa fa-eye-slash" aria-hidden="true"></i></span>
                    </div>
                    <div class="col-lg-12 form-group">
                        <div class="forgot-item text-end">
                            <label><a href="{{ route('user.password.forgot') }}" class="text--base">{{ __('Forgot Password?') }}</a></label>
                        </div>
                    </div>
                    <div class="col-lg-12 form-group text-center">
                        <button type="submit" class="btn--base w-100">{{ __('Login Now') }}</button>
                    </div>

                    <div class="col-lg-12 text-center">
                        <div class="account-item">
                            <label>{{ __("Don't Have An Account?") }} <a href="#0" class="account-control-btn">{{ __('Register Now') }}</a></label>
                        </div>
                    </div>
                    <div class="col-lg-12 text-center">
                        <div class="terms-item">
                            <label>{{ __('By clicking Login you are agreeing with our') }} <a href="{{ route('useful.link','privacy-policy') }}">{{ __('Terms of Service') }}</a></label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="account-area">
        <div class="account-close"></div>
        <div class="account-thumb">
            <img src="{{ get_image(@$register_section->value->image,'site-section') }}" alt="element">
            <h4 class="account-thumb-title">{{ @$register_section->value->language->$default->image_text ?? @$register_section->value->language->$default_lang->image_text }}</h4>
        </div>
        <div class="account-form-area">
            <h5 class="title">{{ @$register_section->value->language->$default->heading ?? @$register_section->value->language->$default_lang->heading }}</h5>
            <p>{{ @$register_section->value->language->$default->sub_heading ?? @$register_section->value->language->$default_lang->sub_heading }}</p>
            <form action="{{ setRoute('user.register.submit') }}" class="account-form" method="POST">
                @csrf
                <div class="row ml-b-20">
                    <div class="col-lg-6 col-md-12 form-group">
                        @include('admin.components.form.input',[
                            'name'        => "firstname",
                            'placeholder' => __("First Name"),
                            'required'    => 'required',
                            'value'       => old("firstname"),
                        ])
                    </div>
                    <div class="col-lg-6 col-md-12 form-group">
                        @include('admin.components.form.input',[
                            'name'          => "lastname",
                            'placeholder'   => __("Last Name"),
                            'required' => 'required',
                            'value'         => old("lastname"),
                        ])
                    </div>
                    <div class="col-lg-12 form-group">
                        <input type="text" class="form-control form--control" name="email" value="{{ Request::old('email') }}" placeholder="Email" required>

                    </div>


                    <div class="col-lg-12 form-group show_hide_password">
                        <input type="password" name="password" value="{{ Request::old('password') }}" class="form-control form--control" placeholder="{{ __('Password') }}">
                        <a href="javascript:void(0)" class="show-pass"><i class="fa fa-eye-slash"
                                aria-hidden="true"></i></a>
                    </div>

                    <div class="col-lg-12 form-group">
                        <div class="custom-check-group">
                            <input type="checkbox" id="level-1" name="agree">
                            <label for="level-1">{{ __('I have agreed with') }} <a href="{{ route('useful.link','privacy-policy') }}">{{ __('Terms Of Use & Privacy Policy') }}</a></label>
                        </div>
                    </div>
                    <div class="col-lg-12 form-group text-center">
                        <button type="submit" class="btn--base w-100">{{ __('Register Now') }}</button>
                    </div>
                    <div class="col-lg-12 text-center">
                        <div class="account-item">
                            <label>{{ __('Already have an account?') }} <a href="#0" class="account-control-btn">{{ __('Login Now') }}</a></label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Account
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

