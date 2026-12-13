{{-- Sehemu hii inaonyesha utangulizi wa studio, vitufe na kuba linalochorwa. --}}
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <h1 class="hero-title">{{ __('home.hero_title') }}</h1>
            <p class="hero-text">{{ __('home.hero_text') }}</p>
            <div class="hero-actions">
                <a class="btn-main" href="#podcast">{{ __('home.hero_btn1') }}</a>
                <a class="btn-line" href="#miradi">{{ __('home.hero_btn2') }}</a>
            </div>
        </div>

        <div class="dome" aria-label="{{ __('home.now_label') }}">
            <svg class="dome-svg" viewBox="0 0 300 380" aria-hidden="true" focusable="false">
                <path class="dome-path" d="M30 370 V200 C30 168 56 158 56 136 C56 124 72 122 84 112 C114 92 138 62 150 14 C162 62 186 92 216 112 C228 122 244 124 244 136 C244 158 270 168 270 200 V370" />
            </svg>
            <div class="dome-card">
                <p class="dome-card-label">{{ __('home.now_label') }}</p>
                <p class="dome-card-title">Ladha ya Imaan</p>
                <div class="dome-bar"></div>
            </div>
        </div>
    </div>
</section>
