{{-- Footer ya pamoja yenye viungo vya kurasa kuu. --}}
<footer class="site-footer">
    <div class="wrap site-footer-row">
        <div>
            <a class="brand" href="{{ route('home') }}" aria-label="Ahadun Ahad Studio">
                <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="Ahadun Ahad Studio">
            </a>
            <nav class="site-footer-links" aria-label="{{ __('common.quick_links') }}">
                <a class="site-footer-link" href="{{ route('about') }}">{{ __('common.nav_about') }}</a>
                <a class="site-footer-link" href="{{ route('projects') }}">{{ __('common.nav_projects') }}</a>
                <a class="site-footer-link" href="{{ route('articles') }}">{{ __('common.nav_articles') }}</a>
                <a class="site-footer-link" href="{{ route('support') }}">{{ __('common.nav_support') }}</a>
                <a class="site-footer-link" href="{{ route('contact') }}">{{ __('common.nav_contact') }}</a>
            </nav>
            <nav class="site-footer-links" aria-label="{{ __('common.socials') }}">
                <a class="social-link" href="https://www.instagram.com/ahadun.ahad.studio/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg class="social-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.6" cy="6.7" r=".8" fill="currentColor" stroke="none"/></svg>
                    <span>Instagram</span>
                </a>
                <a class="social-link" href="https://www.threads.net/@ahadun.ahad.studio" target="_blank" rel="noopener noreferrer" aria-label="Threads">
                    <svg class="social-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18.4 8.4c-.9-2.6-3-4-6.2-4-4.4 0-7.2 3-7.2 7.8 0 4.9 2.5 7.7 6.8 7.7 3.3 0 5.4-1.8 5.4-4.5 0-2.4-1.7-3.8-4.4-3.8-2.1 0-3.5 1-3.5 2.5 0 1.3.9 2.1 2.3 2.1 1.9 0 3.1-1.2 3.1-3.3 0-3.6-2-5.9-5.2-5.9"/><path d="M13.1 11.8c2.6.2 4.5 1.2 6.2 3"/></svg>
                    <span>Threads</span>
                </a>
                <a class="social-link" href="https://chat.whatsapp.com/FoeLN2YEfr0CLgwXvTEySQ?mode=wwt" target="_blank" rel="noopener noreferrer" aria-label="{{ __('common.whatsapp_label') }}">
                    <svg class="social-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1.1.1-1.8-.1-.4-.1-1-.3-1.7-.6-3-1.3-4.9-4.3-5-4.5-.1-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.7 1.2 1.6 1.9 1.1 1 2 1.3 2.3 1.4.3.1.5.1.6-.1l.8-1c.2-.3.4-.2.7-.1l1.9.9c.3.1.5.2.5.3.1.2.1.8-.1 1.4z"/></svg>
                    <span>WhatsApp</span>
                </a>
                <a class="site-footer-link" href="https://ahadunahadstudio.substack.com" target="_blank" rel="noopener noreferrer">Substack</a>
            </nav>
        </div>
        <p>{{ __('common.copyright') }} · Dar es Salaam</p>
    </div>
</footer>
