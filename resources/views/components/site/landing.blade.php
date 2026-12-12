@props([
    'video',
    'iconOne',
    'iconTwo',
])

<section class="landing relative isolate flex overflow-hidden pb-24 lg:min-h-[1124px] lg:pb-0">
    <img
        class="landing-chain-still absolute z-0 top-0 -mt-28 h-[523px] min-w-full object-cover lg:mt-0 lg:h-full"
        src="/media/2024/12/chain-still.jpg"
        alt=""
    >
    <video
        class="play-on-viewport-enter absolute z-0 top-0 -mt-28 h-[523px] min-w-full object-cover lg:mt-0 lg:h-full"
        preload="auto"
        muted
        playsinline
        webkit-playsinline
    >
        <source src="{{ $video }}" media="(hover: hover) and (pointer: fine)">
    </video>

    <div class="content-wrapper relative z-10 flex px-4 pt-[382px] lg:min-h-full lg:p-10 xl:p-[72px]">
        <div class="relative -mt-32 grid grid-cols-[auto_auto] gap-3 lg:mt-0 lg:grid-cols-1">
            <div class="grid grid-cols-1 grid-rows-1 lg:hidden">
                <svg class="landing-marker-top col-start-1 row-start-1 -ml-4" width="81" height="120" viewBox="0 0 81 120" fill="none" aria-hidden="true">
                    <g filter="url(#filter0_f_646_7195)">
                        <path d="M20 19L20 103.073C20 109.66 25.34 115 31.9272 115L77 115" stroke="#6C63FF" stroke-width="1.98786"/>
                    </g>
                    <path d="M20 19L20 103.073C20 109.66 25.34 115 31.9272 115L77 115" stroke="#6C63FF" stroke-width="0.662621"/>
                    <circle cx="6.2949" cy="6.2949" r="6.2949" transform="matrix(-4.37114e-08 1 1 4.37114e-08 12.9756 12.9761)" fill="#6C63FF"/>
                    <g filter="url(#filter1_f_646_7195)">
                        <circle cx="10.2706" cy="10.2706" r="10.2706" transform="matrix(-4.37114e-08 1 1 4.37114e-08 9 9)" fill="#6C63FF"/>
                    </g>
                    <defs>
                        <filter id="filter0_f_646_7195" x="15.0304" y="15.0243" width="65.9454" height="104.946" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                            <feGaussianBlur stdDeviation="1.98786" result="effect1_foregroundBlur_646_7195"/>
                        </filter>
                        <filter id="filter1_f_646_7195" x="0.0546112" y="0.0546112" width="38.432" height="38.4323" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                            <feGaussianBlur stdDeviation="4.47269" result="effect1_foregroundBlur_646_7195"/>
                        </filter>
                    </defs>
                </svg>
                <svg class="landing-marker col-start-1 row-start-1 mt-20" width="67" height="585" viewBox="0 0 67 585" fill="none" aria-hidden="true">
                    <g filter="url(#filter0_f_646_7200)">
                        <path d="M5.00001 3.99998L5 568.073C5 574.66 10.34 580 16.9272 580L63 580" stroke="#6C63FF" stroke-width="1.98786"/>
                    </g>
                    <path d="M5.00001 3.99998L5 568.073C5 574.66 10.34 580 16.9272 580L63 580" stroke="#6C63FF" stroke-width="0.662621"/>
                    <defs>
                        <filter id="filter0_f_646_7200" x="0.0303752" y="0.0242717" width="66.9454" height="584.946" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                            <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                            <feGaussianBlur stdDeviation="1.98786" result="effect1_foregroundBlur_646_7200"/>
                        </filter>
                    </defs>
                </svg>
            </div>

            <div class="flex flex-col gap-4 pt-20 lg:grid lg:grid-cols-[auto_auto] lg:gap-0 lg:pt-0">
                <div class="relative flex flex-col lg:grid lg:grid-cols-[auto_auto] lg:gap-4">
                    <svg class="animate-path absolute hidden lg:top-16 lg:left-8 lg:block xl:top-32 xl:left-16" width="203" height="400" viewBox="0 0 203 400" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <g filter="url(#filter0_f_729_8296)">
                            <path d="M174 370L26 370C16.0589 370 8.00003 361.941 8.00003 352L8 6" stroke="#6C63FF" stroke-width="3"/>
                        </g>
                        <path d="M174 370L26 370C16.0589 370 8.00003 361.941 8.00003 352L8 6" stroke="#6C63FF"/>
                        <circle cx="173.5" cy="370.5" r="9.5" transform="rotate(180 173.5 370.5)" fill="#6C63FF"/>
                        <g filter="url(#filter1_f_729_8296)">
                            <circle cx="173.5" cy="370.5" r="15.5" transform="rotate(180 173.5 370.5)" fill="#6C63FF"/>
                        </g>
                        <defs>
                            <filter id="filter0_f_729_8296" x="0.5" y="0" width="179.5" height="377.5" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="3" result="effect1_foregroundBlur_729_8296"/>
                            </filter>
                            <filter id="filter1_f_729_8296" x="144.5" y="341.5" width="58" height="58" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="6.75" result="effect1_foregroundBlur_729_8296"/>
                            </filter>
                        </defs>
                    </svg>
                    <div class="icon-wrapper overflow-hidden">
                        <img src="{{ $iconOne }}" alt="" class="icon-one landing-from-above h-16 w-16 xl:h-32 xl:w-32">
                    </div>
                    <div class="wysiwyg-content-wrapper-one overflow-hidden">
                        <div class="wysiwyg-content landing-from-above opacity-0">{{ $one }}</div>
                    </div>
                </div>

                <div class="relative flex flex-col lg:grid lg:grid-cols-[auto_auto] lg:items-end lg:gap-4">
                    <svg class="animate-path absolute hidden rotate-180 lg:right-8 lg:bottom-16 lg:block xl:right-16 xl:bottom-32" width="203" height="400" viewBox="0 0 203 400" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <g filter="url(#filter0_f_729_8296b)">
                            <path d="M174 370L26 370C16.0589 370 8.00003 361.941 8.00003 352L8 6" stroke="#6C63FF" stroke-width="3"/>
                        </g>
                        <path d="M174 370L26 370C16.0589 370 8.00003 361.941 8.00003 352L8 6" stroke="#6C63FF"/>
                        <circle cx="173.5" cy="370.5" r="9.5" transform="rotate(180 173.5 370.5)" fill="#6C63FF"/>
                        <g filter="url(#filter1_f_729_8296b)">
                            <circle cx="173.5" cy="370.5" r="15.5" transform="rotate(180 173.5 370.5)" fill="#6C63FF"/>
                        </g>
                        <defs>
                            <filter id="filter0_f_729_8296b" x="0.5" y="0" width="179.5" height="377.5" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="3" result="effect1_foregroundBlur_729_8296b"/>
                            </filter>
                            <filter id="filter1_f_729_8296b" x="144.5" y="341.5" width="58" height="58" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                <feGaussianBlur stdDeviation="6.75" result="effect1_foregroundBlur_729_8296b"/>
                            </filter>
                        </defs>
                    </svg>
                    <div class="icon-wrapper overflow-hidden lg:order-1">
                        <img src="{{ $iconTwo }}" alt="" class="icon-two landing-from-below h-16 w-16 xl:h-32 xl:w-32">
                    </div>
                    <div class="wysiwyg-content-wrapper-two overflow-hidden">
                        <div class="wysiwyg-content landing-from-below opacity-0">{{ $two }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
