{{-- Sehemu hii huorodhesha miradi ya studio kwa mistari. --}}
<section class="sec" id="miradi">
    <div class="wrap">
        <h2 class="sec-title">{{ __('home.proj_title') }}</h2>
        <p class="sec-text">{{ __('home.proj_text') }}</p>

        @foreach ($projects as $project)
            <a class="proj" href="{{ $project['href'] === '#' ? route('projects') : $project['href'] }}">
                <div>
                    <h3 class="proj-name">{{ __('home.'.$project['nameKey']) }}</h3>
                    <p class="proj-desc">{{ __('home.'.$project['descriptionKey']) }}</p>
                </div>
                <span class="proj-tag">{{ __('home.'.$project['tagKey']) }}</span>
            </a>
        @endforeach
    </div>
</section>
