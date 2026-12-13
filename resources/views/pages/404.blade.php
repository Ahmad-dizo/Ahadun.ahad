@extends('layouts.site')
@section('title', '404 | '.__('common.brand'))
@section('meta_description', __('common.brand'))
@section('content')
    {{-- Kurasa hii inaonyesha ujumbe wa 404 kwa wageni. --}}
    <section class="page-placeholder">
        <h1 class="page-placeholder-title">404</h1>
        <p class="page-placeholder-text">{{ app()->getLocale() === 'sw' ? 'Ukurasa haupatikani.' : 'Page not found.' }}</p>
    </section>
@endsection
