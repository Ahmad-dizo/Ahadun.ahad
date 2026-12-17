@extends('admin.layout')

@section('title', __('admin.settings'))

@section('content')
    <main class="admin-dashboard">
        <header class="admin-topbar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img class="admin-brand-logo" src="{{ asset('images/logo.png') }}" alt="">
                <span class="admin-brand-wordmark"><strong>Ahadun Ahad</strong><small>Design &amp; Engineering Studio</small></span>
            </a>
            <div class="admin-topbar-actions">
                @include('admin.partials.language-switch')
                <a class="admin-action admin-action--quiet" href="{{ route('admin.dashboard') }}">{{ __('admin.back_to_dashboard') }}</a>
            </div>
        </header>

        <section class="admin-page-heading">
            <div>
                <p class="admin-eyebrow">{{ __('admin.account_security') }}</p>
                <h1>{{ __('admin.settings') }}</h1>
                <p class="admin-intro">{{ __('admin.settings_intro') }}</p>
            </div>
        </section>

        <section class="admin-panel" aria-labelledby="admin-password-settings-title">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-password-settings-title">{{ __('admin.account_security') }}</h2>
                    <p>{{ __('admin.change_password_intro') }}</p>
                </div>
                <a class="admin-action" href="{{ route('admin.password.edit') }}">{{ __('admin.change_password') }}</a>
            </div>
        </section>

        <section class="admin-panel" aria-labelledby="admin-session-settings-title" style="margin-top: 1.25rem">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-session-settings-title">{{ __('admin.session_settings') }}</h2>
                    <p>{{ __('admin.session_settings_intro') }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}" data-confirm-message="{{ __('admin.logout_confirm') }}" data-confirm-accept="{{ __('admin.sign_out') }}">
                    @csrf
                    <button class="admin-logout" type="submit">
                        <svg class="admin-logout-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        {{ __('admin.sign_out') }}
                    </button>
                </form>
            </div>
        </section>
    </main>
@endsection
