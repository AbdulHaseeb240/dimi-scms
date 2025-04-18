

@foreach ($menus as $menu)
    @php
        $children = $menuItems->where('parent_id', $menu->id);
    @endphp

    @if ($children->count())
        <li>
            <a data-bs-toggle="collapse" href="#menu-{{ $menu->id }}" aria-expanded="false">
                <i class="{{ $menu->icon ?? 'iconoir-grid' }}"></i> {{ $menu->title }}
            </a>
            <ul class="collapse" id="menu-{{ $menu->id }}">
                @include('partials._menu-items', ['menus' => $children, 'menuItems' => $menuItems])
            </ul>
        </li>
    @else
        <li class="no-sub">
            <a href="{{ $menu->route ? route($menu->route) : '#' }}">
                <i class="{{ $menu->icon ?? 'iconoir-view-grid' }}"></i> {{ $menu->title }}
            </a>
        </li>
    @endif
@endforeach