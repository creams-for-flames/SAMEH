<div class="kt-header__topbar">
    <!--begin: Language bar -->
    <div class="kt-header__topbar-item kt-header__topbar-item--langs">
        <div class="kt-header__topbar-wrapper" data-toggle="dropdown----" data-offset="10px,0px">
									<span class="kt-header__topbar-icon">
										<img class=""
                                             src="{{ asset($user->language?config("app.languages.supported.{$user->language}.icon"):config('app.languages.supported.'.config('app.languages.default').'.icon')) }}"
                                             alt=""/>
									</span>
        </div>
        <div
            class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-top-unround">
            <ul class="kt-nav kt-margin-t-10 kt-margin-b-10">
                @foreach(config('app.languages.supported') as $k=>$r)
                    <li class="kt-nav__item {{ ($user->language?$k==$user->language:$k==config('app.languages.default'))?'kt-nav__item--active':'' }}">
                        <a href="#" class="kt-nav__link">
                                        <span class="kt-nav__link-icon"><img
                                                src="{{ asset($r['icon']) }}" alt=""/></span>
                            <span class="kt-nav__link-text">{{ $r['name'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <!--end: Language bar -->
    <!--begin: User Bar -->
    <div class="kt-header__topbar-item kt-header__topbar-item--user">
        <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,0px">
            <div class="kt-header__topbar-user">
                <span class="kt-header__topbar-welcome kt-hidden-mobile">{!! __('مرحباً') !!},</span>
                <span
                    class="kt-header__topbar-username kt-hidden-mobile">{!! strtok($user->name, " "); !!}</span>
                <img class="kt-hidden" alt="Pic" src="metronic7/media/users/300_25.jpg"/>
                <span
                    class="kt-badge kt-badge--username kt-badge--unified-success kt-badge--lg kt-badge--rounded kt-badge--bold">{{ ucfirst(substr($user->name,0,1)) }}</span>
            </div>
        </div>
        <div
            class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-top-unround dropdown-menu-xl">
            <!--begin: Head -->
            <div class="kt-user-card kt-user-card--skin-dark kt-notification-item-padding-x"
                 style="background-image: url({{ asset('metronic7/media/misc/bg-1.jpg') }})">
                <div class="kt-user-card__avatar">
                    <img class="kt-hidden" alt="Pic" src="metronic7/media/users/300_25.jpg"/>
                    <span
                        class="kt-badge kt-badge--lg kt-badge--rounded kt-badge--bold kt-font-success">{{ ucfirst(substr($user->name,0,1)) }}</span>
                </div>
                <div class="kt-user-card__name">
                    {!! $user->name !!}
                </div>
            </div>
            <div class="kt-notification">
                <a href="{{ route('admin.profile') }}"
                   class="kt-notification__item">
                    <div class="kt-notification__item-icon">
                        <i class="flaticon2-calendar-3 kt-font-success"></i>
                    </div>
                    <div class="kt-notification__item-details">
                        <div class="kt-notification__item-title kt-font-bold">
                            {!! __('الملف الشخصي') !!}
                        </div>
                        <div class="kt-notification__item-time">
                            {!! __('إعدادات الحساب') !!}
                        </div>
                    </div>
                </a>
                <div class="kt-notification__custom kt-space-between">
                    <a href="{{ route('admin.logout') }}"
                       class="btn btn-label btn-label-brand btn-sm btn-bold">{{ __('تسجيل الخروج') }}</a>
                </div>
            </div>
            <!--end: Navigation -->
        </div>
    </div>
    <!--end: User Bar -->
</div>
