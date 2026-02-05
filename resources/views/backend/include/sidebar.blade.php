<div id="layoutSidenav_nav">

    <div class="user_profile">
        <img class="profile-image" src="/uploads/user-images/{{ Auth::user()->profile_image }}" alt="Profile">
        <div class="profile-title">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
        <div class="profile-description">{{ Auth::user()->roles->name }}</div>
    </div>

    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">

            <div class="nav">

                {{-- <a class="nav-link" target="_blank" href="{{ route('home') }}">
                    <div class="sb-nav-link-icon"><i class="fa-solid fa-globe"></i></div>
                    View Website
                </a> --}}


                @if (Helper::hasRight('dashboard.view'))
                    <a class="nav-link {{ Route::is('admin.index') ? 'active' : '' }}" href="{{ route('admin.index') }}"
                        href="{{ route('admin.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div> Dashboard
                    </a>
                @endif

                {{-- Setting --}}
                @if (Helper::hasRight('setting.view'))
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#settingNav"
                        aria-expanded="@if (Route::is('admin.setting.general') ||
                                Route::is('admin.setting.static.content') ||
                                Route::is('admin.setting.legal.content') ||
                                Route::is('admin.contact') ||
                                Route::is('admin.resource')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-gear"></i></div> Setup
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('admin.setting.general') ||
                            Route::is('admin.setting.static.content') ||
                            Route::is('admin.setting.legal.content') ||
                            Route::is('admin.contact') ||
                            Route::is('admin.resource')) show @endif" id="settingNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('setting.general'))
                                <a class="nav-link {{ Route::is('admin.setting.general') ? 'active' : '' }}"
                                    href="{{ route('admin.setting.general') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i> General Setting </a>
                            @endif






                        </nav>
                    </div>
                @endif


                {{-- Addministrator  --}}
                @if (Helper::hasRight('setting.view'))
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#setupNav"
                        aria-expanded="@if (Route::is('admin.role') ||
                                Route::is('admin.role.create') ||
                                Route::is('admin.role.edit') ||
                                Route::is('admin.role.right') ||
                                Route::is('admin.user')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-school"></i></div> Administration
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('admin.role') ||
                            Route::is('admin.role.create') ||
                            Route::is('admin.role.edit') ||
                            Route::is('admin.role.right') ||
                            Route::is('admin.user')) show @endif" id="setupNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('role.view'))
                                <a class="nav-link {{ Route::is('admin.role') || Route::is('admin.role.create') || Route::is('admin.role.edit') ? 'active' : '' }}"
                                    href="{{ route('admin.role') }}"><i class="fa-solid fa-angles-right ikon"></i> Role
                                    Management</a>
                            @endif
                            <a class="nav-link {{ Route::is('admin.role.right') ? 'active' : '' }}"
                                href="{{ route('admin.role.right') }}"><i class="fa-solid fa-angles-right ikon"></i>
                                Right Management</a>
                            @if (Helper::hasRight('user.view'))
                                <a class="nav-link {{ Route::is('admin.user') ? 'active' : '' }}"
                                    href="{{ route('admin.user') }}"><i class="fa-solid fa-angles-right ikon"></i> User
                                    Management
                                </a>
                            @endif
                        </nav>
                    </div>
                @endif

                @if (Helper::hasRight('news.view'))
                    <a class="nav-link {{ Route::is('admin.news') ? 'active' : '' }}"
                        href="{{ route('admin.news') }}">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-newspaper"></i></div> News Management
                    </a>
                @endif
                @if (Helper::hasRight('announcement.view'))
                    <a class="nav-link {{ Route::is('admin.announcement') ? 'active' : '' }}"
                        href="{{ route('admin.announcement') }}">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-bullhorn"></i></div>Announcement
                    </a>
                @endif
                {{-- Books Management  --}}
                @if (Helper::hasRight('book.view'))
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#bookNav"
                        aria-expanded="@if (Route::is('admin.books')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-school"></i></div> Books Management
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('admin.books') || Route::is('admin.list.of.verse')) show @endif" id="bookNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('book.view'))
                                <a class="nav-link {{ Route::is('admin.books') ? 'active' : '' }}"
                                    href="{{ route('admin.books') }}"><i class="fa-solid fa-angles-right ikon"></i>
                                    Verses</a>
                            @endif
                            @if (Helper::hasRight('list-of-verses.view'))
                                <a class="nav-link {{ Route::is('admin.list.of.verse') ? 'active' : '' }}"
                                    href="{{ route('admin.list.of.verse') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i> List of verses</a>
                            @endif



                        </nav>
                    </div>
                @endif


                @if (Helper::hasRight('bookmark.view'))
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#bookmarkNav"
                        aria-expanded="@if (Route::is('admin.book.mark')) true @else false @endif"
                        aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fa fa-bookmark"></i></div> Bookmarks
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse @if (Route::is('admin.book.mark')) show @endif" id="bookmarkNav"
                        aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav down">
                            @if (Helper::hasRight('bookmark.view'))
                                <a class="nav-link {{ Route::is('admin.book.mark') ? 'active' : '' }}"
                                    href="{{ route('admin.book.mark') }}"><i
                                        class="fa-solid fa-angles-right ikon"></i>List</a>
                            @endif
                        </nav>
                    </div>
                @endif

                @if (Helper::hasRight('theme.view'))
                    <a class="nav-link {{ Route::is('admin.button.theme') ? 'active' : '' }}"
                        href="{{ route('admin.button.theme') }}"> <i class="fa-brands fa-themeisle"
                            style="margin-right: 8px;"></i> Theme
                    </a>
                @endif

                @if (Helper::hasRight('class.view'))
                    <a class="nav-link {{ Route::is('admin.class') ? 'active' : '' }}"
                        href="{{ route('admin.class') }}"> <i class="fa fa-plus-square" aria-hidden="true"
                            style="margin-right: 8px;"></i> Class List
                    </a>
                @endif
                @if (Helper::hasRight('tag.view'))
                    <a class="nav-link {{ Route::is('admin.tag') ? 'active' : '' }}"
                        href="{{ route('admin.tag') }}"> <i class="fa fa-tags" aria-hidden="true"
                            style="margin-right: 8px;"></i>Tags
                    </a>
                @endif
                @if (Helper::hasRight('report.view'))
                    <a class="nav-link {{ Route::is('admin.report') ? 'active' : '' }}"
                        href="{{ route('admin.report') }}"> <i class="fa fa-bug" aria-hidden="true"
                            style="margin-right: 8px;"></i></i>Report
                    </a>
                @endif
                @if (Helper::hasRight('json.view'))
                    <a class="nav-link {{ Route::is('admin.json') ? 'active' : '' }}"
                        href="{{ route('admin.json') }}"> <i class="fa fa-caret-right" aria-hidden="true"
                            style="margin-right: 8px;"></i>Json Upload
                    </a>
                @endif
                @if (Helper::hasRight('previlege.view'))
                    <a class="nav-link {{ Route::is('previleges.index') ? 'active' : '' }}"
                        href="{{ route('previleges.index') }}"> <i class="fa fa-unlock-alt" aria-hidden="true"
                            style="margin-right: 8px;"></i> Previlege Password
                    </a>
                @endif
            </div>
        </div>
    </nav>
</div>
