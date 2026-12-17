@extends('layouts.site')

@section('title', (app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en).' | '.__('common.brand'))
@section('meta_description', app()->getLocale() === 'sw' ? $project->description_sw : $project->description_en)

@section('content')
    <section class="page-hero">
        <div class="wrap page-hero-grid">
            <p class="eyebrow">{{ __('projects.project_tag') }}</p>
            <h1 class="page-title">{{ app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en }}</h1>
            <p class="page-lead">{{ app()->getLocale() === 'sw' ? $project->description_sw : $project->description_en }}</p>
            <a class="btn-line" href="{{ route('projects') }}">{{ __('projects.back_to_projects') }}</a>
            @if ($project->cover_image)
                <img class="project-detail-cover" src="{{ asset('storage/'.$project->cover_image) }}" alt="{{ app()->getLocale() === 'sw' ? $project->title_sw : $project->title_en }}">
            @endif
        </div>
    </section>
    @if ($project->attachments)
        <section class="page-section project-media-section">
            <div class="wrap">
                <h2 class="sec-title">{{ __('projects.media_title') }}</h2>
                <div class="project-media-grid">
                    @foreach ($project->attachments as $attachment)
                        <article class="project-media-card">
                            @if (str_starts_with($attachment['mime'], 'image/'))
                                <img src="{{ asset('storage/'.$attachment['path']) }}" alt="{{ $attachment['name'] }}" loading="lazy">
                            @elseif (str_starts_with($attachment['mime'], 'audio/'))
                                <p>{{ $attachment['name'] }}</p>
                                <audio controls preload="none" src="{{ asset('storage/'.$attachment['path']) }}">{{ __('projects.audio_unsupported') }}</audio>
                            @elseif (str_starts_with($attachment['mime'], 'video/'))
                                <video controls preload="metadata" src="{{ asset('storage/'.$attachment['path']) }}">{{ __('projects.video_unsupported') }}</video>
                            @else
                                <span class="project-media-file-icon" aria-hidden="true">PDF</span>
                                <a href="{{ asset('storage/'.$attachment['path']) }}" target="_blank" rel="noopener">{{ $attachment['name'] }}</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    @if ($project->items->isNotEmpty())
        <section class="page-section project-items-section">
            <div class="wrap">
                <h2 class="sec-title">{{ __('projects.items_title') }}</h2>
                <div class="project-items-grid">
                    @foreach ($project->items as $item)
                        <article class="project-item-card" id="project-item-{{ $item->id }}">
                            <p class="project-item-type">{{ __('admin.item_type_'.$item->type) }}</p>
                            <h3>{{ app()->getLocale() === 'sw' ? $item->title_sw : $item->title_en }}</h3>
                            @if (app()->getLocale() === 'sw' ? $item->description_sw : $item->description_en)
                                <p class="project-item-description">{{ app()->getLocale() === 'sw' ? $item->description_sw : $item->description_en }}</p>
                            @endif
                            @if ($item->type === 'audio' && $item->media_path)
                                <audio class="project-item-audio" controls preload="none" src="{{ asset('storage/'.$item->media_path) }}">{{ __('projects.audio_unsupported') }}</audio>
                            @elseif ($item->type === 'image' && $item->media_path)
                                <img class="project-item-image" src="{{ asset('storage/'.$item->media_path) }}" alt="{{ app()->getLocale() === 'sw' ? $item->title_sw : $item->title_en }}" loading="lazy">
                            @elseif ($item->type === 'article')
                                <div class="project-item-body">{!! nl2br(e(app()->getLocale() === 'sw' ? $item->body_sw : $item->body_en)) !!}</div>
                                @if ($item->media_path)
                                    <a class="project-item-link" href="{{ asset('storage/'.$item->media_path) }}" target="_blank" rel="noopener">{{ __('projects.download_pdf') }}</a>
                                @endif
                            @elseif ($item->type === 'document' && $item->media_path)
                                <a class="project-item-link" href="{{ asset('storage/'.$item->media_path) }}" target="_blank" rel="noopener">{{ __('projects.download_pdf') }}</a>
                            @elseif ($item->type === 'link' && $item->external_url)
                                <a class="project-item-link" href="{{ $item->external_url }}" target="_blank" rel="noopener noreferrer">{{ __('projects.open_link') }} <span aria-hidden="true">↗</span></a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
