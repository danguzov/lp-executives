@props([
    'title',
    'locations',
    'showTitle' => true,
])

<section class="get-in-touch content-wrapper overflow-hidden pt-8 lg:pt-6">
    <div class="get-in-touch-header w-[110%] -mx-[5%] py-12 text-blue-marguerite-500 lg:w-[110%] lg:-mx-[5%] lg:pt-6 lg:pb-12 {{ $showTitle ? '' : 'hidden' }}">
        <h2 class="fit-to-width">{{ $title }}</h2>
    </div>
    <div class="relative isolate mx-auto mb-12 h-[2px] w-[calc(100%-32px)] bg-blue-marguerite-500 lg:h-1 lg:w-full">
        <div class="absolute inset-x-0 -inset-y-px -z-10 bg-blue-marguerite-500 blur"></div>
    </div>
    <div class="flex w-full gap-[8px] p-4 lg:mx-auto lg:w-[57%] lg:px-[72px] lg:pt-0 lg:pb-6">
        <form class="relative w-full overflow-hidden" method="post" action="{{ route('contact.store') }}" novalidate>
            @csrf
            <div class="contact-hp" aria-hidden="true">
                <label>
                    Website
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </label>
            </div>
            <div class="input-wrapper">
                <label>
                    Name<span class="text-blue-marguerite-500">*</span>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Olivia Doe" maxlength="400" required autocomplete="name" @error('name') aria-invalid="true" @enderror>
                    @error('name')
                        <span class="contact-tip">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    Email<span class="text-blue-marguerite-500">*</span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="@gmail.com" required autocomplete="email" @error('email') aria-invalid="true" @enderror>
                    @error('email')
                        <span class="contact-tip">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    Company
                    <input type="text" name="company" value="{{ old('company') }}" placeholder="L&amp;P Executives" autocomplete="organization">
                </label>
                <label>
                    Phone
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0123456789" autocomplete="tel">
                </label>
                <label class="lg:col-span-2">
                    Message
                    <textarea name="message" rows="1" maxlength="2000" placeholder="Write here">{{ old('message') }}</textarea>
                </label>
            </div>
            @if (\App\Support\Turnstile::enabled())
                <div class="contact-turnstile" data-turnstile-sitekey="{{ config('services.turnstile.site_key') }}"></div>
            @endif
            <div class="info">
                <p>* Mandatory field</p>
                <input type="submit" value="Send" class="btn-primary">
                @if (session('contact_status') === 'sent')
                    <p class="contact-response" role="status">Thank you for your message. It has been sent.</p>
                @elseif (session('contact_status') === 'failed')
                    <p class="contact-response" role="alert">There was an error trying to send your message. Please try again later.</p>
                @elseif ($errors->any())
                    <p class="contact-response" role="alert">One or more fields have an error. Please check and try again.</p>
                @endif
            </div>
        </form>
    </div>
    <x-site.marquee
        :logos="$locations"
        :seconds="24"
        item-class="mx-10"
        class="py-5 lg:py-12"
    />
</section>
