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
        <x-site.page-hero
            title="About us"
            description="EMPOWERING . COLLABORATIVE . AMBITIOUS ."
            mobile="/media/2024/11/defaultHeaderMobile.svg"
            desktop="/media/2024/11/defaultHeaderDesktop.svg"
        />

        <x-site.ceo-message
            title="Message from the CEO"
            :paragraphs="[
                'Founded in 2017, we are a global sales consultancy that has evolved with the times, embracing change to better serve our clients. In 2022, we underwent a complete rebrand and revamped our sales approach to enhance the value we bring to the table. Our team is diverse, with experts from all over the world, each bringing a wealth of knowledge and experience.',
                'Our sales professionals have decades of combined experience, with some having played key roles in major international projects, negotiating deals with top-tier contractors and government officials. We pride ourselves on being genuine, straightforward, and transparent in everything we do. No gimmicks, no fluff—just a commitment to building long-term partnerships and delivering results that matter.',
                'At the heart of our business is a drive to be the consultancy of choice, trusted by our clients for our expertise, integrity, and dedication. We don’t just aim to close deals; we aim to build lasting relationships that contribute to mutual success.',
            ]"
            name="Vladimir Pavic"
            role="CEO & Founder"
            portrait="/media/2025/01/WhatsApp-Image-2025-01-14-at-16.08.06.jpeg"
            background-mobile="/media/2024/11/chain-mobile.png"
            background-desktop="/media/2024/11/chain-desktop.png"
        />

        <x-site.cta-icons :items="[
            [
                'title' => 'ENTERPRISE SME & START-UP',
                'label' => 'Description',
                'content' => 'We work with both enterprise and SME clients, offering tailored solutions that address their unique challenges and growth goals, whether it\'s optimizing large-scale operations for enterprises or driving efficiency and scalability for SMEs',
                'icon' => '/media/2024/12/link-reupdated.png',
            ],
            [
                'title' => 'DEAL SIZE'.PHP_EOL.'UP TO $2.5 MILLION',
                'label' => 'Description',
                'content' => 'Our deals sizes have been as big as $2.5 million, providing expert guidance and strategic solutions to ensure successful outcomes, regardless of the scale or complexity.',
                'icon' => '/media/2024/12/link-reupdated.png',
            ],
            [
                'title' => 'AVERAGE 1ST DEAL CLOSE'.PHP_EOL.'3.5 MONTHS',
                'label' => 'Description',
                'content' => 'On average, we close our first deal within 3.5 months, demonstrating our efficiency and commitment to delivering results quickly for our clients',
                'icon' => '/media/2024/12/link-reupdated.png',
            ],
            [
                'title' => 'guaranteed increased sales funnel ',
                'label' => 'Description',
                'content' => 'We facilitate the entire sales process from negotiating with prospects to closing the deals.',
                'icon' => '/media/2024/12/link-reupdated.png',
            ],
        ]" />

        <x-site.become-a-partner
            title="Experience tailored growth solutions trusted by industry leaders."
            :primary="['title' => 'Book A Consultation', 'url' => url('/contact-us')]"
            :secondary="['title' => 'Our Services', 'url' => url('/#services')]"
            :logos="[
                '/media/2024/11/qureai.svg',
                '/media/2024/11/cddvault.svg',
                '/media/2024/11/etherna.svg',
                '/media/2024/11/qmenta.svg',
                '/media/2024/12/myBiotechLogo-removebg-preview.png',
                '/media/2024/11/glass.svg',
                '/media/2024/11/d3cloud.svg',
                '/media/2024/11/fluicell.svg',
                '/media/2024/11/geniusto.svg',
                '/media/2024/11/wegrow.svg',
                '/media/2024/11/vrex.svg',
                '/media/2024/12/biomes.png',
                '/media/2024/11/icabbi.svg',
                '/media/2024/11/monday.svg',
                '/media/2025/05/seqbiome-logo-2022.png',
                '/media/2026/04/mybiotech-e1777331951210.png',
                '/media/2026/04/noul.png',
                '/media/2026/04/Qinecsa_logo_RGB_Blue.svg',
                '/media/2026/04/cambridge-cognition.png',
            ]"
        />

        <x-site.cta-buttons
            title="SPEAK TO US ABOUT A BESPOKE PACKAGE!"
            description="Not sure what fits?"
            content="Let's link up and create a package that clicks with your business. Book a meeting, and we'll sort out the perfect fit together"
            :primary="['title' => 'Book A Consultation', 'url' => url('/contact-us')]"
        />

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
