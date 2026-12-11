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

    <main class="post-page" data-post>
        <section class="post-hero">
            <img src="/images/card-bg.svg" alt="" class="post-hero__image">
            <div class="content-wrapper post-hero__content">
                <h1>{{ $post['title'] }}</h1>
                <div class="blog-author post-hero__author">
                    <img src="/media/2024/11/vladPavic.jpg" alt="" class="blog-author__photo blog-author__photo--round">
                    <div>
                        <p class="blog-author__name">Vladimir Pavic</p>
                        <span class="blog-author__date">{{ $post['date'] }}</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="post-cover">
            <img src="{{ $post['image'] }}" alt="">
        </div>

        <section class="post-content content-wrapper">
            <div class="post-meta">
                <div class="post-meta__facts">
                    <div>
                        <p class="post-meta__label">Written by</p>
                        <p class="post-meta__value">Vladimir Pavic</p>
                    </div>
                    <div>
                        <p class="post-meta__label">Published on</p>
                        <p class="post-meta__value">{{ $post['date'] }}</p>
                    </div>
                </div>
                <x-site.share :title="$post['title']" :url="$shareUrl" />
            </div>

            <div class="post-layout">
                <aside class="post-toc">
                    <p class="post-toc__title">Table of contents</p>
                    <div class="post-toc__links">
                        @foreach ($post['toc'] as $item)
                            <a href="#{{ $item['id'] }}">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                    <div class="post-toc__share">
                        <x-site.share :title="$post['title']" :url="$shareUrl" />
                    </div>
                </aside>
                <div class="post-body">
                    @include('blog.posts.'.$post['slug'])
                </div>
            </div>
        </section>

        <div class="post-share-mobile">
            <x-site.share :title="$post['title']" :url="$shareUrl" />
        </div>

        <section class="related-articles">
            <div class="content-wrapper related-articles__panel">
                <div class="related-articles__intro">
                    <h2>Related Article</h2>
                    <p>The latest industry news, interviews, technologies, and resources.</p>
                </div>
                <div class="related-articles__list">
                    <x-site.blog-card :post="$related" />
                </div>
                <div class="related-articles__foot">
                    <a href="{{ url('/blog') }}" class="btn-quaternary">View all posts</a>
                </div>
            </div>
        </section>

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
