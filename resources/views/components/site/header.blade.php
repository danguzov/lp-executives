@props([
    'links' => [],
])

<header
    data-site-header
    class="site-header absolute top-0 left-0 z-50 isolate w-full text-mine-shaft-50"
>
    <img src="/images/header-bg.svg" alt="" class="header-bg absolute inset-0 -z-10 h-full w-full lg:hidden">
    <img src="/images/header-bg-lg.svg" alt="" class="header-bg absolute inset-0 -z-10 hidden h-full w-full lg:block">

    <div class="content-wrapper flex h-full flex-col md:px-6 lg:px-10 xl:px-[72px]">
        <div class="flex items-center justify-between gap-14 px-4 lg:px-0">
            <div class="min-h-[75px]">
                <a href="{{ url('/') }}">
                    <img src="/media/2024/11/lp-logo.svg" alt="Logo" class="w-[75px]">
                </a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ url('/contact-us') }}" class="header-contact hidden lg:block">
                    Contact Us
                </a>
                <button type="button" data-menu-toggle class="btn-primary grid w-fit grid-cols-1 grid-rows-1 p-[10px]" aria-label="Menu">
                    <svg class="icon-open text-mine-shaft-50" width="20" height="21" viewBox="0 0 20 21" fill="none" aria-hidden="true">
                        <path d="M2.5 7.5835H17.5M2.5 13.4168H17.5" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <svg class="icon-close text-mine-shaft-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
                        <path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="header-panel scrollbar-hide min-h-[calc(100%_-_75px)] flex-col justify-between overflow-auto px-4">
            <div>
                <div class="flex flex-col gap-6 py-16 lg:grid lg:grid-cols-2">
                    @foreach ($links as $link)
                        <a href="{{ $link['url'] }}" class="group/link text-6xl uppercase lg:text-center">
                            <span class="font-headers transition-all duration-300 group-hover/link:text-blue-marguerite-500 group-hover/link:underline">{{ $link['title'] }}</span>
                            <span class="font-body text-xl text-blue-marguerite-500">({{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }})</span>
                        </a>
                    @endforeach
                </div>
                <div class="relative isolate col-span-full h-px bg-blue-marguerite-500 lg:block">
                    <div class="absolute inset-x-0 -inset-y-px -z-10 bg-blue-marguerite-500 blur"></div>
                </div>
            </div>
            <x-site.nav-socials />
        </div>
    </div>
</header>
