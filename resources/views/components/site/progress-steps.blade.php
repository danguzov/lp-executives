@props([
    'id' => null,
    'highlight' => null,
    'title',
    'steps' => [],
])

<section class="steps steps-progress-bar content-wrapper overflow-hidden py-14 lg:py-6" @if ($id) id="{{ $id }}" @endif>
    @if ($highlight)
        <p class="pb-6 text-center text-lg font-semibold text-blue-marguerite-500 italic">{{ $highlight }}</p>
    @endif
    <div class="flex flex-col gap-8 lg:px-6 xl:px-24">
        <div class="w-full">
            <h2 class="fit-to-width">{{ $title }}</h2>
        </div>
        <div class="relative isolate grid grid-cols-[auto_auto] lg:grid-cols-1">
            <div class="progress-bar relative isolate mx-6 w-[2px] bg-mine-shaft-500 lg:absolute lg:inset-0 lg:mx-auto lg:h-[calc(100%-100px)]">
                <div class="absolute left-1/2 aspect-square w-3 -translate-x-1/2 rounded-full bg-blue-marguerite-500"></div>
                <div class="relative w-full">
                    <div class="bar-fill absolute inset-0 -z-20 bg-blue-marguerite-500"></div>
                    <div class="bar-blur absolute inset-y-0 -inset-x-px -z-10 bg-blue-marguerite-500 blur"></div>
                </div>
                <svg class="progress-bar-btn absolute inset-0 -top-[5px] left-1/2 -mx-[18px] mb-auto h-9 w-9 lg:-mx-[39px] lg:h-[78px] lg:w-[78px]" viewBox="0 0 454 454" fill="none" aria-hidden="true">
                    <g filter="url(#progress-knob-{{ $id }})">
                        <circle cx="219" cy="230" r="200" fill="url(#progress-knob-fill-{{ $id }})"/>
                    </g>
                    <defs>
                        <filter id="progress-knob-{{ $id }}" x="0" y="0" width="454" height="454" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                            <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                            <feOffset dx="8" dy="-3"/>
                            <feGaussianBlur stdDeviation="13.5"/>
                            <feComposite in2="hardAlpha" operator="out"/>
                            <feColorMatrix type="matrix" values="0 0 0 0 0.423529 0 0 0 0 0.388235 0 0 0 0 1 0 0 0 1 0"/>
                            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
                            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
                            <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                            <feOffset dx="-4" dy="6"/>
                            <feGaussianBlur stdDeviation="6.25"/>
                            <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/>
                            <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 0.25 0"/>
                            <feBlend mode="normal" in2="shape" result="effect2_innerShadow"/>
                        </filter>
                        <radialGradient id="progress-knob-fill-{{ $id }}" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(50.5 343) rotate(-34.2117) scale(472.208 1532)">
                            <stop offset="0.264861" stop-color="#E7E7E7"/>
                            <stop offset="1" stop-color="#6C63FF"/>
                        </radialGradient>
                    </defs>
                </svg>
            </div>
            <div class="flex flex-col gap-20 pr-4 pb-20 lg:ml-0 lg:gap-12 lg:pr-0 lg:pb-0">
                @php $number = 1; @endphp
                @foreach ($steps as $step)
                    <div class="relative flex flex-col gap-6 lg:grid lg:grid-cols-2 lg:gap-[10%] lg:py-12">
                        <div class="flex gap-2 py-9 lg:sticky lg:top-0 lg:h-fit lg:py-0">
                            @if ($step['numbered'] ?? true)
                                <p class="flex flex-col gap-2 text-6xl leading-none font-semibold text-blue-marguerite-500 uppercase italic lg:text-8xl">{{ $number }}.</p>
                                @php $number++; @endphp
                            @endif
                            <div class="wysiwyg-content">
                                <h2>{{ $step['heading'] }}</h2>
                            </div>
                        </div>
                        <div class="flex flex-col gap-6">
                            @foreach ($step['items'] as $item)
                                <div class="flex flex-col gap-2 lg:grid lg:grid-cols-[auto_auto] lg:gap-6 lg:pt-24">
                                    @if (! empty($item['icon']))
                                        <img src="{{ $item['icon'] }}" alt="" class="h-[75px] w-[75px]">
                                    @endif
                                    <div class="wysiwyg-content">
                                        <div class="flex flex-col">
                                            <div>{!! $item['html'] !!}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
