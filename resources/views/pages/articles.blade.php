@extends('layouts.site')
@section('title', __('articles.title').' | '.__('common.brand'))
@section('meta_description', __('articles.description'))
@section('content')
    <section class="page-hero">
        <div class="wrap page-hero-grid">
            <p class="eyebrow">{{ __('articles.kicker') }}</p>
            <h1 class="page-title">{{ __('articles.headline') }}</h1>
            <p class="page-lead">{{ __('articles.description') }}</p>
            <a class="btn-line" href="https://ahadunahadstudio.substack.com" target="_blank" rel="noopener noreferrer">{{ __('articles.substack') }} <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    <section class="page-section">
        <div class="wrap">
            <div class="page-section-heading"><h2 class="sec-title">{{ __('articles.list_title') }}</h2><p class="sec-text">{{ __('articles.list_intro') }}</p></div>
            @forelse ($articles as $article)
                <a class="article-card" href="https://ahadunahadstudio.substack.com" target="_blank" rel="noopener noreferrer">
                    <span>{{ __('home.'.$article['dateKey']) }}</span><h3>{{ __('home.'.$article['titleKey']) }}</h3><span aria-hidden="true">↗</span>
                </a>
            @empty
                <div class="empty-state"><span aria-hidden="true">✳</span><p>{{ __('articles.empty') }}</p></div>
            @endforelse
        </div>
    </section>
@endsection
