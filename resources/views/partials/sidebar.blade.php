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
            @foreach ($menuItems->whereNull('parent_id') as $parent)

                        @php
                            $children = $menuItems->where('parent_id', $parent->id);
                        @endphp

                        @if ($children->count())
                            {{-- Parent with submenu --}}
                            <li>
                                <a data-bs-toggle="collapse" href="#menu-{{ $parent->id }}" aria-expanded="false">
                                    <i class="{{ $parent->icon ?? 'iconoir-grid' }}"></i>
                                    {{ $parent->title }}
                                </a>
                                <ul class="collapse" id="menu-{{ $parent->id }}">
                                    @foreach ($children as $child)
                                        <li>
                                            <a href="{{ route($child->route) }}">
                                                {{ $child->title }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            {{-- Single menu without child --}}
                            <li class="no-sub">
                                <a href="{{ $parent->route ? route($parent->route) : '#' }}">
                                    <i class="{{ $parent->icon ?? 'iconoir-view-grid' }}"></i>
                                    {{ $parent->title }}
                                </a>
                            </li>
                        @endif
            @endforeach
        </ul>
    </div>
</nav>