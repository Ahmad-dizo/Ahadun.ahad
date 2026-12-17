@extends('admin.layout')

@section('title', __('admin.edit_project_item'))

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
                    <button class="admin-logout" type="submit">{{ __('admin.sign_out') }}</button>
                </form>
            </div>
        </header>
        <div class="admin-page-heading">
            <div>
                <p class="admin-eyebrow admin-eyebrow--welcome">{{ app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en }}</p>
                <h1>{{ __('admin.edit_project_item') }}</h1>
            </div>
        </div>
        @include('admin.items.form', ['formAction' => route('admin.projects.items.update', [$project, $item]), 'formMethod' => 'PUT'])
    </main>
@endsection
