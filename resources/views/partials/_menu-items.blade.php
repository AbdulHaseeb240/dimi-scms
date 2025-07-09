 @once
<<<<<<< HEAD
  @php
  function active_path_ids($items, $route): array {
  $path = [];
  $node = $items->firstWhere('route', $route);
  while ($node) {
  $path[] = $node->id;
  $node = $items->firstWhere('id', $node->parent_id);
  }
  return $path;
  }
  $currentRoute = Route::currentRouteName();
  $activePathIds = active_path_ids($menuItems, $currentRoute);
=======
 @php
 function active_path_ids($items, $route): array {
 $path = [];
 $node = $items->firstWhere('route', $route);
 while ($node) {
 $path[] = $node->id;
 $node = $items->firstWhere('id', $node->parent_id);
 }
 return $path;
 }
 $currentRoute = Route::currentRouteName();
 $activePathIds = active_path_ids($menuItems, $currentRoute);
>>>>>>> 9c182b950c316c6d969143510f42d49cfd88aa37

 if (!isset($GLOBALS['__uid'])) {
 $GLOBALS['__uid'] = 0;
 }
 @endphp
 @endonce

 @foreach ($menus as $k => $menu)
 @php
 $key = $k;
 $uid = ++$GLOBALS['__uid'];
 $children = $menuItems->where('parent_id', $menu->id);
 $isOpen = in_array($menu->id, $activePathIds, true);
 $isCurrent = $menu->route && $menu->route === $currentRoute;
 $menuUrl = $menu->route ? route($menu->route) : 'javascript:void(0)';
 @endphp

 @if ($children->count())
 <li data-index="{{ $key }}">
   <a href="#submenu-{{ $uid }}"
     data-bs-toggle="collapse"
     aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
     class="{{ $isOpen ? '' : 'collapsed' }}">
     <i class="{{ $menu->icon ?? 'iconoir-grid' }}"></i>
     {{ $menu->title }}
   </a>
   <ul data-index="{{ $key }}" id="submenu-{{ $uid }}"
     class="submenu collapse {{ $isOpen ? 'show' : '' }}"
     data-bs-parent="#sidebar-root">
     @include('partials._menu-items', [
     'menus' => $children,
     'menuItems' => $menuItems,
     'activePathIds' => $activePathIds,
     'currentRoute' => $currentRoute
     ])
   </ul>
 </li>
 @else
 <li class="no-sub">
   <a class="{{ $isCurrent ? 'text-primary fw-bold' : '' }}"
     href="{{ $menuUrl }}">
     <i class="{{ $menu->icon ?? 'iconoir-view-grid' }}"></i>
     {{ $menu->title }}
   </a>
 </li>
 @endif
 @endforeach

 <script>
  window.onload = () => {
    // Delay execution by 300 milliseconds
    setTimeout(() => {
      const currentUrl = window.location.origin + window.location.pathname;

      // Step 1: Remove all active/expanded states
      document.querySelectorAll('li[data-index], .no-sub').forEach(li => {
        li.classList.remove('active', 'main-active-class');
      });

      document.querySelectorAll('.submenu').forEach(ul => {
        ul.classList.remove('show');
      });

      document.querySelectorAll('a[data-bs-toggle="collapse"]').forEach(a => {
        a.setAttribute('aria-expanded', 'false');
      });

      // Step 2: Find the matching <a> tag by URL
      const activeLink = Array.from(document.querySelectorAll('a[href^="' + window.location.origin + '"]'))
        .find(a => {
          const href = a.getAttribute('href');
          return !href.startsWith('#submenu-') && a.href.split(/[?#]/)[0] === currentUrl;
        });

      if (activeLink) {
        const activeLi = activeLink.closest('li');
        if (activeLi) {
          activeLi.classList.add('active');

          // 🔁 Traverse up and activate all parent menus
          let currentUl = activeLi.closest('ul.submenu');
          while (currentUl) {
            const parentLi = currentUl.closest('li[data-index]');
            if (parentLi) {
              parentLi.classList.add('main-active-class');

              // Expand submenu
              currentUl.classList.add('show');

              // Set aria-expanded to true
              const toggleAnchor = parentLi.querySelector('a[data-bs-toggle="collapse"]');
              if (toggleAnchor) {
                toggleAnchor.setAttribute('aria-expanded', 'true');
                toggleAnchor.classList.remove('collapsed');
              }
            }

            // Move one level up
            currentUl = parentLi?.closest('ul.submenu');
          }
        }
      }

      // Step 3: Collapse everything else
      document.querySelectorAll('li[data-index]').forEach(li => {
        if (!li.classList.contains('main-active-class')) {
          const submenu = li.querySelector('.submenu');
          const anchor = li.querySelector('a[data-bs-toggle="collapse"]');
          if (submenu) submenu.classList.remove('show');
          if (anchor) anchor.setAttribute('aria-expanded', 'false');
        }
      });
    }, 300); // Adjust delay as needed (in milliseconds)
  };
</script>
