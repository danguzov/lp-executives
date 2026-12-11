<?php

use App\Mail\ContactMessage;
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
