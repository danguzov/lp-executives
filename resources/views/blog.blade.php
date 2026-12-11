@extends('layouts.site')

@section('content')
    <x-site.header :links="[
        ['title' => 'Home', 'url' => url('/')],
        ['title' => 'Our Services', 'url' => url('/#services')],
        ['title' => 'Testimonials', 'url' => url('/#testimonials')],
        ['title' => 'About us', 'url' => url('/about-us')],
        ['title' => 'Blog', 'url' => url('/blog')],
        ['title' => 'Contact Us', 'url' => url('/contact-us')],
    ]" />

    <main>
        <section class="blog-hero">
            <img src="/media/2024/11/heroOrb.webp" alt="" class="blog-hero__image">
            <div class="content-wrapper blog-hero__content">
                <p class="blog-hero__eyebrow">Blog</p>
                <h2 class="blog-hero__title">Resources &amp; insights</h2>
                <p class="blog-hero__text">The latest industry news, interviews, technologies, and resources.</p>
            </div>
        </section>

        <div class="content-wrapper blog-index" data-blog>
            @foreach ($posts as $post)
                @if ($post['sticky'])
                    <x-site.blog-card :post="$post" variant="feature" />
                @endif
            @endforeach

            <div class="blog-toolbar">
                <div class="blog-filter">
                    <button type="button" class="blog-filter__link is-active" data-blog-category="">All</button>
                    <span aria-hidden="true">/</span>
                    <button type="button" class="blog-filter__link" data-blog-category="contech">Contech</button>
                </div>
                <form class="blog-search" data-blog-search-form role="search">
                    <input type="search" placeholder="Search" aria-label="Search" data-blog-search>
                    <button type="submit" class="blog-search__button" aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M17.5 17.5L13.875 13.875M15.8333 9.16667C15.8333 12.8486 12.8486 15.8333 9.16667 15.8333C5.48477 15.8333 2.5 12.8486 2.5 9.16667C2.5 5.48477 5.48477 2.5 9.16667 2.5C12.8486 2.5 15.8333 5.48477 15.8333 9.16667Z" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="blog-grid">
                @foreach ($posts as $post)
                    @if (! $post['sticky'])
                        <x-site.blog-card :post="$post" filterable />
                    @endif
                @endforeach
                <p class="blog-empty" data-blog-empty hidden>No posts found</p>
            </div>

            <div class="blog-pagination">
                <span class="blog-pagination__step is-hidden">
                    <svg width="21" height="20" viewBox="0 0 21 20" fill="none" aria-hidden="true">
                        <path d="M4.66663 10.0001H16.3333M16.3333 10.0001L10.5 4.16675M16.3333 10.0001L10.5 15.8334" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Previous</span>
                </span>
                <div class="blog-pagination__pages">
                    <span class="blog-pagination__page is-current">1</span>
                </div>
                <span class="blog-pagination__step blog-pagination__step--next is-hidden">
                    <span>Next</span>
                    <svg width="21" height="20" viewBox="0 0 21 20" fill="none" aria-hidden="true">
                        <path d="M4.66663 10.0001H16.3333M16.3333 10.0001L10.5 4.16675M16.3333 10.0001L10.5 15.8334" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>

        <x-site.get-in-touch
            title="Get in touch"
            :locations="[
                ['src' => '/media/2024/11/london.svg', 'alt' => 'London'],
                ['src' => '/media/2024/11/belgrade.svg', 'alt' => 'Belgrade'],
                ['src' => '/media/2024/11/rotterdam.svg', 'alt' => 'Rotterdam'],
                ['src' => '/media/2024/11/brisbane.svg', 'alt' => 'Brisbane'],
            ]"
        />
    </main>

    <x-site.footer
        :links="[
            ['label' => 'Home', 'url' => url('/')],
            ['label' => 'Our Services', 'url' => url('/#services')],
            ['label' => 'Testimonials', 'url' => url('/#testimonials')],
            ['label' => 'About us', 'url' => url('/about-us/')],
            ['label' => 'Blog', 'url' => url('/blog/')],
            ['label' => 'Contact Us', 'url' => url('/contact-us/')],
        ]"
    />
@endsection
