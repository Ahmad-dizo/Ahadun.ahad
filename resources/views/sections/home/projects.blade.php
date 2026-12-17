{{-- Sehemu hii huorodhesha miradi ya studio kwa mistari. --}}
<section class="sec" id="miradi">
    <div class="wrap">
        <h2 class="sec-title">{{ __('home.proj_title') }}</h2>
        <p class="sec-text">{{ __('home.proj_text') }}</p>

        @forelse ($projects as $project)
            <a class="proj" href="{{ $project['href'] }}">
                @if ($project['image'])
                    <img class="proj-image" src="{{ $project['image'] }}" alt="" loading="lazy">
                @endif
                <div>
                    <h3 class="proj-name">{{ $project['title'] }}</h3>
                    <p class="proj-desc">{{ $project['description'] }}</p>
                </div>
                <span class="proj-tag">{{ $project['tag'] }}</span>
            </a>
        @empty
            <div class="home-empty"><p>{{ __('home.projects_empty') }}</p></div>
        @endforelse
    </div>
</section>
