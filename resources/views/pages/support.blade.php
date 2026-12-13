@extends('layouts.site')
@section('title', __('support.title').' | '.__('common.brand'))
@section('meta_description', __('support.description'))
@section('content')
    <section class="page-hero">
        <div class="wrap page-hero-grid">
            <p class="eyebrow">{{ __('support.kicker') }}</p>
            <h1 class="page-title">{{ __('support.headline') }}</h1>
            <p class="page-lead">{{ __('support.description') }}</p>
        </div>
    </section>
    <section class="page-section">
        <div class="wrap support-panel">
            <span class="support-mark" aria-hidden="true">✳</span>
            <h2 class="sec-title">{{ __('support.panel_title') }}</h2>
            <p class="sec-text">{{ __('support.panel_text') }}</p>
            <a class="btn-main" href="{{ route('contact') }}">{{ __('support.cta') }}</a>
        </div>
    </section>
@endsection
