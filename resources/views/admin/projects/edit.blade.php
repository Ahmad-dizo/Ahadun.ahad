@extends('admin.layout')

@section('title', __('admin.edit_project'))

@section('content')
    <main class="admin-dashboard">
        <header class="admin-topbar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img class="admin-brand-logo" src="{{ asset('images/logo.png') }}" alt="">
                <span class="admin-brand-wordmark"><strong>Ahadun Ahad</strong><small>Design &amp; Engineering Studio</small></span>
            </a>
            <div class="admin-topbar-actions">
                @include('admin.partials.language-switch')
                <form method="POST" action="{{ route('admin.logout') }}" data-confirm-message="{{ __('admin.logout_confirm') }}" data-confirm-accept="{{ __('admin.sign_out') }}">
                    @csrf
                    <button class="admin-logout" type="submit">
                        <svg class="admin-logout-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        {{ __('admin.sign_out') }}
                    </button>
                </form>
            </div>
        </header>

        <div class="admin-page-heading">
            <div>
                <p class="admin-eyebrow admin-eyebrow--welcome">{{ __('admin.projects_title') }}</p>
                <h1>{{ __('admin.edit_project') }}</h1>
            </div>
        </div>

        @include('admin.projects.form', ['formAction' => route('admin.projects.update', $project), 'formMethod' => 'PUT'])
    </main>
@endsection
