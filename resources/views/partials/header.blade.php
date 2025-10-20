<header class="header-main">
    <style>
        .role-container {
            background: rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 8px;
            padding: 8px 12px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .role-badge {
            display: flex;
            flex-direction: column;
        }
        
        .role-name {
            font-weight: 600;
            font-size: 0.85rem;
            color: #333;
            margin-bottom: 2px;
        }
        
        .role-details {
            display: flex;
            font-size: 0.7rem;
            color: rgba(0, 0, 0, 0.7);
        }
        
        .role-type, .role-hierarchy {
            margin-right: 4px;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .text-muted {
            color: rgba(0, 0, 0, 0.6) !important;
        }
        
        /* Hide role display on mobile screens */
        @media (max-width: 767px) {
            .role-display-desktop {
                display: none;
            }
        }
        
        /* Show role display in profile menu on mobile */
        .role-display-mobile {
            display: none;
            padding: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 767px) {
            .role-display-mobile {
                display: block;
            }
        }
        
        .mobile-role-container {
            background: rgba(0, 0, 0, 0.03);
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 1rem;
        }
    </style>
    <div class="container-fluid">
        <div class="row">
            <div class="col-6 col-sm-4 d-flex align-items-center header-left p-0">
                <span class="header-toggle me-3">
                    <i class="iconoir-view-grid"></i>
                </span>
            </div>
            <div class="col-6 col-sm-8 d-flex align-items-center justify-content-end header-right p-0">
                <ul class="d-flex align-items-center">
                    <li class="nav-item dropdown role-display-desktop">
                        @php
                        $activeRoleId = session('active_role_id');
                        $userRoleLevel = session('user_role_levels') ?? [];
                        
                        // Find the active role details
                        $activeRole = null;
                        $roleName = '';
                        $roleType = '';
                        $roleHierarchy = '';
                        
                        // Check how many roles the user has
                        $userRolesCount = isset($data['authUserPerms']) ? count($data['authUserPerms']) : 0;
                        
                        if ($activeRoleId && isset($data['authUserPerms'])) {
                            foreach($data['authUserPerms'] as $perm) {
                                if ($perm->role_id == $activeRoleId) {
                                    $role = $data['header_roles']->firstWhere('id', $perm->role_id);
                                    if ($role) {
                                        $roleName = $role->name ?? '';
                                        $roleType = $perm->user_type ?? '';
                                        $roleHierarchy = $perm->hierarchy_name ?? '';
                                        $activeRole = $role;
                                        break;
                                    }
                                }
                            }
                        }
                        @endphp
                        
                        @if($activeRole)
                        <div class="d-flex align-items-center mt-2 role-container">
                            <div class="role-badge me-2">
                                <div class="role-name">{{ $roleName }}</div>
                                <div class="role-details">
                                    <span class="role-type">{{ $roleType }}</span>
                                    @if($roleHierarchy)
                                    <span class="role-hierarchy">| {{ $roleHierarchy }}</span>
                                    @endif
                                </div>
                            </div>
                            @if($userRolesCount > 1)
                                <a href="{{ route('select.role') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="ti ti-exchange me-1"></i>Change
                                </a>
                            @endif
                        </div>
                        @else
                        <div class="d-flex align-items-center mt-2">
                            <span class="me-2 text-muted">No Role Selected</span>
                            <a href="{{ route('select.role') }}" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-user-plus me-1"></i>Select Role
                            </a>
                        </div>
                        @endif
                    </li>
                    <li class="header-language">
                        <div class="flex-shrink-0 dropdown" id="lang_selector">
                            <a class="d-block head-icon ps-0" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                                <div class="lang-flag">
                                    <span class="flag rounded-circle overflow-hidden">
                                        @if(session('app_locale', config('app.locale')) == 'URD')
                                        <i class="flag-icon flag-icon-pakistan flag-icon-squared b-r-10 f-s-22"></i>
                                        @else
                                        <i class="flag-icon flag-icon-usa flag-icon-squared b-r-10 f-s-22"></i>
                                        @endif
                                    </span>
                                </div>
                            </a>
                            <ul class="dropdown-menu language-dropdown header-card border-0">
                                <li class="lang dropdown-item p-2 {{ session('app_locale', config('app.locale')) == 'ENG' ? 'selected' : '' }}">
                                    <form action="{{ route('switch-language') }}" method="POST" id="langForm-en">
                                        @csrf
                                        <input type="hidden" name="lang" value="ENG">
                                        <button type="submit" class="btn text-start w-100 d-flex align-items-center p-0 border-0 bg-transparent" data-bs-placement="top" data-bs-toggle="tooltip" title="US">
                                            <i class="flag-icon flag-icon-usa flag-icon-squared b-r-10 f-s-22"></i>
                                            <span class="ps-2">English</span>
                                        </button>
                                    </form>
                                </li>
                                <li class="lang dropdown-item p-2 {{ session('app_locale', config('app.locale')) == 'URD' ? 'selected' : '' }}">
                                    <form action="{{ route('switch-language') }}" method="POST" id="langForm-ur">
                                        @csrf
                                        <input type="hidden" name="lang" value="URD">
                                        <button type="submit" class="btn text-start w-100 d-flex align-items-center p-0 border-0 bg-transparent" data-bs-placement="top" data-bs-toggle="tooltip" title="PK">
                                            <i class="flag-icon flag-icon-pak flag-icon-squared b-r-10 f-s-22"></i>
                                            <span class="ps-2">اردو</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="header-notification">
                        <a aria-controls="notificationcanvasRight" class="d-block head-icon position-relative"
                            data-bs-target="#notificationcanvasRight" data-bs-toggle="offcanvas" href="#" role="button">
                            <i class="iconoir-bell"></i>
                            <span
                                class="position-absolute translate-middle p-1 bg-success border border-light rounded-circle animate__animated animate__fadeIn animate__infinite animate__slower"></span>
                        </a>
                        <div aria-labelledby="notificationcanvasRightLabel"
                            class="offcanvas offcanvas-end header-notification-canvas" id="notificationcanvasRight"
                            tabindex="-1">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="notificationcanvasRightLabel">
                                    Notification</h5>
                                <button aria-label="Close" class="btn-close" data-bs-dismiss="offcanvas"
                                    type="button"></button>
                            </div>
                            <div class="offcanvas-body notification-offcanvas-body app-scroll p-0">
                                <div class="head-container notification-head-container">
                                    <!-- Removed the existing notification message -->
                                    <div class="hidden-massage py-4 px-3 text-center">
                                        <img alt="Coming Soon" class="w-50 h-50 mb-3 mt-2"
                                            src="{{asset('assets/images/icons/bell.png')}}">
                                        <div>
                                            <h6 class="mb-0">Coming Soon</h6>
                                            <p class="text-secondary">Notifications are coming soon! Stay tuned for updates.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="header-profile">
                        <a aria-controls="profilecanvasRight" class="d-block head-icon"
                            data-bs-target="#profilecanvasRight" data-bs-toggle="offcanvas" href="#" role="button">
                            <img alt="avtar" class="b-r-50 h-35 w-35 bg-dark"
                                src="{{ isset($orgProfileImg['image_url']) ? $orgProfileImg['image_url'] : asset('assets/images/profile-app/scms.jpg') }}">
                        </a>

                        <div aria-labelledby="profilecanvasRight" class="offcanvas offcanvas-end header-profile-canvas"
                            id="profilecanvasRight" tabindex="-1">
                            <div class="offcanvas-body app-scroll">
                                <ul class="">
                                    <li class="role-display-mobile">
                                        @if($activeRole)
                                        <div class="mobile-role-container">
                                            <div class="role-badge mb-2">
                                                <div class="role-name">{{ $roleName }}</div>
                                                <div class="role-details">
                                                    <span class="role-type">{{ $roleType }}</span>
                                                    @if($roleHierarchy)
                                                    <span class="role-hierarchy">| {{ $roleHierarchy }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($userRolesCount > 1)
                                                <a href="{{ route('select.role') }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="ti ti-exchange me-1"></i>Change Role
                                                </a>
                                            @endif
                                        </div>
                                        @else
                                        <div class="mobile-role-container">
                                            <div class="text-muted mb-2">No Role Selected</div>
                                            <a href="{{ route('select.role') }}" class="btn btn-sm btn-outline-primary w-100">
                                                <i class="ti ti-user-plus me-1"></i>Select Role
                                            </a>
                                        </div>
                                        @endif
                                    </li>
                                    
                                    <li class="d-flex gap-3 mb-3">
                                        <div class="d-flex-center">
                                            <span class="h-45 w-45 d-flex-center b-r-10 position-relative">
                                                <img alt="" class="img-fluid b-r-10"
                                                    src="{{ isset($orgProfileImg['image_url']) ? $orgProfileImg['image_url'] : asset('assets/images/profile-app/scms.jpg') }}">
                                            </span>
                                        </div>
                                        <div class="text-center mt-2">
                                            <h6 class="mb-0"> {{Auth::user()->account_title}} </h6>
                                        </div>
                                    </li>

                                    <li>
                                        <a class="f-w-500" href="{{env('PAKAUTH_PROFILE_URL')}}" target=" _blank">
                                            <i class="iconoir-user-love pe-1 f-s-20"></i> Profile
                                            Details
                                        </a>
                                    </li>
                                    <li class="app-divider-v dotted py-1"></li>

                                    <li>
                                        <a class="mb-0 btn btn-light-danger btn-sm justify-content-center "
                                            href="{{url('logout')}}" role="button">
                                            <i class="ph-duotone  ph-sign-out pe-1 f-s-20"></i> Log Out
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>