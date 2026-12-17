<nav class="admin-language-switch" aria-label="{{ __('common.language_switch') }}">
    <a href="{{ route('lang.switch', ['locale' => 'sw']) }}" lang="sw" hreflang="sw" @class(['is-active' => app()->getLocale() === 'sw']) aria-current="{{ app()->getLocale() === 'sw' ? 'true' : 'false' }}">{{ __('admin.sw_language_name') }}</a>
    <a href="{{ route('lang.switch', ['locale' => 'en']) }}" lang="en" hreflang="en" @class(['is-active' => app()->getLocale() === 'en']) aria-current="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">{{ __('admin.en_language_name') }}</a>
</nav>
