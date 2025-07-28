<!DOCTYPE html>
<html lang="{{ session('app_locale') }}" dir="">

<head>
    <meta content="text/html; charset=UTF-8" http-equiv="Content-Type">
    <meta content="IE=edge" http-equiv="X-UA-Compatible">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Multipurpose, super flexible, powerful, clean modern responsive bootstrap 5 admin template"
        name="description">
    <meta
        content="admin template, axelit admin template, dashboard template, flat admin template, responsive admin template, web app"
        name="keywords">
    <meta content="la-themes" name="author">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('assets/images/logo/scms.png') }}" rel="icon" type="image/x-icon">
    <link href="{{ asset('assets/images/logo/scms.png') }}" rel="shortcut icon" type="image/x-icon">

    <title> @yield('title', 'Index') - {{__('SCMS')}} </title>
    @include('partials.css')
</head>

<body>
    <div class="app-wrapper">

        <div class="loader-wrapper">
            <div class="app-loader">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <!-- Menu Navigation starts -->
        @include('partials.sidebar')
        <!-- Menu Navigation ends -->

        <div class="app-content">
            <div class="">
                <!-- Header Section starts -->
                @include('partials.header', ['data' => $data ?? []])
                <!-- Header Section ends -->

                <!-- Body main section starts -->
                @yield('main-content')
                <!-- Body main section ends -->

                <!-- tap on top -->
                <div class="go-top">
                    <span class="progress-value">
                        <i class="ti ti-chevron-up"></i>
                    </span>
                </div>

                <!-- Footer Section starts-->
                @include('partials.footer')
                <!-- Footer Section ends-->
            </div>
        </div>
    </div>
    <script>
        window.AppRoutes = {
            clients: "{{ route( 'clients') }}",
            clientDepartments: "{{ route('client.departments') }}",
            hierLevels: "{{ route('hier.levels') }}",
            orgHierDetail: "{{ route('org.hier.detail') }}",
            searchHierarchy: "{{ route('search.hierarchy') }}",
        };

        const sessionClientId = "{{ session('user_role_levels.client_id') }}";
        const sessionHierarchyLevelId = "{{ session('user_role_levels.org_hier_level_id') }}";
        const sessionDepartmentId = "{{ session('user_role_levels.user_dept_id') }}";
        window.hierarchyDetails = @json($hierarchyDetails);
    </script>
    <!-- Bootstrap JS -->
    @include('partials.script')

</body>

</html>