<?php

use App\Mail\NewMessageMail;
use Illuminate\Support\Facades\Mail;

test('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('contact form labels subject field correctly', function () {
    $response = $this->get('/');

    $response
        ->assertSee('for="subject"', false)
        ->assertSee('Subject');
});

test('contact form stores message and sends notification', function () {
    Mail::fake();

    $response = $this->post('/contact', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'subject' => 'Project inquiry',
        'message' => 'Please send more information.',
    ]);

    $response
        ->assertSessionHas('success', 'Pesan berhasil dikirim!')
        ->assertRedirect('/');

    $this->assertDatabaseHas('messages', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'subject' => 'Project inquiry',
    ]);

    Mail::assertSent(NewMessageMail::class, function (NewMessageMail $mail) {
        return $mail->hasTo('dhikzzportfolio@gmail.com')
            && $mail->contactMessage->subject === 'Project inquiry'
            && $mail->contactMessage->message === 'Please send more information.';
    });
});

test('contact form rejects invalid input without storing a message', function () {
    $response = $this->from('/#contact')->post('/contact', [
        'name' => '',
        'email' => 'not-an-email',
        'message' => '',
    ]);

    $response
        ->assertSessionHasErrors(['name', 'email', 'message'])
        ->assertRedirect('/#contact');

    $this->assertDatabaseCount('messages', 0);
});

test('contact form throttles repeated submissions', function () {
    Mail::fake();

    $payload = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'message' => 'Please send more information.',
    ];

    foreach (range(1, 5) as $attempt) {
        $this->post('/contact', $payload)->assertRedirect('/');
    }

    $this->post('/contact', $payload)->assertTooManyRequests();
});
