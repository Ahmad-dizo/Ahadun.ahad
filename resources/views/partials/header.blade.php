{{-- Sehemu hii inaonyesha nembo, viungo vya kurasa na lugha ya tovuti. --}}
<header class="site-header">
    <div class="wrap site-header-row">
        <a class="brand" href="{{ route('home') }}#juu" aria-label="Ahadun Ahad Studio">
            <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="Ahadun Ahad Studio">
        </a>
        <nav class="nav" aria-label="{{ __('home.nav_label') }}">
            <a class="nav-link {{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}#juu" @if (request()->routeIs('home')) aria-current="page" @endif>{{ __('common.nav_home') }}</a>
            <a class="nav-link {{ request()->routeIs('about') ? 'on' : '' }}" href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>{{ __('common.nav_about') }}</a>
            <a class="nav-link {{ request()->routeIs('projects') ? 'on' : '' }}" href="{{ request()->routeIs('home') ? '#miradi' : route('projects') }}" @if (request()->routeIs('projects')) aria-current="page" @endif>{{ __('common.nav_projects') }}</a>
            <a class="nav-link" href="{{ route('home') }}#podcast">{{ __('home.nav_podcast') }}</a>
            <a class="nav-link {{ request()->routeIs('articles') ? 'on' : '' }}" href="{{ request()->routeIs('home') ? '#makala' : route('articles') }}" @if (request()->routeIs('articles')) aria-current="page" @endif>{{ __('common.nav_articles') }}</a>
            <a class="nav-link {{ request()->routeIs('support') ? 'on' : '' }}" href="{{ route('support') }}" @if (request()->routeIs('support')) aria-current="page" @endif>{{ __('common.nav_support') }}</a>
            <a class="nav-link {{ request()->routeIs('contact') ? 'on' : '' }}" href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>{{ __('common.nav_contact') }}</a>
            <div class="lang" role="group" aria-label="{{ __('home.language_label') }}">
                <a class="lang-btn {{ app()->getLocale() === 'sw' ? 'on' : '' }}" href="{{ route('lang.switch', ['locale' => 'sw']) }}" @if (app()->getLocale() === 'sw') aria-current="true" @endif>SW</a>
                <a class="lang-btn {{ app()->getLocale() === 'en' ? 'on' : '' }}" href="{{ route('lang.switch', ['locale' => 'en']) }}" @if (app()->getLocale() === 'en') aria-current="true" @endif>EN</a>
            </div>
            <details class="mobile-menu">
                <summary aria-label="{{ __('common.menu_open') }}"><span></span><span></span></summary>
                <div class="mobile-menu-panel">
                    <a class="nav-link" href="{{ route('home') }}">{{ __('common.nav_home') }}</a>
                    <a class="nav-link" href="{{ route('about') }}">{{ __('common.nav_about') }}</a>
                    <a class="nav-link" href="{{ route('projects') }}">{{ __('common.nav_projects') }}</a>
                    <a class="nav-link" href="{{ route('home') }}#podcast">{{ __('home.nav_podcast') }}</a>
                    <a class="nav-link" href="{{ route('articles') }}">{{ __('common.nav_articles') }}</a>
                    <a class="nav-link" href="{{ route('support') }}">{{ __('common.nav_support') }}</a>
                    <a class="nav-link" href="{{ route('contact') }}">{{ __('common.nav_contact') }}</a>
                </div>
            </details>
        </nav>
    </div>
</header>
