{{-- Sehemu hii huonyesha mada za studio kwenye mstari unaotembea. --}}
<div class="ribbon" aria-hidden="true">
    <div class="ribbon-track">
        @foreach ([$ribbonItems, $ribbonItems] as $items)
            @foreach ($items as $item)
                <span>{{ __('home.'.$item) }}</span>
            @endforeach
        @endforeach
    </div>
</div>
