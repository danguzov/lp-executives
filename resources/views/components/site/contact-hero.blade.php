@props([
    'lines',
    'mobile',
    'desktop',
])

<section class="hero contact relative isolate flex min-h-screen flex-col justify-center gap-14 bg-black text-mine-shaft-50 lg:gap-10">
    <img src="{{ $mobile }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover lg:hidden">
    <img src="{{ $desktop }}" alt="" class="absolute inset-0 -z-20 hidden h-full w-full object-cover lg:block">
    <div class="content-wrapper flex w-full flex-col px-4 md:px-10 lg:px-[72px]">
        @foreach ($lines as $line)
            <h2 class="text-[200px] leading-[.8] lg:text-[270px]">{{ $line }}</h2>
        @endforeach
    </div>
</section>
