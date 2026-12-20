@php
    $routeIs = fn (array $names): bool => request()->routeIs(...array_map(fn (string $name) => 'frontend.'.$name, $names));
    $itemUrl = fn (array $item): string => route('frontend.'.$item['route']).(isset($item['fragment']) ? '#'.$item['fragment'] : '');
@endphp

<nav class="fe-nav" id="fe-nav" aria-label="{{ __('frontend.ui.main_nav') }}" data-nav>
    <div class="fe-nav__head">
        <span>{{ __('frontend.ui.menu') }}</span>
        <button class="fe-iconbtn" type="button" data-menu-close>
            <span class="fe-sr">{{ __('frontend.ui.close') }}</span>
            <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>
    </div>
    <ul class="fe-nav__list">
        @foreach (config('frontend.menu') as $item)
            @php
                $children = $item['children'] ?? [];
                $isActive = $routeIs($item['active'] ?? [$item['route']]);
                $submenuId = 'fe-submenu-'.$item['label'];
            @endphp
            {{-- On desktop "contact" lives in the header's call-to-action button instead. --}}
            <li @class([
                'fe-nav__item--contact' => $item['label'] === 'contact',
                'fe-nav__item--home' => $item['label'] === 'home',
                'fe-nav__item--parent' => $children,
                'is-active' => $isActive && $children,
            ]) @if ($children) data-submenu @endif>
                <a href="{{ $itemUrl($item) }}" @if ($isActive && ! $children) aria-current="page" @endif>
                    {{ __('frontend.nav.'.$item['label']) }}
                </a>

                @if ($children)
                    <button class="fe-nav__toggle" type="button" aria-expanded="false" aria-controls="{{ $submenuId }}" data-submenu-toggle>
                        <span class="fe-sr">{{ __('frontend.nav.submenu', ['item' => __('frontend.nav.'.$item['label'])]) }}</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <ul class="fe-nav__sub" id="{{ $submenuId }}">
                        @foreach ($children as $child)
                            @php $isCurrent = ! isset($child['fragment']) && $routeIs($child['active'] ?? [$child['route']]); @endphp
                            <li>
                                <a href="{{ $itemUrl($child) }}" @if ($isCurrent) aria-current="page" @endif>
                                    {{ __('frontend.nav.'.$child['label']) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
<div class="fe-nav-scrim" data-menu-close hidden></div>
