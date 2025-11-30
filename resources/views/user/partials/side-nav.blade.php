<div class="sidebar">
    <div class="sidebar-inner">
        <div class="sidebar-area">
            <div class="sidebar-logo">
                <a href="{{ route('frontend.index') }}" class="sidebar-main-logo">
                    <img src="{{ get_logo($basic_settings) }}" data-white_img="{{ get_logo($basic_settings,'white') }}"
                    data-dark_img="{{ get_logo($basic_settings,'dark') }}" alt="logo">
                </a>
                <button class="sidebar-menu-bar">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>
            <div class="sidebar-menu-wrapper">
                <ul class="sidebar-menu">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.dashboard') }}">
                            <i class="menu-icon las la-palette"></i>
                            <span class="menu-title">{{ __('Dashboard') }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.property.index') }}">
                            <i class="menu-icon las la-industry"></i>
                            <span class="menu-title">{{ __('My Properties') }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.property.draft.index') }}">
                            <i class="menu-icon las la-file-alt"></i>
                            <span class="menu-title">{{ __('Property Draft') }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.floor-plan.index') }}">
                            <i class="menu-icon las la-ruler"></i>
                            <span class="menu-title">{{ __('Property Floor Plan') }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.favorite.index') }}">
                            <i class="menu-icon lar la-heart"></i>
                            <span class="menu-title">{{ __('My Favourites') }} </span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.my-plan') }}">
                            <i class="menu-icon las la-box"></i>
                            <span class="menu-title">{{ __('My Plan') }}</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.conversation.chat.list') }}">
                            <i class="menu-icon las la-sms"></i>
                            <span class="menu-title">{{ __('My Conversation') }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="javascript:void(0)" class="logout-btn">
                            <i class="menu-icon las la-sign-out-alt"></i>
                            <span class="menu-title">{{ __('Logout') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="sidebar-doc-box bg_img" data-background="{{ asset('frontend/images/element/contact-widget.jpg') }}">
            <div class="sidebar-doc-content">
                <div class="sidebar-doc-btn">
                    <a href="{{ route('user.support.ticket.index') }}" class="btn--base w-100">{{ __('Get Support') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>



@push('script')
    <script>
        $(".logout-btn").click(function(){
            var actionRoute =  "{{ setRoute('user.logout') }}";
            var target      = 1;
            var message     = `Are you sure to <strong>Logout</strong>?`;

            openAlertModal(actionRoute,target,message,"Logout","POST");
        });
    </script>
@endpush
