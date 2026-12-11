<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $stories = [
            [
                'name' => 'SeqBiome',
                'logo' => 'media/2025/05/seqbiome-logo-2022.png',
                'category' => 'Microbiome sequencing · Bioinformatics',
                'quote' => 'L&P Executives has been an exceptional partner in driving our business forward with their proactive lead generation services. Their targeted approach and deep understanding of our sector have consistently delivered high-quality leads that align with our goals. We greatly value their professionalism, responsiveness, and the measurable impact they\'ve had on our progress to date.',
                'author' => 'Dr. David Corr',
                'role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Vidmind',
                'logo' => 'media/2024/12/vidMindLogocroppedVertically.png',
                'category' => 'TV platform · Cloud software',
                'quote' => 'As the CEO of Vidmind, a disruptive B2B SaaS company, I had the opportunity to evaluate the services of various business consultancy agencies. Among the many options, I can confidently say that partnering with L&P Executives was one of the most astute business decisions I\'ve made.',
                'author' => 'Ilan Sagy',
                'role' => 'Vidmind CEO',
            ],
            [
                'name' => 'Cambridge Cognition',
                'logo' => 'media/2026/04/cambridge-cognition.png',
                'category' => 'CNS clinical trials · Digital cognitive assessment',
                'title' => '£4M+ in pipeline and £465K+ already closed',
                'stats' => [
                    ['value' => '£4M+', 'label' => 'total pipeline'],
                    ['value' => '£465K+', 'label' => 'closed won'],
                    ['value' => '£1.15M+', 'label' => 'in proposal & contracting'],
                    ['value' => '20', 'label' => 'opportunities'],
                ],
                'body' => 'Cambridge Cognition\'s digital cognitive assessments help sponsors measure what matters in CNS clinical trials. Our job was to put them in front of the companies running those trials. The result: more than £4 million in pipeline across 20 opportunities, over £1.15 million in proposal and contracting, and more than £465,000 already closed won.',
            ],
            [
                'name' => 'HiAware',
                'logo' => 'media/2024/12/hiAware.svg',
                'category' => 'Cybersecurity · AI for SMBs',
                'quote' => 'L&P Executives helped us generate a healthy pipeline, with extremely quality leads and sales opportunities, in order to prepare us for our next phase. Their entire collaboration approach and process is extremely genuine and transparent, from top to bottom.',
                'author' => 'Barbara Puklavec',
                'role' => 'HiAware CEO & Co-Founder',
            ],
            [
                'name' => 'k12net',
                'logo' => 'media/2024/12/k12net-logo.png',
                'category' => 'Edtech · School management software',
                'quote' => 'We decided to start working with L&P Executives with the goal of expanding, our already well-established business, into the European market. During the course of our collaboration so far, they\'ve provided numerous qualified leads with whom we\'re currently in advanced stages of negotiation. Communication, transparency, and overall collaboration has been magnificent, which unfortunately is not commonly found in today\'s business practice. Kudos to L&P!',
                'author' => 'k12NET, VP Business Development',
                'role' => 'School management platform',
            ],
            [
                'name' => 'BIOMES',
                'logo' => 'media/2024/12/biomes.png',
                'category' => 'Microbiome diagnostics · Personalised nutrition',
                'quote' => "In an effort to broaden and modernize our outreach capabilities in the biotechnology and healthcare sectors we found a perfect partner in L&P Executives. They have assisted us very well in generating meaningful interactions with branch leaders and experts in the field, kept our sales funnel filled and our sales team busy with meetings.\n\nThey work with a high level of professionalism and come with the necessary knowledge and experience to handle targeted outreach in such a highly specialized field. Particularly after being disappointed with other lead agencies in the past, we found great success in partnering with a productive and trustworthy team in L&P Executives.",
                'author' => 'Darius Mellentin',
                'role' => 'Head of Sales, BIOMES NGS GmbH',
            ],
            [
                'name' => 'Concept Life Sciences',
                'logo' => 'media/2026/04/concept-life-scenes.svg',
                'category' => 'Drug discovery & development · CRO',
                'title' => '£2.2M+ in pipeline generated in under a year',
                'stats' => [
                    ['value' => '£2.2M+', 'label' => 'pipeline generated'],
                    ['value' => '£148K', 'label' => 'average deal value'],
                    ['value' => '23', 'label' => 'meetings'],
                    ['value' => '3', 'label' => 'continents'],
                ],
                'body' => 'Concept Life Sciences offers integrated drug discovery and development services, from chemistry and biology to DMPK and toxicology. We connected that expertise with the biotechs that needed it. In under a year, our outreach generated more than £2.2 million in pipeline, with an average deal value of nearly £150,000, from sponsors across Europe, North America and Australia.',
            ],
            [
                'name' => 'deepmirror',
                'logo' => 'media/2026/04/deep-mirror.svg',
                'category' => 'AI drug discovery · SaaS',
                'title' => 'Three new customers and a growing expansion pipeline',
                'stats' => [
                    ['value' => '$70K', 'label' => 'closed won'],
                    ['value' => '$75K+', 'label' => 'expansion pipeline'],
                    ['value' => '105', 'label' => 'meetings booked'],
                    ['value' => '3', 'label' => 'new customers'],
                ],
                'body' => 'Deepmirror\'s AI platform helps medicinal chemists design better molecules, faster. We made sure the right drug discovery teams saw it. Since July 2025, we\'ve booked 105 meetings with biotech and pharma R&D teams, turning them into three new paying customers and $70K in closed-won business, with a further $75K+ in expansions already in the pipeline.',
            ],
            [
                'name' => 'Fluicell',
                'logo' => 'media/2024/11/fluicell.svg',
                'category' => 'Microfluidics · Cell culture',
                'title' => 'Two markets, one strategy: €300K+ in opportunities in six months',
                'stats' => [
                    ['value' => '4', 'label' => 'qualified meetings / month'],
                    ['value' => '2', 'label' => 'markets: industry & academia'],
                ],
                'quote' => 'Our interactions with L&P Executives have been a bright highlight of our transition to create a process for our sales team. They have provided valuable experience and knowledge to the outreach, targeting and creating qualified leads from academic and industrial ideal customer profiles.',
                'author' => 'Fluicell AB',
                'approach' => 'A dual-track outreach strategy across industry and academia, with equal focus on both audiences across Europe and the US. In parallel, we worked side by side with Fluicell\'s internal team as they built their own sales process.',
                'impact' => 'Equal success in both segments, an average of 4 qualified meetings per month, and more than €300K in business opportunities in the last six months.',
            ],
            [
                'name' => 'MyBiotech',
                'logo' => 'media/2026/04/mybiotech-e1777331951210.png',
                'category' => 'Pharma services · Formulation & bioprocessing',
                'title' => 'From first contact to signed contract: €530K+ closed in four months',
                'stats' => [
                    ['value' => '8-14', 'label' => 'leads per month'],
                    ['value' => '€530K+', 'label' => 'closed in 4 months'],
                    ['value' => '23 MTH', 'label' => 'partnership'],
                ],
                'body' => 'MyBiotech\'s nano- and microparticle formulation and bioprocess services are highly technical, so we got up to speed fast. Over 23 months we brought in 8-14 leads a month from mid-to-large pharma companies across Europe, then took over the full sales cycle through to close. In the final four months alone, that delivered more than €530,000 in new business.',
            ],
            [
                'name' => 'Qinecsa',
                'logo' => 'media/2026/04/Qinecsa_logo_RGB_Blue.svg',
                'category' => 'Pharmacovigilance · Drug safety technology',
                'title' => '£1.4M+ in qualified pipeline in seven months',
                'stats' => [
                    ['value' => '4', 'label' => 'defined opportunities'],
                    ['value' => '30', 'label' => 'decision-maker meetings'],
                    ['value' => '40', 'label' => 'accounts mapped by renewal'],
                    ['value' => '£1.4M+', 'label' => 'qualified pipeline'],
                ],
                'body' => 'Drug safety leaders are among pharma\'s hardest people to reach, but for Qinecsa, a pharmacovigilance technology and services provider, we turned that into pipeline. In seven months, we built over £1.4 million in qualified pipeline and secured nearly 30 meetings with drug safety heads, including at five of the world\'s top-20 pharma companies. We also mapped nearly 40 target accounts through to 2031, showing Qinecsa exactly who to nurture now and when to bid.',
            ],
            [
                'name' => 'Qmenta',
                'logo' => 'media/2024/11/qmenta.svg',
                'category' => 'Healthtech · AI medical imaging',
                'title' => '€430K+ in closed deals in nine months',
                'stats' => [
                    ['value' => '10+', 'label' => 'sales-qualified leads'],
                    ['value' => '€430K+', 'label' => 'in closed deals'],
                    ['value' => '70+', 'label' => 'leads'],
                    ['value' => '9 MTH', 'label' => 'partnership'],
                ],
                'body' => 'Qmenta set out to grow its customer base across Europe and the US, and we built the team to make it happen. Our dedicated sales consultants combined cold calling, LinkedIn and email with Value Selling to reach healthcare decision makers. Nine months later, Qmenta had 70+ leads, 10+ sales-qualified opportunities and more than €430,000 in closed deals, exceeding the goals set at the start.',
            ],
        ];

        foreach ($stories as $index => $story) {
            Testimonial::query()->updateOrCreate(
                ['name' => $story['name']],
                $story + ['sort_order' => $index + 1, 'is_published' => true],
            );
        }
    }
}
