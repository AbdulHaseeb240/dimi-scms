<nav>
    <div class="app-logo">
        <a class="logo d-inline-block" href="#">
            <img alt="logo" src="{{ asset('assets/images/logo/1.png') }}">
        </a>
        <span class="bg-light-primary toggle-semi-nav">
            <i class="ti ti-chevrons-right f-s-20"></i>
        </span>
    </div>


    <div class="app-nav" id="app-simple-bar">
        <ul class="main-nav p-0 mt-2">
            @include('partials._menu-items', ['menus' => $menuItems->whereNull('parent_id'), 'menuItems' => $menuItems])
        </ul>
    </div>
</nav>