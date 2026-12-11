@props([
    'title',
    'paragraphs',
    'name',
    'role',
    'portrait',
    'backgroundMobile',
    'backgroundDesktop',
])

<section class="faq content-wrapper lg:relative lg:grid lg:grid-cols-[2fr_1fr] lg:gap-12 lg:px-[72px] lg:pt-32 lg:pb-48">
    <img src="{{ $backgroundDesktop }}" alt="" class="absolute inset-0 -z-10 mr-auto hidden h-full w-2/3 object-cover lg:block">
    <div class="image-wrapper relative isolate p-4 lg:p-0">
        <img src="{{ $backgroundMobile }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover lg:hidden">
        <img src="{{ $portrait }}" alt="{{ $name }}" class="aspect-square w-full rounded-xl object-cover lg:aspect-[1.33/1]">
    </div>
    <div class="flex flex-col gap-12 p-4 lg:p-0">
        <div class="flex flex-col gap-4">
            <div class="flex w-fit flex-col">
                <p class="font-headers text-4xl">{{ $title }}</p>
            </div>
            <div>
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                    <p>&nbsp;</p>
                @endforeach
                <p><strong>{{ $name }}</strong></p>
                <p>{{ $role }}</p>
            </div>
        </div>
    </div>
</section>
