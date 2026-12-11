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
        <x-site.contact-hero
            :lines="['Let’s', 'Link']"
            mobile="/media/2024/11/iPhone-13-14-2.svg"
            desktop="/media/2024/11/Hero.svg"
        />

        <x-site.get-in-touch
            title="Get in touch"
            :show-title="false"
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
