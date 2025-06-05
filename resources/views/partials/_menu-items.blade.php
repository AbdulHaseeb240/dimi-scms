{{-- Define helper function only once --}}
@once
    @php
        /**
         * Recursively check if current menu or its children are active.
         */
        function menu_has_active($item, $allItems) {
            if ($item->route && Route::currentRouteName() === $item->route) {
                return true;
            }

            foreach ($allItems->where('parent_id', $item->id) as $child) {
                if (menu_has_active($child, $allItems)) {
                    return true;
                }
            }

            return false;
        }
    @endphp
@endonce

{{-- Now use the function in your menu loop --}}
@foreach ($menus as $menu)
    @php
        $children = $menuItems->where('parent_id', $menu->id);
        $isExpanded = menu_has_active($menu, $menuItems);
    @endphp

    @if ($children->count())
        <li class="{{ $isExpanded ? 'active' : '' }}">
            <a data-bs-toggle="collapse"
               href="#menu-{{ $menu->id }}"
               aria-expanded="{{ $isExpanded ? 'true' : 'false' }}">
                <i class="{{ $menu->icon ?? 'iconoir-grid' }}"></i> {{ $menu->title }}
            </a>

            <ul class="collapse {{ $isExpanded ? 'show' : '' }}" id="menu-{{ $menu->id }}">
                @include('partials._menu-items', ['menus' => $children, 'menuItems' => $menuItems])
            </ul>
        </li>
    @else
        <li class="no-sub {{ $isExpanded ? 'active' : '' }}">
            <a href="{{ $menu->route ? route($menu->route) : '#' }}">
                <i class="{{ $menu->icon ?? 'iconoir-view-grid' }}"></i> {{ $menu->title }}
            </a>
        </li>
    @endif
@endforeach
