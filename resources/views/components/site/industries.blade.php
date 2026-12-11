@props(['title', 'highlight', 'note', 'link', 'rows'])

<section class="industries" id="industries">
    <div class="content-wrapper industries__inner">
        <h2 class="industries__title fit-to-width" data-fit-max="92">
            {{ $title }} <span>{{ $highlight }}</span>
        </h2>

        <div class="industries__scroller">
            @foreach ($rows as $row)
                <div class="industries__row industries__row--{{ count($row) }}">
                @foreach ($row as $industry)
                    @if (! empty($industry['testimonial']))
                        <a class="industry-card" href="#testimonials" data-industry-story="{{ $industry['testimonial'] }}">
                    @else
                        <article class="industry-card">
                    @endif
                        <h3>{{ $industry['name'] }}</h3>
                        <img class="industry-card__icon" src="{{ $industry['icon'] }}" alt="">
                        @if (! empty($industry['stat']))
                            <p class="industry-card__story">
                                <strong>{{ $industry['stat'] }}</strong>
                                <span>Story: {{ $industry['story'] }}</span>
                            </p>
                        @endif
                    @if (! empty($industry['testimonial']))
                        </a>
                    @else
                        </article>
                    @endif
                @endforeach
                </div>
            @endforeach
        </div>

        <p class="industries__note">
            {{ $note }}
            <a href="{{ $link['url'] }}">{{ $link['title'] }}</a>
        </p>
    </div>
</section>
