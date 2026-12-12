<?php

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

test('contact form emails the configured recipient', function () {
    Mail::fake();

    $this->post(route('contact.store'), [
        'name' => 'Olivia Doe',
        'email' => 'olivia@example.com',
        'company' => 'L&P Executives',
        'phone' => '0123456789',
        'message' => 'Hello from the site.',
    ])->assertRedirect();

    Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
        return $mail->hasTo('v.pavic@lp-executives.com')
            && $mail->hasReplyTo('olivia@example.com')
            && $mail->senderName === 'Olivia Doe'
            && $mail->messageBody === 'Hello from the site.';
    });
});

test('contact form honeypot does not send mail', function () {
    Mail::fake();

    $this->post(route('contact.store'), [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'website' => 'https://spam.test',
    ])->assertRedirect();

    Mail::assertNothingSent();
});

test('contact form rejects a send when turnstile is enabled and the token is missing', function () {
    Mail::fake();
    config([
        'services.turnstile.site_key' => 'site-key',
        'services.turnstile.secret' => 'secret-key',
    ]);

    $this->post(route('contact.store'), [
        'name' => 'Olivia Doe',
        'email' => 'olivia@example.com',
        'message' => 'Hello from the site.',
    ])->assertRedirect()->assertSessionHas('contact_status', 'failed');

    Mail::assertNothingSent();
});

test('contact form sends mail only after turnstile accepts the token', function () {
    Mail::fake();
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => true]),
    ]);
    config([
        'services.turnstile.site_key' => 'site-key',
        'services.turnstile.secret' => 'secret-key',
    ]);

    $this->post(route('contact.store'), [
        'name' => 'Olivia Doe',
        'email' => 'olivia@example.com',
        'message' => 'Hello from the site.',
        'cf-turnstile-response' => 'token-from-widget',
    ])->assertRedirect()->assertSessionHas('contact_status', 'sent');

    Mail::assertSent(ContactMessage::class);
});

test('contact form does not send mail when turnstile rejects the token', function () {
    Mail::fake();
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => false]),
    ]);
    config([
        'services.turnstile.site_key' => 'site-key',
        'services.turnstile.secret' => 'secret-key',
    ]);

    $this->post(route('contact.store'), [
        'name' => 'Olivia Doe',
        'email' => 'olivia@example.com',
        'cf-turnstile-response' => 'bad-token',
    ])->assertRedirect()->assertSessionHas('contact_status', 'failed');

    Mail::assertNothingSent();
});
