@extends('admin.layout')

@section('title', __('admin.dashboard_title'))

@section('content')
    <main class="admin-dashboard">
        <header class="admin-topbar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img class="admin-brand-logo" src="{{ asset('images/logo.png') }}" alt="">
                <span class="admin-brand-wordmark"><strong>Ahadun Ahad</strong><small>Design &amp; Engineering Studio</small></span>
            </a>
            <div class="admin-topbar-actions">
                @include('admin.partials.language-switch')
                <a class="admin-action admin-action--quiet admin-settings-button" href="{{ route('admin.settings.index') }}">
                    <svg class="admin-settings-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.7 3.2h4.6l.6 2.1a7.4 7.4 0 0 1 1.7 1l2-.7 2.3 4-1.5 1.6a7.2 7.2 0 0 1 0 2l1.5 1.6-2.3 4-2-.7a7.4 7.4 0 0 1-1.7 1l-.6 2.1H9.7l-.6-2.1a7.4 7.4 0 0 1-1.7-1l-2 .7-2.3-4 1.5-1.6a7.2 7.2 0 0 1 0-2l-1.5-1.6 2.3-4 2 .7a7.4 7.4 0 0 1 1.7-1l.6-2.1Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                    <span>{{ __('admin.settings') }}</span>
                </a>
            </div>
        </header>

        <section class="admin-welcome" aria-labelledby="admin-dashboard-title">
            <p class="admin-eyebrow admin-eyebrow--welcome">{{ __('common.brand') }}</p>
            <h1 id="admin-dashboard-title">{{ __('admin.dashboard_title') }}</h1>
            <p class="admin-intro">{{ __('admin.dashboard_intro') }}</p>
        </section>

        <section class="admin-stats" aria-label="{{ __('admin.projects_title') }}">
            <article class="admin-stat-card">
                <span>{{ __('admin.total_projects') }}</span>
                <strong>{{ $projectCount }}</strong>
            </article>
            <article class="admin-stat-card">
                <span>{{ __('admin.published_projects') }}</span>
                <strong>{{ $publishedProjectCount }}</strong>
            </article>
        </section>

        <section class="admin-panel admin-visitor-panel" aria-labelledby="admin-visitors-title">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-visitors-title">{{ __('admin.visitor_stats') }}</h2>
                    <p>{{ __('admin.visitor_stats_intro') }}</p>
                </div>
            </div>
            <div class="admin-stats admin-stats--visitors">
                <article class="admin-stat-card">
                    <span>{{ __('admin.visitors_today') }}</span>
                    <strong>{{ number_format($visitorsToday) }}</strong>
                </article>
                <article class="admin-stat-card">
                    <span>{{ __('admin.visitors_last_seven_days') }}</span>
                    <strong>{{ number_format($visitorsLastSevenDays) }}</strong>
                </article>
                <article class="admin-stat-card">
                    <span>{{ __('admin.total_unique_visitors') }}</span>
                    <strong>{{ number_format($totalUniqueVisitors) }}</strong>
                </article>
                <article class="admin-stat-card">
                    <span>{{ __('admin.page_views_today') }}</span>
                    <strong>{{ number_format($pageViewsToday) }}</strong>
                </article>
            </div>
            <p class="admin-visitor-note">{{ __('admin.visitor_stats_privacy') }}</p>
        </section>

        <section class="admin-panel" aria-labelledby="admin-security-title">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-security-title">{{ __('admin.account_security') }}</h2>
                    <p>{{ __('admin.account_security_intro') }}</p>
                </div>
                <div class="admin-panel-actions">
                    @can('access-super-admin')
                        <a class="admin-action" href="{{ route('admin.administrators.index') }}">{{ __('admin.manage_administrators') }}</a>
                    @endcan
                </div>
            </div>
        </section>

        <section class="admin-panel" aria-labelledby="admin-projects-title">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-projects-title">{{ __('admin.projects_title') }}</h2>
                    <p>{{ __('admin.dashboard_projects_intro') }}</p>
                </div>
                <div class="admin-panel-actions">
                    <a class="admin-action admin-action--quiet" href="{{ route('admin.projects.index') }}">{{ __('admin.manage_projects') }}</a>
                    <a class="admin-action" href="{{ route('admin.projects.create') }}">{{ __('admin.add_project') }}</a>
                </div>
            </div>
            @if ($recentProjects->isEmpty())
                <div class="admin-empty-dashboard">
                    <p>{{ __('admin.empty_projects') }}</p>
                    <a class="admin-action" href="{{ route('admin.projects.create') }}">{{ __('admin.add_project') }}</a>
                </div>
            @else
                <div class="admin-project-list admin-project-list--dashboard">
                    @foreach ($recentProjects as $project)
                        <article class="admin-project-card">
                            <div class="admin-project-copy">
                                <div class="admin-project-title-row">
                                    <h3>{{ app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en }}</h3>
                                    <span @class(['admin-status', 'admin-status--published' => $project->is_published])>
                                        {{ $project->is_published ? __('admin.published') : __('admin.draft') }}
                                    </span>
                                </div>
                                <p>{{ $project->slug }}</p>
                            </div>
                            <a class="admin-action admin-action--quiet" href="{{ route('admin.projects.edit', $project) }}">{{ __('admin.edit_project') }}</a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
