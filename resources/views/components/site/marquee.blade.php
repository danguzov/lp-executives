@props([
    'logos' => [],
    'seconds' => 114,
    'itemClass' => '',
])

<div {{ $attributes->merge(['class' => 'logos__marquee']) }} style="--marquee-timer: {{ $seconds }}s;">
    @for ($copy = 0; $copy < 3; $copy++)
        <div class="marquee__content">
            @foreach ([1, 2] as $pass)
                @foreach ($logos as $logo)
                    <img
                        src="{{ is_array($logo) ? $logo['src'] : $logo }}"
                        alt="{{ is_array($logo) ? ($logo['alt'] ?? '') : '' }}"
                        class="{{ $itemClass }}"
                    >
                @endforeach
            @endforeach
        </div>
    @endfor
</div>
