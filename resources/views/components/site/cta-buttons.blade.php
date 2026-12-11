@props([
    'title',
    'description',
    'content',
    'primary',
    'secondary' => null,
])

<section class="cta-buttons content-wrapper text-mine-shaft-50">
    <div class="relative isolate mx-3 my-12 flex flex-col gap-8 overflow-hidden rounded-xl px-4 py-12 lg:mx-10 lg:my-24 lg:grid lg:grid-cols-[55%_40%] lg:items-end lg:justify-between lg:gap-4 lg:p-16 xl:mx-[75px]">
        <svg class="absolute inset-0 -z-10 h-full w-full object-cover" viewBox="0 0 1440 799" preserveAspectRatio="none" aria-hidden="true">
            <rect width="1440" height="799" fill="black"/>
            <rect width="1440" height="799" fill="#6C63FF" style="mix-blend-mode:hue"/>
            <rect width="1440" height="799" fill="url(#cta-card)"/>
            <defs>
                <radialGradient id="cta-card" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(708 156) rotate(-1.12498) scale(878.688 1583.15)">
                    <stop offset="0.415"/>
                    <stop offset="1" stop-color="#6C63FF"/>
                </radialGradient>
            </defs>
        </svg>
        <div class="flex flex-col gap-4">
            <h2 class="text-5xl">{{ $title }}</h2>
            <div class="text-xl">
                <p class="font-bold">{{ $description }}</p>
                <div class="text-blue-marguerite-100">{{ $content }}</div>
            </div>
        </div>
        <div class="flex flex-col gap-2 lg:grid lg:grid-cols-[auto_auto] lg:justify-end">
            <a href="{{ $primary['url'] }}" class="btn-primary flex w-full items-center justify-center gap-2 lg:w-fit">{{ $primary['title'] }}</a>
            @if ($secondary)
                <a href="{{ $secondary['url'] }}" class="btn-tertiary flex w-full items-center justify-center gap-2 lg:w-fit">
                    {{ $secondary['title'] }}
                    <svg class="h-4 w-4 text-blue-marguerite-500" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 18L18 6M18 6H10M18 6V14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
</section>
