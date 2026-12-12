@props([
    'title',
    'steps' => [],
])

<section class="steps steps-cropped-counter content-wrapper text-container overflow-hidden py-14" data-approach>
    <div class="w-full">
        <h2 class="fit-to-width">{{ $title }}</h2>
    </div>
    <div class="px-2 py-3 lg:flex lg:flex-col lg:gap-5 lg:p-16 xl:px-24 xl:pt-16 xl:pb-24">
        @foreach ($steps as $step)
            <div class="approach-card group relative isolate flex flex-col gap-12 overflow-hidden rounded-xl hover:text-mine-shaft-50 hover:transition-colors hover:duration-300 lg:grid lg:grid-cols-2 lg:gap-16 lg:p-12" data-approach-card>
                <svg class="approach-card__wash absolute top-0 left-0 -z-10 h-full w-full opacity-0 group-hover:opacity-100 group-hover:transition-opacity group-hover:duration-300" viewBox="0 0 1440 799" preserveAspectRatio="none" aria-hidden="true">
                    <rect width="1440" height="799" fill="black"/>
                    <rect width="1440" height="799" fill="#6C63FF" style="mix-blend-mode:hue"/>
                    <rect width="1440" height="799" fill="url(#approach-card-{{ $loop->iteration }})"/>
                    <defs>
                        <radialGradient id="approach-card-{{ $loop->iteration }}" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(708 156) rotate(-1.12498) scale(878.688 1583.15)">
                            <stop offset="0.415"/>
                            <stop offset="1" stop-color="#6C63FF"/>
                        </radialGradient>
                    </defs>
                </svg>
                <div class="h-[190px] overflow-hidden text-center lg:h-[210px] {{ $loop->even ? 'lg:order-1' : '' }}">
                    <p class="text-[330px] leading-none">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="flex flex-col gap-16 p-2 lg:p-0 {{ $loop->even ? 'lg:pl-[20%]' : 'lg:pr-[20%]' }}">
                    <div class="flex flex-col">
                        @foreach ($step['lines'] as $line)
                            <p class="font-headers text-4xl">{{ $line }}</p>
                        @endforeach
                        <div>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
