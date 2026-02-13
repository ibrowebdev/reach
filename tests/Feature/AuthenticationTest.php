<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

beforeEach(function () {
    $this->user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('password'),
    ]);
});

// Registration Tests
test('registration page can be rendered', function () {
    get('/register')
        ->assertStatus(200)
        ->assertSee('Register');
});

test('users can register with valid data', function () {
    post('/register', [
        'name' => 'Test User',
        'email' => 'newuser@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])
        ->assertRedirect('/dashboard');

    expect(User::where('email', 'newuser@example.com')->exists())->toBeTrue();
});

test('registration requires name', function () {
    post('/register', [
        'name' => '',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])
        ->assertSessionHasErrors('name');
});

test('registration requires valid email', function () {
    post('/register', [
        'name' => 'Test User',
        'email' => 'invalid-email',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])
        ->assertSessionHasErrors('email');
});

test('registration requires password confirmation', function () {
    post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'DifferentPassword',
    ])
        ->assertSessionHasErrors('password');
});

// Login Tests
test('login page can be rendered', function () {
    get('/login')
        ->assertStatus(200)
        ->assertSee('Login');
});

test('users can login with correct credentials', function () {
    post('/login', [
        'email' => 'test@example.com',
        'password' => 'password',
    ])
        ->assertRedirect('/dashboard');
});

test('users cannot login with incorrect password', function () {
    post('/login', [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ])
        ->assertSessionHasErrors('email');
});

test('users cannot login with non-existent email', function () {
    post('/login', [
        'email' => 'nonexistent@example.com',
        'password' => 'password',
    ])
        ->assertSessionHasErrors('email');
});

// Logout Tests
test('authenticated users can logout', function () {
    actingAs($this->user);

    post('/logout')
        ->assertRedirect('/');

    expect(auth()->check())->toBeFalse();
});

// Password Reset Tests
test('password reset page can be rendered', function () {
    get('/forgot-password')
        ->assertStatus(200);
});

test('password reset link can be requested', function () {
    post('/forgot-password', [
        'email' => $this->user->email,
    ])
        ->assertSessionHas('status');
});

test('password can be reset with valid token', function () {
    $token = Password::createToken($this->user);

    post('/reset-password', [
        'token' => $token,
        'email' => $this->user->email,
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])
        ->assertRedirect('/login');
});

// Email Verification Tests
test('email verification notice is shown to unverified users', function () {
    $unverifiedUser = User::factory()->unverified()->create();

    actingAs($unverifiedUser);

    get('/dashboard')
        ->assertRedirect('/verify-email');
});

test('email can be verified', function () {
    $unverifiedUser = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $unverifiedUser->id, 'hash' => sha1($unverifiedUser->email)]
    );

    actingAs($unverifiedUser);

    get($verificationUrl)
        ->assertRedirect('/dashboard');

    expect($unverifiedUser->fresh()->hasVerifiedEmail())->toBeTrue();
});

// Two-Factor Authentication Tests
test('two factor authentication can be enabled', function () {
    actingAs($this->user);

    post('/user/two-factor-authentication')
        ->assertStatus(200);

    expect($this->user->fresh()->two_factor_secret)->not->toBeNull();
});

test('two factor authentication can be disabled', function () {
    actingAs($this->user);

    // Enable 2FA first
    post('/user/two-factor-authentication');

    // Then disable it
    delete('/user/two-factor-authentication')
        ->assertStatus(200);

    expect($this->user->fresh()->two_factor_secret)->toBeNull();
});

// Session Management
test('user sessions can be logged out from other devices', function () {
    actingAs($this->user);

    delete('/user/other-browser-sessions', [
        'password' => 'password',
    ])
        ->assertSessionHas('status');
});

// Middleware Tests
test('guests cannot access dashboard', function () {
    get('/dashboard')
        ->assertRedirect('/login');
});

test('guests cannot access resumes', function () {
    get('/resumes')
        ->assertRedirect('/login');
});

test('guests cannot access cover letters', function () {
    get('/cover-letters')
        ->assertRedirect('/login');
});

test('guests cannot access linkedin posts', function () {
    get('/linkedin-posts')
        ->assertRedirect('/login');
});

test('authenticated users can access dashboard', function () {
    actingAs($this->user);

    get('/dashboard')
        ->assertStatus(200);
});
