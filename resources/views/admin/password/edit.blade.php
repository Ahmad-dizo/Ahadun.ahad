@extends('admin.layout')

@section('title', __('admin.change_password'))

@section('content')
    <main class="admin-dashboard">
        <header class="admin-topbar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img class="admin-brand-logo" src="{{ asset('images/logo.png') }}" alt="">
                <span class="admin-brand-wordmark"><strong>Ahadun Ahad</strong><small>Design &amp; Engineering Studio</small></span>
            </a>
            <div class="admin-topbar-actions">
                @include('admin.partials.language-switch')
                @unless (auth()->user()->must_change_password)
                    <a class="admin-action admin-action--quiet" href="{{ route('admin.dashboard') }}">{{ __('admin.back_to_dashboard') }}</a>
                @endunless
            </div>
        </header>

        <section class="admin-page-heading">
            <div>
                <p class="admin-eyebrow">{{ __('admin.account_security') }}</p>
                <h1>{{ __('admin.change_password') }}</h1>
                <p class="admin-intro">{{ __('admin.change_password_intro') }}</p>
            </div>
        </section>

        @if (session('status'))
            <p class="admin-notice" role="status">{{ session('status') }}</p>
        @endif
        @if (auth()->user()->must_change_password)
            <p class="admin-notice" role="alert">{{ __('admin.password_change_required') }}</p>
        @endif

        <form class="admin-project-form" method="POST" action="{{ route('admin.password.update') }}">
            @csrf
            @method('PUT')
            <div class="admin-form-grid">
                <div class="admin-field admin-field--wide">
                    <label for="current_password">{{ __('admin.current_password') }}</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                    @error('current_password')<p class="admin-error">{{ $message }}</p>@enderror
                </div>
                <div class="admin-field">
                    <label for="password">{{ __('admin.new_password') }}</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required>
                    <p class="admin-field-hint">{{ __('admin.password_policy') }}</p>
                    @error('password')<p class="admin-error">{{ $message }}</p>@enderror
                </div>
                <div class="admin-field">
                    <label for="password_confirmation">{{ __('admin.confirm_new_password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>
            </div>
            <div class="admin-form-actions">
                <button class="admin-submit" type="submit">{{ __('admin.save_changes') }}</button>
                @unless (auth()->user()->must_change_password)
                    <a class="admin-back-link" href="{{ route('admin.dashboard') }}">{{ __('admin.cancel') }}</a>
                @endunless
            </div>
        </form>
    </main>
@endsection
