@props([
    'logos' => [],
])

<section class="hero relative isolate flex min-h-screen flex-col justify-center gap-14 bg-black text-mine-shaft-50 lg:gap-10">
    <img src="/media/2024/11/iPhone-13-14-2.svg" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover lg:hidden">
    <img src="/media/2024/11/Hero.svg" alt="" class="absolute inset-0 -z-20 hidden h-full w-full object-cover lg:block">

    <div class="content-wrapper flex w-full flex-col gap-14 lg:gap-10">
        <div class="mx-auto flex w-full max-w-[390px] flex-col gap-14 lg:ml-0 lg:max-w-[793px] lg:gap-10 lg:pl-[72px]">
            <h1 class="flex select-none flex-col gap-4 px-4 pt-[75px] text-6xl leading-[.8] lg:gap-0 lg:px-0 lg:pt-40 lg:pb-0 lg:text-9xl lg:leading-[.8]">
                <span class="flex items-center gap-2 lg:-mb-8 lg:mr-auto lg:flex-col lg:items-start">
                    <span>Your</span>
                    <span class="rounded-xl bg-blue-marguerite-700 p-3">sales</span>
                </span>
                <span class="ml-auto lg:ml-[230px]">consultant</span>
                <span class="mx-auto">partners</span>
            </h1>
            <div class="flex flex-col gap-2 px-6 lg:mx-auto lg:grid lg:w-[400px] lg:grid-cols-2 lg:px-0">
                <a href="{{ url('/contact-us') }}" class="btn-primary flex w-full items-center justify-center gap-2">Book a meeting</a>
                <a href="{{ url('/#services') }}" class="btn-tertiary flex w-full items-center justify-center gap-2">
                    Our Services
                    <svg class="h-4 w-4 text-blue-marguerite-500" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 18L18 6M18 6H10M18 6V14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="mt-auto flex flex-col gap-4 rounded-t-xl bg-black/60 py-6">
        <x-site.marquee
            :logos="$logos"
            item-class="mx-5 max-w-[100px] lg:mx-10 lg:max-h-[85px] lg:max-w-[150px]"
        />
    </div>
</section>
