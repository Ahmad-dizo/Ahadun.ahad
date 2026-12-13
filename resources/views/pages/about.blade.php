@extends('layouts.site')
@section('title', __('about.title').' | '.__('common.brand'))
@section('meta_description', __('about.description'))
@section('content')
    <section class="page-hero">
        <div class="wrap page-hero-grid">
            <p class="eyebrow">{{ __('about.kicker') }}</p>
            <h1 class="page-title">{{ __('about.headline') }}</h1>
            <p class="page-lead">{{ __('about.intro') }}</p>
            <a class="btn-main" href="{{ route('projects') }}">{{ __('about.cta') }}</a>
        </div>
    </section>
    <section class="page-section">
        <div class="wrap focus-grid">
            <div><p class="eyebrow">{{ __('about.focus_kicker') }}</p><h2 class="sec-title">{{ __('about.focus_title') }}</h2></div>
            <div class="focus-list">
                <article class="focus-item"><span>01</span><h3>{{ __('about.focus_one_title') }}</h3><p>{{ __('about.focus_one_text') }}</p></article>
                <article class="focus-item"><span>02</span><h3>{{ __('about.focus_two_title') }}</h3><p>{{ __('about.focus_two_text') }}</p></article>
                <article class="focus-item"><span>03</span><h3>{{ __('about.focus_three_title') }}</h3><p>{{ __('about.focus_three_text') }}</p></article>
            </div>
        </div>
    </section>
@endsection
