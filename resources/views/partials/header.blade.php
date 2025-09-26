<header class="header-main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-6 col-sm-4 d-flex align-items-center header-left p-0">
                <span class="header-toggle me-3">
                    <i class="iconoir-view-grid"></i>
                </span>
            </div>
            <div class="col-6 col-sm-8 d-flex align-items-center justify-content-end header-right p-0">
                <ul class="d-flex align-items-center">
                    <li class="nav-item dropdown">
                        <select name="header_role_id" id="header_role_id" class="form-control mt-2" required>
                            @php
                            $userRoleLevel = session('user_role_levels') ?? [];

                            $selectedRoleId = $userRoleLevel['role_id'] ?? null;
                            $selectedOrgHierLevelId = $userRoleLevel['org_hier_level_id'] ?? null;
                            $selectedClientId = $userRoleLevel['client_id'] ?? null;
                            $selectedCountryId = $userRoleLevel['country_id'] ?? null;
                            $selectedUserType = $userRoleLevel['user_type'] ?? null;
                            $selectedUserDeptId = $userRoleLevel['user_dept_id'] ?? null;
                            $selectedhierarchy_details = $userRoleLevel['hierarchy_details'] ?? null;

                            // Session ka last hierarchy_details nikalo
                            $selectedLastHierarchy = null;
                            if ($selectedhierarchy_details) {
                            $decodedSelected = is_string($selectedhierarchy_details)
                            ? json_decode($selectedhierarchy_details, true)
                            : (array) $selectedhierarchy_details;

                            if (!empty($decodedSelected)) {
                            $selectedLastHierarchy = end($decodedSelected);
                            }
                            }
                            @endphp

                            @foreach($data['authUserPerms'] as $perm)
                            @php
                            // Role uthao
                            $role = $data['header_roles']->firstWhere('id', $perm->role_id);
                            if (!$role) continue;

                            // Values from DB (authUserPerms)
                            $org_hier_level_id = $perm->org_hier_level_id;
                            $client_id = $perm->client_id;
                            $country_id = $perm->country_id;
                            $user_type = $perm->user_type;
                            $user_dept_id = $perm->user_dept_id ?? '';
                            $hierarchy = $perm->hierarchy_name ?? '';

                            // Raw hierarchy details (DB side)
                            $decodedRaw = is_string($perm->hierarchy_details)
                            ? json_decode($perm->hierarchy_details, true)
                            : (array) $perm->hierarchy_details;

                            $permLastHierarchy = null;
                            if (!empty($decodedRaw)) {
                            $permLastHierarchy = end($decodedRaw);
                            }

                            // Final check including last hierarchy_details
                            $isSelected =
                            $selectedRoleId == $perm->role_id &&
                            $selectedOrgHierLevelId == $org_hier_level_id &&
                            $selectedClientId == $client_id &&
                            $selectedCountryId == $country_id &&
                            $selectedUserType == $user_type &&
                            $selectedUserDeptId == $user_dept_id &&
                            $selectedLastHierarchy == $permLastHierarchy;
                            @endphp

                            <option value="{{ $perm->id }}"
                                data-org-hier-level-id="{{ $org_hier_level_id }}"
                                data-client-id="{{ $client_id }}"
                                data-country-id="{{ $country_id }}"
                                data-user-type="{{ $user_type }}"
                                data-user-dept-id="{{ $user_dept_id }}"
                                data-raw-hierarchy-details='@json($perm->hierarchy_details)'
                                {{ $isSelected ? 'selected' : '' }}>
                                {{ $role->name }} ({{ $user_type }}) - ({{ $hierarchy }})
                            </option>
                            <!-- <option value="{{ $perm->role_id }}"
                                data-org-hier-level-id="{{ $org_hier_level_id }}"
                                data-client-id="{{ $client_id }}"
                                data-country-id="{{ $country_id }}"
                                data-user-type="{{ $user_type }}"
                                data-user-dept-id="{{ $user_dept_id }}"
                                data-raw-hierarchy-details="{{ $rawHierarchyDetails }}"
                                {{ $isSelected ? 'selected' : '' }}>
                                {{ $role->name }} ({{ $roleSelection }}) - ({{ $hierarchy }})
                            </option> -->
                            @endforeach
                        </select>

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