<footer class="relative isolate text-mine-shaft-50">
    <img src="/images/footer-bg.svg" alt="" class="absolute inset-0 -z-10 h-full w-full lg:opacity-0">
    <img src="/images/footer-bg-lg.svg" alt="" class="absolute inset-0 -z-10 h-full w-full opacity-0 lg:opacity-100">
    <div class="footer-content content-wrapper flex flex-col gap-12 px-4 pt-4 md:px-6 lg:px-10 lg:pt-[109px] lg:pb-24 xl:px-[72px]">
        <a href="{{ url('/') }}">
            <img src="/media/2024/11/lp-logo.svg" alt="Logo" class="w-[75px] lg:w-[100px]">
        </a>
        <div class="flex flex-col md:grid-cols-[auto_auto] lg:grid lg:gap-12 xl:grid-cols-[auto_29%]">
            <p class="font-headers text-8xl lg:text-9xl">Let’s Link.</p>
            <div class="grid grid-cols-2 gap-x-6 gap-y-[8px] border-b border-blue-marguerite-500 py-12 lg:border-transparent lg:py-0">
                @foreach ($links as $index => $link)
                    <a href="{{ $link['url'] }}" class="group text-2xl uppercase">
                        <span class="font-headers group-hover:text-blue-marguerite-500 group-hover:underline group-hover:transition-all group-hover:duration-300">{{ $link['label'] }}</span>
                        <span class="hidden font-body text-sm text-blue-marguerite-500 lg:inline-block">({{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }})</span>
                    </a>
                @endforeach
            </div>
            <div class="relative isolate col-span-full h-px bg-blue-marguerite-500 lg:block">
                <div class="absolute inset-x-0 -inset-y-px -z-10 bg-blue-marguerite-500 blur"></div>
            </div>
        </div>
        <x-site.nav-socials />
    </div>
</footer>
