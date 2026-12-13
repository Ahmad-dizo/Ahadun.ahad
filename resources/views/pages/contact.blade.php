@extends('layouts.site')
@section('title', __('contact.title').' | '.__('common.brand'))
@section('meta_description', __('contact.description'))
@section('content')
    <section class="page-hero">
        <div class="wrap page-hero-grid">
            <p class="eyebrow">{{ __('contact.kicker') }}</p>
            <h1 class="page-title">{{ __('contact.headline') }}</h1>
            <p class="page-lead">{{ __('contact.description') }}</p>
        </div>
    </section>
    <section class="page-section">
        <div class="wrap contact-panel">
            <div><p class="eyebrow">{{ __('contact.connect_kicker') }}</p><h2 class="sec-title">{{ __('contact.connect_title') }}</h2><p class="sec-text">{{ __('contact.connect_text') }}</p></div>
            <div class="contact-actions">
                <a class="btn-main social-action" href="https://www.instagram.com/ahadun.ahad.studio/" target="_blank" rel="noopener noreferrer">
                    <svg class="social-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.6" cy="6.7" r=".8" fill="currentColor" stroke="none"/></svg>
                    Instagram <span aria-hidden="true">&#8599;</span>
                </a>
                <a class="btn-line social-action" href="https://www.threads.net/@ahadun.ahad.studio" target="_blank" rel="noopener noreferrer">
                    <svg class="social-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18.4 8.4c-.9-2.6-3-4-6.2-4-4.4 0-7.2 3-7.2 7.8 0 4.9 2.5 7.7 6.8 7.7 3.3 0 5.4-1.8 5.4-4.5 0-2.4-1.7-3.8-4.4-3.8-2.1 0-3.5 1-3.5 2.5 0 1.3.9 2.1 2.3 2.1 1.9 0 3.1-1.2 3.1-3.3 0-3.6-2-5.9-5.2-5.9"/><path d="M13.1 11.8c2.6.2 4.5 1.2 6.2 3"/></svg>
                    Threads <span aria-hidden="true">&#8599;</span>
                </a>
                <a class="btn-line social-action" href="https://chat.whatsapp.com/FoeLN2YEfr0CLgwXvTEySQ?mode=wwt" target="_blank" rel="noopener noreferrer">
                    <svg class="social-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1.1.1-1.8-.1-.4-.1-1-.3-1.7-.6-3-1.3-4.9-4.3-5-4.5-.1-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.7 1.2 1.6 1.9 1.1 1 2 1.3 2.3 1.4.3.1.5.1.6-.1l.8-1c.2-.3.4-.2.7-.1l1.9.9c.3.1.5.2.5.3.1.2.1.8-.1 1.4z"/></svg>
                    {{ __('common.whatsapp_label') }} <span aria-hidden="true">&#8599;</span>
                </a>
                <a class="btn-line" href="https://ahadunahadstudio.substack.com" target="_blank" rel="noopener noreferrer">{{ __('contact.substack') }} <span aria-hidden="true">&#8599;</span></a>
            </div>
        </div>
    </section>
@endsection
