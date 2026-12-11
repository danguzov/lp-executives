@props([
    'items',
])

<section class="cta-icons content-wrapper flex flex-col gap-3 py-3 md:px-10 lg:grid lg:grid-cols-2 lg:gap-x-6 lg:gap-y-12 lg:px-[72px]">
    @foreach ($items as $item)
        <div class="group relative isolate mx-3 flex flex-col justify-between overflow-hidden rounded-xl bg-mine-shaft-100 p-6 transition-colors duration-300 hover:text-mine-shaft-50 lg:mx-0 lg:grid lg:grid-cols-[auto_20%]">
            <svg class="absolute inset-0 -z-10 h-full w-full object-cover opacity-0 group-hover:opacity-100" viewBox="0 0 1440 799" preserveAspectRatio="none" aria-hidden="true">
                <rect width="1440" height="799" fill="black"/>
                <rect width="1440" height="799" fill="#6C63FF" style="mix-blend-mode:hue"/>
                <rect width="1440" height="799" fill="url(#cta-icon-{{ $loop->index }})"/>
                <defs>
                    <radialGradient id="cta-icon-{{ $loop->index }}" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(708 156) rotate(-1.12498) scale(878.688 1583.15)">
                        <stop offset="0.415"/>
                        <stop offset="1" stop-color="#6C63FF"/>
                    </radialGradient>
                </defs>
            </svg>
            <div class="flex flex-col gap-12 lg:gap-[72px]">
                <h2 class="text-6xl leading-[.8]">{!! nl2br(e($item['title'])) !!}</h2>
                <div class="lg:max-w-[375px]">
                    <p class="text-sm text-mine-shaft-700 italic group-hover:text-mine-shaft-200">{{ $item['label'] }}</p>
                    <div class="leading-none">{{ $item['content'] }}</div>
                </div>
            </div>
            <div class="hidden flex-col items-end lg:flex">
                <img src="{{ $item['icon'] }}" alt="" class="aspect-square h-[125px] w-auto opacity-0 lg:mt-auto lg:group-hover:opacity-100 lg:transition-opacity lg:duration-300">
            </div>
        </div>
    @endforeach
</section>
