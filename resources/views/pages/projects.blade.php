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
                @foreach ($projects as $project)
                    <a class="project-card" href="{{ $project['href'] === 'https://ahadunahadstudio.substack.com' ? $project['href'] : route('home').($project['href'] === '#podcast' ? '#podcast' : '#miradi') }}">
                        <span class="project-card-tag">{{ __('home.'.$project['tagKey']) }}</span>
                        <h3>{{ __('home.'.$project['nameKey']) }}</h3>
                        <p>{{ __('home.'.$project['descriptionKey']) }}</p>
                        <span class="project-card-link">{{ __('projects.view') }} <span aria-hidden="true">↗</span></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
