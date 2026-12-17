{{-- Sehemu hii huorodhesha makala zilizochapishwa ndani ya mradi wa makala. --}}
<section class="sec" id="makala">
    <div class="wrap">
        <h2 class="sec-title">{{ __('home.art_title') }}</h2>
        <p class="sec-text">{{ __('home.art_text') }}</p>

        @forelse ($articles as $article)
            <a class="art" href="{{ $article['href'] }}" @if ($article['external']) target="_blank" rel="noopener noreferrer" @endif>
                <span class="art-date">{{ $article['date'] }}</span>
                <div>
                    <h3 class="art-name">{{ $article['title'] }}</h3>
                    @if ($article['description'])
                        <p class="art-description">{{ $article['description'] }}</p>
                    @endif
                </div>
            </a>
        @empty
            <div class="home-empty"><p>{{ __('articles.empty') }}</p><a class="btn-line" href="https://ahadunahadstudio.substack.com" target="_blank" rel="noopener noreferrer">{{ __('articles.substack') }} <span aria-hidden="true">↗</span></a></div>
        @endforelse
    </div>
</section>
