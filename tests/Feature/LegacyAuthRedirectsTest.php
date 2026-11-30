<?php

test('old auth pages redirect home', function (string $path) {
    $this->get($path)->assertRedirect('/');
})->with([
    '/login', '/register', '/dashboard', '/profile', '/password/reset', '/password/reset/abc',
    '/forgot-password', '/reset-password/abc', '/confirm-password', '/verify-email',
]);

test('posting to the old auth endpoints creates nothing', function () {
    $this->post('/register', [
        'name' => 'Bot', 'email' => 'bot@example.com',
        'password' => 'password', 'password_confirmation' => 'password',
    ])->assertRedirect('/');

    $this->assertDatabaseCount('users', 0);
    $this->assertGuest();
});
