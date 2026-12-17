@extends('layouts.site')

@section('title', __('projects.title').' | '.__('common.brand'))
@section('meta_description', __('projects.description'))

@section('content')
    <section class="page-hero">
        <div class="wrap page-hero-grid">
            <p class="eyebrow">{{ __('projects.kicker') }}</p>
            <h1 class="page-title">{{ __('projects.headline') }}</h1>
            <p class="page-lead">{{ __('projects.description') }}</p>
        </div>
    </section>
    <section class="page-section">
        <div class="wrap">
            <div class="page-section-heading"><h2 class="sec-title">{{ __('projects.list_title') }}</h2><p class="sec-text">{{ __('projects.list_intro') }}</p></div>
            <div class="project-list">
                @forelse ($projects as $project)
                    <article class="project-card">
                        @if ($project['image'])
                            <img class="project-card-image" src="{{ $project['image'] }}" alt="" loading="lazy">
                        @endif
                        <span class="project-card-tag">{{ $project['tag'] }}</span>
                        <h3>{{ $project['title'] }}</h3>
                        <p>{{ $project['description'] }}</p>
                        <a class="project-card-link" href="{{ $project['href'] }}">{{ __('projects.view') }} <span aria-hidden="true">&#8599;</span></a>
                    </article>
                @empty
                    <div class="empty-state"><p>{{ __('projects.empty') }}</p></div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
