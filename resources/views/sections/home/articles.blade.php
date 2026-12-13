{{-- Sehemu hii huorodhesha mifano ya makala za Kiswahili. --}}
<section class="sec" id="makala">
    <div class="wrap">
        <h2 class="sec-title">{{ __('home.art_title') }}</h2>
        <p class="sec-text">{{ __('home.art_text') }}</p>

        @forelse ($articles as $article)
            <a class="art" href="#">
                <span class="art-date">{{ __('home.'.$article['dateKey']) }}</span>
                <h3 class="art-name">{{ __('home.'.$article['titleKey']) }}</h3>
            </a>
        @empty
            <div class="home-empty"><p>{{ __('articles.empty') }}</p><a class="btn-line" href="https://ahadunahadstudio.substack.com" target="_blank" rel="noopener noreferrer">{{ __('articles.substack') }} <span aria-hidden="true">↗</span></a></div>
        @endforelse
    </div>
</section>
