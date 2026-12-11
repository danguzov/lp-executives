@props([
    'post',
    'variant' => 'card',
    'filterable' => false,
])

@if ($variant === 'feature')
    <a class="blog-feature" href="{{ url('/'.$post['slug']) }}">
        <img src="{{ $post['image'] }}" alt="" class="blog-feature__image">
        <div class="blog-feature__panel">
            <div class="blog-feature__scrim"></div>
            <div class="blog-feature__heading">
                <p class="blog-feature__title">{{ $post['title'] }}</p>
                <svg class="blog-arrow" width="21" height="20" viewBox="0 0 21 20" fill="none" aria-hidden="true">
                    <path d="M4.66663 10.0001H16.3333M16.3333 10.0001L10.5 4.16675M16.3333 10.0001L10.5 15.8334" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="blog-feature__meta">
                <div class="blog-feature__byline">
                    <p class="blog-feature__label">Written by</p>
                    <div class="blog-author">
                        <img src="/media/2024/11/vladPavic.jpg" alt="" class="blog-author__photo">
                        <p class="blog-author__name">Vladimir Pavic</p>
                    </div>
                </div>
                <div class="blog-feature__byline">
                    <p class="blog-feature__label">Published on</p>
                    <p class="blog-feature__date">{{ $post['date'] }}</p>
                </div>
            </div>
        </div>
    </a>
@else
    <a
        class="blog-card"
        href="{{ url('/'.$post['slug']) }}"
        @if ($filterable)
            data-blog-card
            data-title="{{ $post['title'] }}"
            data-category="contech"
        @endif
    >
        <img src="/images/card-bg.svg" alt="" class="blog-card__wash">
        <div class="blog-card__thumb">
            <img src="{{ $post['image'] }}" alt="">
        </div>
        <div class="blog-card__body">
            <div class="blog-card__heading">
                <p class="blog-card__title">{{ $post['title'] }}</p>
                <svg class="blog-arrow" width="21" height="20" viewBox="0 0 21 20" fill="none" aria-hidden="true">
                    <path d="M4.66663 10.0001H16.3333M16.3333 10.0001L10.5 4.16675M16.3333 10.0001L10.5 15.8334" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="blog-author">
                <img src="/media/2024/11/vladPavic.jpg" alt="" class="blog-author__photo blog-author__photo--round">
                <div>
                    <p class="blog-author__name">Vladimir Pavic</p>
                    <span class="blog-author__date">{{ $post['date'] }}</span>
                </div>
            </div>
        </div>
    </a>
@endif
