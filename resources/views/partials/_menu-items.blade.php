@once
    @php
        function active_path_ids($items, $route): array
        {
            $path = [];
            $node = $items->firstWhere('route', $route);
            while ($node) {
                $path[] = $node->id;
                $node   = $items->firstWhere('id', $node->parent_id);
            }
            return $path;
        }
        $currentRoute  = Route::currentRouteName();
        $activePathIds = active_path_ids($menuItems, $currentRoute);
        if (!isset($GLOBALS['__uid'])) { $GLOBALS['__uid'] = 0; }
    @endphp
@endonce

@foreach ($menus as $k=> $menu)
    @php
        $key        = $k;          
        $uid        = ++$GLOBALS['__uid'];        
        $children   = $menuItems->where('parent_id', $menu->id);
        $isOpen     = in_array($menu->id, $activePathIds, true);
        $isCurrent  = $menu->route && $menu->route === $currentRoute;
    @endphp 
    @if ($children->count())
        <li data-index="{{ $key }}" class="{{ $isOpen ? 'active' : '' }}">
            <a  href="#submenu-{{ $uid }}"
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
                        'menus'         => $children,
                        'menuItems'     => $menuItems,
                        'activePathIds' => $activePathIds,
                        'currentRoute'  => $currentRoute
                ])
            </ul>
        </li>
   @else
    <li class="no-sub {{ $isOpen ? 'active' : '' }}">
        <a class="" href="{{ $menu->route ? route($menu->route) : '#' }}">
            <i class="{{ $menu->icon ?? 'iconoir-view-grid' }}"></i>  {{ $menu->title }}
        </a>
    </li>
@endif

@endforeach
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('li[data-index]').forEach(li => {
    const index = li.getAttribute('data-index');
    const ul = document.querySelector(`ul[data-index="${index}"]`);
    if (ul && ul.classList.contains('show')) {
      li.classList.add('main-active-class');
    }
  });

  setTimeout(() => {
      document.querySelectorAll('li[data-index]').forEach(li => {
        $('.no-sub').removeClass('active');
        if (li.classList.contains('main-active-class')) {
          
          return; 
        }
        const index = li.getAttribute('data-index');
        const ul = document.querySelector(`ul[data-index="${index}"]`);
        if (ul && ul.classList.contains('collapse') && ul.classList.contains('show')) {
          ul.classList.remove('show');
          // ul ke andar jitne bhi li.active hai, unse active class hatao
          ul.querySelectorAll('li.active').forEach(innerLi => {
            innerLi.classList.remove('active');
          });
        }
      });
  }, 500);
});

</script>