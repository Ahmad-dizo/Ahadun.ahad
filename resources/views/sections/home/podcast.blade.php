{{-- Sehemu hii huonyesha maelezo na orodha ya vipindi vya podcast. --}}
<section class="sec pod" id="podcast">
    <div class="wrap pod-grid">
        <div>
            <h2 class="sec-title">{{ __('home.pod_title') }}</h2>
            <p class="sec-text">{{ __('home.pod_text') }}</p>
            @if (count($episodes) > 0)
                <a class="btn-main" href="{{ route('home') }}#podcast">{{ __('home.pod_btn') }}</a>
            @endif
        </div>
        <div>
            @forelse ($episodes as $episode)
                <a class="ep" href="#" aria-label="{{ __('home.'.$episode['nameKey']) }}">
                    <span class="ep-play" aria-hidden="true">▶</span>
                    <div>
                        <p class="ep-name">{{ __('home.'.$episode['nameKey']) }}</p>
                        <p class="ep-meta">{{ __('home.'.$episode['metaKey']) }}</p>
                    </div>
                </a>
            @empty
                <div class="home-empty"><p>{{ __('home.episodes_empty') }}</p></div>
            @endforelse
        </div>
    </div>
</section>
