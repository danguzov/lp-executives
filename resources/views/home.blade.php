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
        <x-site.hero :logos="[
            '/media/2024/11/qureai.svg',
            '/media/2024/11/cddvault.svg',
            '/media/2024/11/etherna.svg',
            '/media/2024/11/qmenta.svg',
            '/media/2024/11/glass.svg',
            '/media/2024/11/d3cloud.svg',
            '/media/2024/11/geniusto.svg',
            '/media/2024/11/wegrow.svg',
            '/media/2024/12/biomes.png',
            '/media/2025/05/seqbiome-logo-2022.png',
            '/media/2026/04/mybiotech-e1777331951210.png',
            '/media/2026/04/noul.png',
            '/media/2026/04/Qinecsa_logo_RGB_Blue.svg',
            '/media/2026/04/cambridge-cognition.png',
        ]" />

        <x-site.landing
            video="/media/2024/12/chain_cropped_edges_v2.mp4"
            icon-one="/media/2024/12/link-reupdated.png"
            icon-two="/media/2024/11/Cut.png"
        >
            <x-slot:one>
                <h3>Are you missing a <span class="text-blue-marguerite-500">link</span> in your sales?</h3>
                <p>Are you struggling to align your sales strategies with changing market dynamics and customer expectations? This often leads to fragmented messaging, where the sales team may not grasp the product&#8217;s value or the target audience&#8217;s needs. Are outdated technology and inadequate training hindering your ability to scale sales processes?</p>
                <p>&nbsp;</p>
                <p>These challenges can stifle growth and make it hard to thrive in a competitive landscape.</p>
                <p>&nbsp;</p>
                <p><a class="text-blue-marguerite-500" href="{{ url('/contact-us') }}"><strong>Contact us for the right solution!</strong></a></p>
            </x-slot:one>
            <x-slot:two>
                <h3>L&amp;P TAILORED SOLUTION</h3>
                <p>At L&amp;P we are dedicated to addressing the common struggles companies face in achieving sales growth by providing tailored strategies from prospecting right up to close.</p>
                <p>&nbsp;</p>
                <p>We focus on clarifying the value proposition and ensuring that all team members are equipped with the tools and knowledge needed to resonate with target audiences.</p>
            </x-slot:two>
        </x-site.landing>

        <x-site.approach
            title="Our approach"
            :steps="[
                [
                    'lines' => ['In-depth', 'client', 'Assessment'],
                    'text' => 'In the first step, our consultancy conducts a thorough assessment of your current sales processes, team dynamics, and market positioning. We analyze key performance metrics, gather insights from your sales team, and evaluate customer feedback to identify strengths and weaknesses. This deep dive allows us to uncover gaps and opportunities for improvement, ensuring we have a clear understanding of your unique challenges and objectives.',
                ],
                [
                    'lines' => ['Tailored', 'strategy', 'development'],
                    'text' => 'Once we’ve gathered the necessary insights, we collaborate with your team to develop a customized sales strategy that aligns with your business goals. This strategy will encompass targeted messaging, defined customer personas, and effective sales techniques that resonate with your audience. We prioritize actionable steps and measurable outcomes, ensuring that every element of the strategy is designed to enhance performance and drive growth.',
                ],
                [
                    'lines' => ['Ongoing', 'SupPort &', 'optimization'],
                    'text' => 'Our collaboration doesn’t end with strategy implementation, we provide ongoing support to monitor progress and optimize efforts. This includes regular check-ins, performance reviews, and training sessions. By continuously analyzing results and making data-driven adjustments, we help ensure your sales strategy remains agile and effective in a dynamic market, driving sustained growth for your business.',
                ],
            ]"
        />

        <x-site.progress-steps
            id="services"
            highlight="Services"
            title="Lead Generation"
            :steps="[
                [
                    'heading' => 'Strategy',
                    'items' => [[
                        'icon' => '/media/2024/12/Loupe.png',
                        'html' => '<h3>research &amp; prospecting</h3><p>The aim is to identify the most suitable prospects and future clients for your business. This is done by thorough research and carrying out the agreed Go-To-Market strategy.</p>',
                    ]],
                ],
                [
                    'heading' => 'Go-to Market',
                    'items' => [[
                        'icon' => '/media/2024/12/link-reupdated.png',
                        'html' => '<h3>Lead outreach &amp; qualification</h3><p>Upon completion of the research and agreeing on the Go-To-Market strategy, we will start to reach out to the identified industries and companies with the aim of booking meetings.</p><p>&nbsp;</p><p>The outreach follows a proven cadence of personalised, well researched messaging (LinkedIn + email) and calling.</p>',
                    ]],
                ],
                [
                    'heading' => 'Conversion',
                    'items' => [[
                        'icon' => '/media/2024/12/Call.png',
                        'html' => '<h3>discovery call</h3><p>A discovery call is an initial conversation between a salesperson and a potential client, aimed at understanding the client&#8217;s needs, challenges, and goals, which follows the discussion that had taken place prior to booking the meeting.</p><p>&nbsp;</p><p>During this call, the salesperson will ask open-ended questions to gather information about the client&#8217;s situation and to identify how their product or service can provide a solution. The aim of this call is to also focus on building rapport and establishing a relationship.</p><p>&nbsp;</p><p>By uncovering key pain points and requirements, the salesperson can tailor their approach and demonstrate value, ultimately setting the stage for a more in-depth discussion and potential future collaboration.</p>',
                    ]],
                ],
            ]"
        />

        <x-site.progress-steps
            highlight="Services"
            title="Revenue generation"
            :steps="[
                [
                    'heading' => 'evaluation',
                    'items' => [[
                        'icon' => '/media/2024/12/Demo-Resized.png',
                        'html' => '<h3>demo</h3><p>A demo of the product/services, normally in the form of a presentation. The aim of the presentation is to not only demonstrate the product but also show how it can resolve the pain points of the prospect.</p>',
                    ]],
                ],
                [
                    'heading' => 'decision',
                    'items' => [
                        [
                            'icon' => '/media/2024/12/Dev.png',
                            'html' => '<h3>development</h3><p>Continued discussion with the prospect, including answering any further questions they may have. The next steps can include further demonstrations, technical discussions and continued engagement through various channels.</p>',
                        ],
                        [
                            'icon' => '/media/2024/12/Commercial.png',
                            'html' => '<h3>commercial negotiations</h3><p>Providing pricing and contracts. Pricing may vary depending on the package that has been chosen. We look to coordinate both sides to make the process as smooth as possible.</p>',
                        ],
                    ],
                ],
                [
                    'heading' => 'Agreement',
                    'items' => [[
                        'icon' => '/media/2024/12/Agreement.png',
                        'html' => '<h3>Closed Deal</h3><p>At this stage, both sides have mutually agreed to form a relationship and contracts have been signed. The onboarding process may commence, and the collaboration is underway.</p>',
                    ]],
                ],
            ]"
        />

        <x-site.cta-buttons
            title="SPEAK TO US ABOUT A BESPOKE PACKAGE!"
            description="Not sure what fits?"
            content="Let's link up and create a package that clicks with your business. Book a meeting, and we'll sort out the perfect fit together"
            :primary="['title' => 'Book A Consultation', 'url' => url('/contact-us')]"
            :secondary="['title' => 'Our Services', 'url' => url('/#services')]"
        />

        <x-site.testimonials
            title="TESTIMONIALS & SUCCESS STORIES"
            :stories="$stories"
        />

        <x-site.become-a-partner
            title="Experience tailored growth solutions trusted by industry leaders."
            :primary="['title' => 'Book A Consultation', 'url' => url('/contact-us')]"
            :secondary="['title' => 'Explore Our Services', 'url' => url('/#services')]"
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

        <x-site.industries
            title="Industries"
            highlight="we cater to"
            note="Don't see your industry?"
            :link="['title' => 'Talk to us', 'url' => url('/contact-us')]"
            :rows="[
                [
                    ['name' => 'CDMOS', 'icon' => '/images/industries/comos.svg', 'stat' => '€7.1M', 'story' => 'Etherna', 'testimonial' => 'MyBiotech'],
                    ['name' => 'Preclinical & drug discovery CROS', 'icon' => '/images/industries/preclinical-cros%203.svg', 'testimonial' => 'Concept Life Sciences'],
                    ['name' => 'Clinical CROS', 'icon' => '/images/industries/clinical-cros%203.svg'],
                    ['name' => 'Pharmacovigilance service providers', 'icon' => '/images/industries/pharmacovigilance%203.svg', 'testimonial' => 'Qinecsa'],
                    ['name' => 'Digital biomarkers & clinical trial technology', 'icon' => '/images/industries/digital-biomarkers%203.svg', 'testimonial' => 'Cambridge Cognition'],
                ],
                [
                    ['name' => 'AI drug discovery software', 'icon' => '/images/industries/ai-drug-discovery%203.svg', 'testimonial' => 'deepmirror'],
                    ['name' => 'Drug discovery & preclinical informatics', 'icon' => '/images/industries/informatics%203.svg', 'testimonial' => 'CDD'],
                    ['name' => 'Biotech & pharma solutions & services', 'icon' => '/images/industries/biotech-pharma%203.svg', 'testimonial' => 'BIOMES'],
                    ['name' => 'Life science tools & suppliers', 'icon' => '/images/industries/life-science-tools%203.svg', 'testimonial' => 'Fluicell'],
                ],
            ]"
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
