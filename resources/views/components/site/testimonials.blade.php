@props(['title', 'stories'])

<section id="testimonials" class="stories" data-testimonials>
    <div class="content-wrapper stories__panel">
        <h2 class="stories__title">{{ $title }}</h2>

        <div class="stories__logos" data-logo-scroller>
            <div class="stories__logos-track" data-logo-track>
                @foreach ($stories as $story)
                    <a
                        class="stories__logo @if ($loop->first) is-active @endif"
                        href="{{ $story['url'] ?: '#' }}"
                        data-logo
                        @if ($story['url']) target="_blank" rel="noopener noreferrer" @endif
                    >
                        @if (! empty($story['logo']))
                            <img src="{{ $story['logo'] }}" alt="{{ $story['name'] }}">
                        @else
                            <span>{{ $story['name'] }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        <div class="stories__viewport" data-card-scroller>
            <div class="stories__track" data-card-track>
                @foreach ($stories as $story)
                    <article class="stories__card @if ($loop->first) is-active @endif" data-card aria-label="{{ $story['name'] }}">
                        <div class="stories__card-brand">
                            <div class="stories__card-mark">
                                <div class="stories__card-logo">
                                    @if (! empty($story['logo']))
                                        <img src="{{ $story['logo'] }}" alt="{{ $story['name'] }}">
                                    @else
                                        <span>{{ $story['name'] }}</span>
                                    @endif
                                </div>
                                @if (! empty($story['category']))
                                    <p class="stories__category">{{ $story['category'] }}</p>
                                @endif
                            </div>
                            <div class="stories__blob" aria-hidden="true"></div>
                        </div>

                        <div class="stories__card-body">
                            @if (! empty($story['headline']))
                                <h3>{{ $story['headline'] }}</h3>
                            @endif

                            @if (! empty($story['stats']))
                                <ul class="stories__stats @if (count($story['stats']) === 2) stories__stats--two @elseif (count($story['stats']) === 3) stories__stats--three @endif">
                                    @foreach ($story['stats'] as $stat)
                                        <li>
                                            <strong>{{ $stat['value'] }}</strong>
                                            <span>{{ $stat['label'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if (! empty($story['body']))
                                <p>{{ $story['body'] }}</p>
                            @endif

                            @if (! empty($story['quote']))
                                <blockquote class="stories__quote">
                                    @foreach (\Illuminate\Support\Arr::wrap($story['quote']) as $paragraph)
                                        <p>@if ($loop->first)“@endif{!! str_replace('L&amp;P Executives', '<span class="stories__mark">L&amp;P Executives</span>', e($paragraph)) !!}@if ($loop->last)”@endif</p>
                                    @endforeach
                                    @if (! empty($story['author']))
                                        <footer>
                                            <p class="stories__author">— {{ $story['author'] }}</p>
                                            @if (! empty($story['role']))
                                                <p class="stories__role">{{ $story['role'] }}</p>
                                            @endif
                                        </footer>
                                    @endif
                                </blockquote>
                            @endif

                            @if (filled($story['approach'] ?? null) || filled($story['impact'] ?? null))
                                <div class="stories__story" data-story>
                                    <button type="button" class="stories__story-link" data-story-toggle aria-expanded="false">
                                        <span>Full story</span>
                                        <span class="stories__plus" data-story-icon aria-hidden="true">+</span>
                                    </button>
                                    <div class="stories__story-panel" aria-hidden="true">
                                        <div class="stories__story-panel-clip">
                                            <div class="stories__story-panel-inner">
                                                @if (filled($story['approach'] ?? null))
                                                    <div>
                                                        <p class="stories__story-label">Our approach</p>
                                                        <p>{{ $story['approach'] }}</p>
                                                    </div>
                                                @endif
                                                @if (filled($story['impact'] ?? null))
                                                    <div>
                                                        <p class="stories__story-label">The impact</p>
                                                        <p>{{ $story['impact'] }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="stories__controls">
            <p class="stories__counter" data-counter>01 / {{ str_pad((string) count($stories), 2, '0', STR_PAD_LEFT) }}</p>

            <div class="stories__dots" data-dots>
                @foreach ($stories as $index => $story)
                    <button type="button" data-dot="{{ $index }}" aria-label="{{ $story['name'] }}" @if ($index === 0) class="is-active" @endif></button>
                @endforeach
            </div>

            <div class="stories__arrows">
                <button type="button" data-prev aria-label="Previous story">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M12.5 4.5 7 10l5.5 5.5" /></svg>
                </button>
                <button type="button" data-next aria-label="Next story">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M7.5 4.5 13 10l-5.5 5.5" /></svg>
                </button>
            </div>
        </div>
    </div>
</section>
