@extends('layouts.site')

@section('content')
    @include('sections.home.hero')
    @include('sections.home.ribbon')
    @include('sections.home.projects')
    @include('sections.home.podcast')
    @include('sections.home.quote')
    @include('sections.home.articles')
    @include('sections.home.newsletter')
@endsection
