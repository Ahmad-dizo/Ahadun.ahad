{{-- Sehemu hii huonyesha maelezo na orodha ya vipindi vya podcast. --}}
<section class="sec pod" id="podcast">
    <div class="wrap pod-grid">
        <div>
            <h2 class="sec-title">{{ __('home.pod_title') }}</h2>
            <p class="sec-text">{{ __('home.pod_text') }}</p>
            @if ($episodes->isNotEmpty())
                <a class="btn-main" href="{{ route('projects.show', 'ladha-ya-imaan') }}">{{ __('home.pod_btn') }}</a>
            @endif
        </div>
        <div>
            @forelse ($episodes as $episode)
                <article class="ep">
                    <span class="ep-play" aria-hidden="true">▶</span>
                    <div>
                        <p class="ep-name">{{ $episode['title'] }}</p>
                        @if ($episode['description'])
                            <p class="ep-meta">{{ $episode['description'] }}</p>
                        @endif
                        <audio class="home-episode-audio" controls preload="none" src="{{ $episode['audio_url'] }}">{{ __('projects.audio_unsupported') }}</audio>
                    </div>
                </article>
            @empty
                <div class="home-empty"><p>{{ __('home.episodes_empty') }}</p></div>
            @endforelse
        </div>
    </div>
</section>
