@once
@php
function active_path_ids($items, $route): array
{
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
if (!isset($GLOBALS['__uid'])) { $GLOBALS['__uid'] = 0; }
@endphp
@endonce

@foreach ($menus as $k=> $menu)
@php
$key = $k;
$uid = ++$GLOBALS['__uid'];
$children = $menuItems->where('parent_id', $menu->id);
$isOpen = in_array($menu->id, $activePathIds, true);
$isCurrent = $menu->route && $menu->route === $currentRoute;
@endphp
@if ($children->count())
<li data-uid="{{ $uid }}" class="{{ $isOpen ? 'active' : '' }}">
  <a href="#submenu-{{ $uid }}"
    data-bs-toggle="collapse"
    aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
    class="{{ $isOpen ? '' : 'collapsed' }}">
    <i class="{{ $menu->icon ?? 'iconoir-grid' }}"></i>
    {{ $menu->title }}
  </a>
<ul data-uid="{{ $uid }}" id="submenu-{{ $uid }}"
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
@php
$isCurrent = $menu->route && $menu->route === $currentRoute;
@endphp
<li class="no-sub {{ $isCurrent ? 'active' : '' }}">
  <a class="{{ $isCurrent ? 'text-primary fw-bold' : '' }}" href="{{ $menu->route ? route($menu->route) : '#' }}">
    <i class="{{ $menu->icon ?? 'iconoir-view-grid' }}"></i> {{ $menu->title }}
  </a>
</li>
@endif


@endforeach

<script>
document.addEventListener('DOMContentLoaded', () => {
  const currentUrl = window.location.href;

  // STEP 1: Mark active menus that are already shown
  document.querySelectorAll('li[data-uid]').forEach(li => {
    const uid = li.getAttribute('data-uid');
    const submenu = document.querySelector(`ul[data-uid="${uid}"]`);
    if (submenu && submenu.classList.contains('show')) {
      li.classList.add('main-active-class');
    }
  });

  // STEP 2: Collapse all menus that are NOT in the active path
  setTimeout(() => {
    // Handle <li class="no-sub">
    document.querySelectorAll('.no-sub').forEach(li => {
      const anchor = li.querySelector('a');
      if (anchor && anchor.href === currentUrl) {
        li.classList.add('active');
      } else {
        li.classList.remove('active');
      }
    });

    // Collapse unrelated submenus
    document.querySelectorAll('li[data-uid]').forEach(li => {
      if (!li.classList.contains('main-active-class')) {
        const uid = li.getAttribute('data-uid');
        const submenu = document.querySelector(`ul[data-uid="${uid}"]`);
        if (submenu && submenu.classList.contains('show')) {
          submenu.classList.remove('show');
        }

        // Remove nested actives if not in path
        li.querySelectorAll('li.active').forEach(inner => {
          inner.classList.remove('active');
        });
      }
    });
  }, 300);
});
</script>
