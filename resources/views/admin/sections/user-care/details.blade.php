@extends('admin.layouts.master')

@push('css')
    <style>
        /* User Overview header styles - enhanced */
        .user-overview-card { border-radius:8px; box-shadow:0 1px 2px rgba(0,0,0,0.04); }
        .user-overview-card .overview-row { display:flex; gap:1.25rem; align-items:center; justify-content:space-between; }
        .user-overview-card .overview-actions { min-width:200px; display:flex; flex-direction:column; gap:.5rem; }
        .user-overview-card .overview-actions .user-action-btn .btn, .user-overview-card .overview-actions .user-action-btn a { width:100%; display:inline-flex; align-items:center; justify-content:flex-start; gap:.5rem; padding:.55rem .75rem; }
        .user-overview-card .overview-center { text-align:center; flex:1; }
        .user-overview-card .overview-center .user-profile-thumb img { width:120px; height:120px; object-fit:cover; border-radius:50%; border:4px solid #fff; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
        .user-overview-card .overview-stats { display:flex; gap:1rem; justify-content:center; margin-top:.75rem; }
        .user-overview-card .overview-stats .stat { min-width:90px; }
        .user-overview-card .overview-right { min-width:260px; }
        .user-overview-card .user-profile-list { list-style:none; padding:0; margin:0; }
        .user-overview-card .user-profile-list li { padding:.5rem 0; display:flex; justify-content:space-between; align-items:center; border-bottom:1px dashed rgba(0,0,0,0.03); }
        .user-overview-card .user-profile-list li:last-child { border-bottom:0; }
        .user-overview-card .user-profile-list li span { font-weight:600; }

        /* small screens: stack and make buttons inline */
        @media (max-width: 991px) {
            .user-overview-card .overview-row { flex-direction:column; align-items:stretch; gap:1rem; }
            .user-overview-card .overview-actions { flex-direction:row; justify-content:space-between; min-width:auto; }
            .user-overview-card .overview-actions .user-action-btn .btn, .user-overview-card .overview-actions .user-action-btn a { justify-content:center; padding:.45rem .5rem; font-size:.9rem; }
            .user-overview-card .overview-center { order:2; }
            .user-overview-card .overview-right { order:3; }
        }

        /* RTL support */
        [dir="rtl"] .user-overview-card .overview-row { direction:rtl; }
        [dir="rtl"] .user-overview-card .overview-actions .user-action-btn .btn, [dir="rtl"] .user-overview-card .overview-actions .user-action-btn a { justify-content:flex-end; }
    </style>
@endpush

@section('page-title')
    @include('admin.components.page-title', ['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb', [
        'breadcrumbs' => [
            [
                'name' => __('Dashboard'),
                'url' => setRoute('admin.dashboard'),
            ],
        ],
        'active' => __('User Care'),
    ])
@endsection

@section('content')
    <div class="dashboard-area">
        <div class="dashboard-item-area">
            {{-- <div class="row">

                <div class="col-xxxl-4 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __('Total Transactions') }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ get_default_currency_symbol() }} {{ get_amount($total_trasaction) ?? 0 }}</h2>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-xxxl-4 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __('Active Tickets') }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $active_ticket = $support_tickets->where("status",support_ticket_const()::ACTIVE)->count() }}</h2>
                                </div>
                                @php
                                    $percent_count = get_percentage_from_two_number($support_tickets->count(),$active_ticket);
                                @endphp
                                <div class="user-badge">
                                    <span class="badge badge--danger">{{ __('Active') }} {{ $solved_ticket = $support_tickets->where("status",support_ticket_const()::ACTIVE)->count() }}</span>
                                    <span class="badge badge--success">{{ __('Solved') }} {{ $solved_ticket = $support_tickets->where("status",support_ticket_const()::SOLVED)->count() }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart9" data-percent="{{ $percent_count }}"><span>{{ $percent_count }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
            <br>
            <br>
            <br>
            <br>
            <br>
        </div>
    </div>

    <div class="custom-card mt-15 user-overview-card">
        <div class="card-header">
            <h6 class="title">{{ __('User Overview') }}</h6>
        </div>
        <div class="card-body">
            <form class="card-form">
                <div class="overview-row d-flex align-items-center">
                    <!-- LEFT: compact action column -->
                    <div class="overview-actions d-flex flex-column">
                        <div class="user-action-btn mb-2">
                            @include('admin.components.link.custom',[
                                'href'          => setRoute('admin.users.login.logs',$user->username),
                                'class'         => "bg--muted two w-100 d-flex align-items-center justify-content-start",
                                'icon'          => "las la-sign-in-alt",
                                'text'          => __("Login Logs"),
                                'permission'    => "admin.users.login.logs",
                            ])
                        </div>
                        <div class="user-action-btn mb-2">
                            @include('admin.components.link.custom',[
                                'href'          => "#email-send",
                                'class'         => "bg--muted three modal-btn w-100 d-flex align-items-center justify-content-start",
                                'icon'          => "las la-mail-bulk",
                                'text'          => __("Send Email"),
                                'permission'    => "admin.users.send.mail",
                            ])
                        </div>
                        <div class="user-action-btn mb-2">
                            @include('admin.components.link.custom',[
                                'class'         => "bg--muted four login-as-member w-100 d-flex align-items-center justify-content-start",
                                'icon'          => "las la-user-check",
                                'text'          => __("Login as Member"),
                                'permission'    => "admin.users.login.as.member",
                            ])
                        </div>
                        <div class="user-action-btn">
                            @include('admin.components.link.custom',[
                                'href'          => setRoute('admin.users.mail.logs',$user->username),
                                'class'         => "bg--muted five w-100 d-flex align-items-center justify-content-start",
                                'icon'          => "las la-history",
                                'text'          => __("Email Logs"),
                                'permission'    => "admin.users.mail.logs",
                            ])
                        </div>
                    </div>

                    <!-- CENTER: avatar + core stats -->
                    <div class="overview-center text-center px-3">
                        <div class="user-profile-thumb mx-auto mb-2" style="width:124px;height:124px;border-radius:50%;overflow:hidden;">
                            <img src="{{ $user->userImage }}" alt="user" style="width:100%;height:100%;object-fit:cover;display:block;" />
                        </div>
                        <div class="h5 mb-0">{{ $user->fullname }}</div>
                        {{-- <div class="small text-muted mb-1">@{{ $user->username }}</div> --}}
                        <div class="d-flex justify-content-center gap-2 mt-2">
                            <span class="badge badge--muted">{{ __('Registered') }}: {{ $user->registration_day }}/{{ $user->registration_month }}/{{ $user->registration_year }}</span>
                            <span class="badge badge--muted">{{ __('Role') }}: {{ $user->role ?? __('User') }}</span>
                        </div>
                    </div>

                    <!-- RIGHT: key info card -->
                    <div class="overview-right ms-3">
                        <div class="p-3" style="background:#fff;border-radius:6px;border:1px solid rgba(0,0,0,0.03);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="text-muted small">{{ __('Email') }}</div>
                                <div class="fw-bold small">{{ $user->email }}</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="text-muted small">{{ __('Phone') }}</div>
                                <div class="fw-bold small">{{ $user->full_mobile ?? $user->mobile ?? '-' }}</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="text-muted small">{{ __('Status') }}</div>
                                <div>
                                    @if($user->status)
                                        <span class="badge badge--success">{{ $user->stringStatus->value }}</span>
                                    @else
                                        <span class="badge badge--danger">{{ $user->stringStatus->value }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">{{ __('Last Login') }}</div>
                                <div class="fw-bold small">{{ $user->lastLogin ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="custom-card mt-15">
        <div class="card-header">
            <h6 class="title">{{ __("Information of User") }}</h6>
        </div>
        <div class="card-body">
            <form class="card-form" method="POST" action="{{ setRoute('admin.users.details.update',$user->username) }}">
                @csrf
                <div class="row mb-10-none">
                    <div class="col-xl-6 col-lg-6 form-group">
                        @include('admin.components.form.input',[
                            'label'         => __("First Name")."*",
                            'name'          => "firstname",
                            'value'         => old("firstname",$user->firstname),
                            'attribute'     => "required",
                            'placeholder'   => __("Write Here..."),
                        ])
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group">
                        @include('admin.components.form.input',[
                            'label'         => "Last Name*",
                            'name'          => "lastname",
                            'value'         => old("lastname",$user->lastname),
                            'attribute'     => "required",
                            'placeholder'   => __("Write Here..."),
                        ])
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group">
                        <label>{{ __("Phone Number") }}<span>*</span></label>
                        <div class="input-group">
                            <div class="input-group-text phone-code">+{{ $user->mobile_code }}</div>
                            <input class="phone-code" type="hidden" name="mobile_code" value="{{ $user->mobile_code }}" />
                            <input type="text" class="form--control" placeholder="{{ __('Write Here...') }}" name="mobile" value="{{ old('mobile',$user->mobile) }}">
                        </div>
                        @error("mobile")
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group">
                        @include('admin.components.form.input',[
                            'label'         => __("Address"),
                            'name'          => 'address',
                            'value'         => old("address",$user->address->address ?? ""),
                            'placeholder'   => __("Write Here..."),
                        ])
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group">
                        <label>{{ __("Country") }}<span>*</span></label>
                        <select name="country" class="form--control select2-auto-tokenize country-select" data-placeholder="Select Country" data-old="{{ old('country',$user->address->country ?? "") }}"></select>
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group">
                        @php
                            $old_state = old('state',$user->address->state ?? "");
                        @endphp
                        <label>{{ __("State") }}</label>
                        <select name="state" class="form--control select2-auto-tokenize state-select" data-placeholder="Select State" data-old="{{ $old_state }}">
                            @if ($old_state)
                                <option value="{{ $old_state }}" selected>{{ $old_state }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group">
                        @php
                            $old_city = old('city',$user->address->city ?? "");
                        @endphp
                        <label>{{ __("City") }}</label>
                        <select name="city" class="form--control select2-auto-tokenize city-select" data-placeholder="Select City" data-old="{{ $old_city }}">
                            @if ($old_city)
                                <option value="{{ $old_city }}" selected>{{ $old_city }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group">
                        @include('admin.components.form.input',[
                            'label'         => __("Zip/Postal"),
                            'name'          => "postal_code",
                            'placeholder'   => __("Write Here..."),
                            'value'         => old('postal_code',$user->address->zip ?? "")
                        ])
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 form-group">
                        @include('admin.components.form.switcher', [
                            'label'         => __('User Status'),
                            'value'         => old('status',$user->status),
                            'name'          => "status",
                            'options'       => [__('Active') => 1, __('Banned') => 0],
                            'permission'    => "admin.users.details.update",
                        ])
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 form-group">
                        @include('admin.components.form.switcher', [
                            'label'         => __('Email Verification'),
                            'value'         => old('email_verified',$user->email_verified),
                            'name'          => "email_verified",
                            'options'       => [__('Verified') => 1, __('Unverified') => 0],
                            'permission'    => "admin.users.details.update",
                        ])
                    </div>


                    <div class="col-xl-12 col-lg-12 form-group mt-4">
                        @include('admin.components.button.form-btn',[
                            'text'          => __("Update"),
                            'permission'    => "admin.users.details.update",
                            'class'         => "w-100 btn-loading",
                        ])
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Send Email Modal --}}
    @include('admin.components.modals.send-mail-user',compact("user"))
@endsection

@push('script')
    <script>
        getAllCountries("{{ setRoute('global.countries') }}");
        $(document).ready(function() {

            openModalWhenError("email-send","#email-send");

            $("select[name=country]").change(function(){
                var phoneCode = $("select[name=country] :selected").attr("data-mobile-code");
                placePhoneCode(phoneCode);
            });

            setTimeout(() => {
                var phoneCodeOnload = $("select[name=country] :selected").attr("data-mobile-code");
                placePhoneCode(phoneCodeOnload);
            }, 400);

            countrySelect(".country-select",$(".country-select").siblings(".select2"));
            stateSelect(".state-select",$(".state-select").siblings(".select2"));


            $(".login-as-member").click(function() {
                var action  = "{{ setRoute('admin.users.login.as.member',$user->username) }}";
                var target  = "{{ $user->username }}";
                postFormAndSubmit(action,target);
            });
        })
    </script>
@endpush
