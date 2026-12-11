@props([
    'title',
    'description',
    'mobile',
    'desktop',
    'pretitle' => null,
])

<section class="page-default-hero relative isolate flex min-h-screen flex-col justify-center px-4 py-28 lg:py-36">
    <img src="{{ $mobile }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover lg:hidden">
    <img src="{{ $desktop }}" alt="" class="absolute inset-0 -z-20 hidden h-full w-full object-cover lg:block">
    <div class="content-wrapper flex flex-col items-center gap-4 text-center text-blue-marguerite-200">
        <div class="flex flex-col gap-3">
            @if ($pretitle)
                <p class="font-semibold">{{ $pretitle }}</p>
            @endif
            <h1 class="text-9xl leading-[.8] text-white lg:text-[220px]">{{ $title }}</h1>
        </div>
        <p class="text-lg lg:max-w-[842px] lg:text-xl">{{ $description }}</p>
    </div>
</section>
