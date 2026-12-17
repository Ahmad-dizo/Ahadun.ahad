@extends('admin.layout')

@section('title', __('admin.project_items').' | '.(app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en))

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
                <p class="admin-eyebrow admin-eyebrow--welcome">{{ __('admin.projects_title') }}</p>
                <h1>{{ app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en }}</h1>
                <p class="admin-intro">{{ __('admin.project_items_intro') }}</p>
            </div>
            <a class="admin-action" href="{{ route('admin.projects.items.create', $project) }}">{{ __('admin.add_project_item') }}</a>
        </div>

        @if (session('status'))
            <p class="admin-notice" role="status">{{ session('status') }}</p>
        @endif

        @if ($items->isEmpty())
            <section class="admin-panel admin-empty-state">
                <h2>{{ __('admin.empty_project_items') }}</h2>
                <a class="admin-action" href="{{ route('admin.projects.items.create', $project) }}">{{ __('admin.add_project_item') }}</a>
            </section>
        @else
            <div class="admin-item-list">
                @foreach ($items as $item)
                    <article class="admin-item-card">
                        @if ($item->type === 'image' && $item->media_path)
                            <img class="admin-item-thumbnail" src="{{ asset('storage/'.$item->media_path) }}" alt="">
                        @else
                            <span class="admin-item-type-mark">{{ __('admin.item_type_'.$item->type) }}</span>
                        @endif
                        <div class="admin-item-copy">
                            <div class="admin-project-title-row">
                                <h2>{{ app()->getLocale() === 'sw' ? $item->title_sw : $item->title_en }}</h2>
                                <span @class(['admin-status', 'admin-status--published' => $item->is_published])>
                                    {{ $item->is_published ? __('admin.published') : __('admin.draft') }}
                                </span>
                            </div>
                            <p>{{ __('admin.item_type_'.$item->type) }} · {{ __('admin.item_order') }}: {{ $item->sort_order }}</p>
                            @if (app()->getLocale() === 'sw' ? $item->description_sw : $item->description_en)
                                <p>{{ app()->getLocale() === 'sw' ? $item->description_sw : $item->description_en }}</p>
                            @endif
                        </div>
                        <div class="admin-project-actions">
                            <a class="admin-action admin-action--quiet" href="{{ route('admin.projects.items.edit', [$project, $item]) }}">{{ __('admin.edit_project_item') }}</a>
                            <form method="POST" action="{{ route('admin.projects.items.destroy', [$project, $item]) }}" data-confirm-message="{{ __('admin.item_delete_confirm') }}" data-confirm-accept="{{ __('admin.delete_project') }}">
                                @csrf
                                @method('DELETE')
                                <button class="admin-delete" type="submit">{{ __('admin.delete_project') }}</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <a class="admin-back-link" href="{{ route('admin.projects.index') }}">{{ __('admin.all_projects') }}</a>
    </main>
@endsection
