<?php

/*
|--------------------------------------------------------------------------
| Registration is intentionally disabled
|--------------------------------------------------------------------------
| Public registration routes were removed from routes/auth.php; only
| provisioned accounts may sign in. FormSubmissionTest also asserts that
| POST /register returns 404.
*/

test('registration screen is not available', function () {
    $this->get('/register')->assertNotFound();
});

test('new users can not register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertNotFound();
    $this->assertGuest();
});
