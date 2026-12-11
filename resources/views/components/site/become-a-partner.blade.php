@props(['title', 'primary', 'secondary', 'logos'])

<section class="become-a-partner content-wrapper relative isolate flex flex-col gap-12 overflow-hidden rounded-3xl px-4 py-16 md:my-12 lg:grid lg:grid-cols-2 lg:gap-16 lg:px-16 lg:py-28 xl:my-24 xl:px-28 xl:py-44">
    <svg class="absolute inset-0 -z-10 h-full w-full object-cover" viewBox="0 0 1296 600" preserveAspectRatio="none" aria-hidden="true">
        <rect width="1296" height="600" rx="12" fill="black"/>
        <rect width="1296" height="600" rx="12" fill="url(#partner-bg-0)"/>
        <rect width="1296" height="600" rx="12" fill="url(#partner-bg-1)"/>
        <rect width="1296" height="600" rx="12" fill="url(#partner-bg-2)"/>
        <rect width="1296" height="600" rx="12" fill="#6C63FF" style="mix-blend-mode:hue"/>
        <defs>
            <radialGradient id="partner-bg-0" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(-298.35 -202.734) rotate(28.7199) scale(793.804 954.856)">
                <stop stop-color="#6C63FF"/>
                <stop offset="1" stop-color="#6C63FF" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="partner-bg-1" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(1512.45 658.594) rotate(-150.98) scale(890.785 1076.42)">
                <stop stop-color="#9033FF"/>
                <stop offset="1" stop-color="#944BEC" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="partner-bg-2" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(1209.15 868.652) rotate(-127.429) scale(752.246 1279.04)">
                <stop stop-color="#6C63FF"/>
                <stop offset="1" stop-color="#6C63FF" stop-opacity="0"/>
            </radialGradient>
        </defs>
    </svg>
    <div class="flex flex-col gap-8 lg:gap-12">
        <div class="flex flex-col gap-4 lg:gap-5">
            <p class="text-4xl font-semibold text-mine-shaft-50">{{ $title }}</p>
        </div>
        <div class="flex flex-col gap-2 lg:grid lg:grid-cols-[auto_auto] lg:justify-start">
            <a href="{{ $primary['url'] }}" class="btn-primary flex w-full items-center justify-center gap-2 lg:w-fit">{{ $primary['title'] }}</a>
            <a href="{{ $secondary['url'] }}" class="btn-tertiary flex w-full items-center justify-center gap-2 lg:w-fit">
                {{ $secondary['title'] }}
                <svg class="h-4 w-4 text-blue-marguerite-500" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 18L18 6M18 6H10M18 6V14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </div>
    <div class="grid grid-cols-2 items-center gap-x-8 gap-y-4 lg:grid-cols-3 lg:px-6">
        @foreach ($logos as $logo)
            <img class="mx-auto" src="{{ $logo }}" alt="">
        @endforeach
    </div>
</section>
