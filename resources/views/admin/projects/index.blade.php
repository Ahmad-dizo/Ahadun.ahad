@extends('admin.layout')

@section('title', __('admin.all_projects'))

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
                <h1>{{ __('admin.all_projects') }}</h1>
            </div>
            <a class="admin-action" href="{{ route('admin.projects.create') }}">{{ __('admin.add_project') }}</a>
        </div>

        @if (session('status'))
            <p class="admin-notice" role="status">{{ session('status') }}</p>
        @endif

        @if ($projects->isEmpty())
            <section class="admin-panel admin-empty-state">
                <h2>{{ __('admin.empty_projects') }}</h2>
                <a class="admin-action" href="{{ route('admin.projects.create') }}">{{ __('admin.add_project') }}</a>
            </section>
        @else
            <div class="admin-project-list">
                @foreach ($projects as $project)
                    <article class="admin-project-card">
                        @if ($project->cover_image)
                            <img class="admin-project-thumbnail" src="{{ asset('storage/'.$project->cover_image) }}" alt="{{ app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en }}">
                        @endif
                        <div class="admin-project-copy">
                            <div class="admin-project-title-row">
                                <h2>{{ app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en }}</h2>
                                <span @class(['admin-status', 'admin-status--published' => $project->is_published])>
                                    {{ $project->is_published ? __('admin.published') : __('admin.draft') }}
                                </span>
                            </div>
                            <p>{{ $project->slug }}</p>
                            <p>{{ app()->getLocale() === 'sw' ? $project->description_sw : $project->description_en }}</p>
                            @if ($project->attachments)
                                <p>{{ count($project->attachments) }} {{ __('admin.project_attachments_count') }}</p>
                            @endif
                        </div>
                        <div class="admin-project-actions">
                            <a class="admin-action" href="{{ route('admin.projects.items.index', $project) }}">{{ __('admin.manage_project_items') }}</a>
                            <a class="admin-action admin-action--quiet" href="{{ route('admin.projects.edit', $project) }}">{{ __('admin.edit_project') }}</a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" data-confirm-message="{{ __('admin.project_delete_confirm') }}" data-confirm-accept="{{ __('admin.delete_project') }}">
                                @csrf
                                @method('DELETE')
                                <button class="admin-delete" type="submit">{{ __('admin.delete_project') }}</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <a class="admin-back-link" href="{{ route('admin.dashboard') }}">{{ __('admin.back_to_dashboard') }}</a>
    </main>
@endsection
