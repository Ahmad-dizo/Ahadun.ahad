@extends('admin.layout')

@section('title', __('admin.login_title'))

@section('content')
    <main class="admin-card" aria-labelledby="admin-login-title">
        <div class="admin-card-topline">
            <a class="admin-brand" href="{{ route('home') }}">
                <img class="admin-brand-logo" src="{{ asset('images/logo.png') }}" alt="">
                <span class="admin-brand-wordmark"><strong>Ahadun Ahad</strong><small>Design &amp; Engineering Studio</small></span>
            </a>
            @include('admin.partials.language-switch')
        </div>
        <p class="admin-eyebrow">{{ __('common.brand') }}</p>
        <h1 id="admin-login-title">{{ __('admin.login_title') }}</h1>
        <p class="admin-intro">{{ __('admin.login_intro') }}</p>

        <form class="admin-form" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label for="email">{{ __('admin.email') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')
                <p class="admin-error">{{ $message }}</p>
            @enderror

            <label for="password">{{ __('admin.password') }}</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')
                <p class="admin-error">{{ $message }}</p>
            @enderror

            <button class="admin-submit" type="submit">{{ __('admin.sign_in') }}</button>
        </form>
        <p class="admin-back-link"><a href="{{ route('home') }}">{{ __('admin.back_to_site') }}</a></p>
    </main>
@endsection
