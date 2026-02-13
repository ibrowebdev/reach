<?php

use App\Models\User;
use function Pest\Laravel\{actingAs, get, post, put, delete};

beforeEach(function () {
    $this->user = User::factory()->create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);
});

// Profile View Tests
test('user can view their profile', function () {
    actingAs($this->user);
    
    get(route('profile.show'))
        ->assertStatus(200)
        ->assertSee('John Doe')
        ->assertSee('john@example.com');
});

test('guest cannot view profile', function () {
    get(route('profile.show'))
        ->assertRedirect(route('login'));
});

// Profile Update Tests
test('user can update their name', function () {
    actingAs($this->user);
    
    put(route('profile.update'), [
        'name' => 'Jane Smith',
        'email' => 'john@example.com',
    ])
        ->assertSessionHasNoErrors();
    
    expect($this->user->fresh()->name)->toBe('Jane Smith');
});

test('user can update their email', function () {
    actingAs($this->user);
    
    put(route('profile.update'), [
        'name' => 'John Doe',
        'email' => 'newemail@example.com',
    ])
        ->assertSessionHasNoErrors();
    
    expect($this->user->fresh()->email)->toBe('newemail@example.com');
});

test('profile update requires name', function () {
    actingAs($this->user);
    
    put(route('profile.update'), [
        'name' => '',
        'email' => 'john@example.com',
    ])
        ->assertSessionHasErrors('name');
});

test('profile update requires valid email', function () {
    actingAs($this->user);
    
    put(route('profile.update'), [
        'name' => 'John Doe',
        'email' => 'invalid-email',
    ])
        ->assertSessionHasErrors('email');
});

test('email must be unique', function () {
    User::factory()->create(['email' => 'taken@example.com']);
    
    actingAs($this->user);
    
    put(route('profile.update'), [
        'name' => 'John Doe',
        'email' => 'taken@example.com',
    ])
        ->assertSessionHasErrors('email');
});

test('user can keep their own email', function () {
    actingAs($this->user);
    
    put(route('profile.update'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ])
        ->assertSessionHasNoErrors();
});

// Password Update Tests
test('user can update their password', function () {
    actingAs($this->user);
    
    put(route('password.update'), [
        'current_password' => 'password',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])
        ->assertSessionHasNoErrors();
    
    expect(Hash::check('NewPassword123!', $this->user->fresh()->password))->toBeTrue();
});

test('password update requires current password', function () {
    actingAs($this->user);
    
    put(route('password.update'), [
        'current_password' => '',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])
        ->assertSessionHasErrors('current_password');
});

test('password update requires correct current password', function () {
    actingAs($this->user);
    
    put(route('password.update'), [
        'current_password' => 'wrong-password',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])
        ->assertSessionHasErrors('current_password');
});

test('password update requires confirmation', function () {
    actingAs($this->user);
    
    put(route('password.update'), [
        'current_password' => 'password',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'DifferentPassword',
    ])
        ->assertSessionHasErrors('password');
});

test('new password must meet requirements', function () {
    actingAs($this->user);
    
    put(route('password.update'), [
        'current_password' => 'password',
        'password' => 'short',
        'password_confirmation' => 'short',
    ])
        ->assertSessionHasErrors('password');
});

// Account Deletion Tests
test('user can delete their account', function () {
    actingAs($this->user);
    
    delete(route('profile.destroy'), [
        'password' => 'password',
    ])
        ->assertRedirect('/');
    
    expect(User::find($this->user->id))->toBeNull();
});

test('account deletion requires password', function () {
    actingAs($this->user);
    
    delete(route('profile.destroy'), [
        'password' => '',
    ])
        ->assertSessionHasErrors('password');
});

test('account deletion requires correct password', function () {
    actingAs($this->user);
    
    delete(route('profile.destroy'), [
        'password' => 'wrong-password',
    ])
        ->assertSessionHasErrors('password');
});

test('deleting account cascades to user data', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    $coverLetter = CoverLetter::factory()->create(['user_id' => $this->user->id]);
    
    delete(route('profile.destroy'), [
        'password' => 'password',
    ]);
    
    expect(Resume::find($resume->id))->toBeNull();
    expect(CoverLetter::find($coverLetter->id))->toBeNull();
});

// Two-Factor Authentication Tests
test('user can enable two factor authentication', function () {
    actingAs($this->user);
    
    post(route('two-factor.enable'))
        ->assertStatus(200);
    
    expect($this->user->fresh()->two_factor_secret)->not->toBeNull();
});

test('user can view two factor qr code', function () {
    actingAs($this->user);
    
    post(route('two-factor.enable'));
    
    get(route('two-factor.qr-code'))
        ->assertStatus(200);
});

test('user can view recovery codes', function () {
    actingAs($this->user);
    
    post(route('two-factor.enable'));
    
    get(route('two-factor.recovery-codes'))
        ->assertStatus(200)
        ->assertJsonStructure(['recovery_codes']);
});

test('user can regenerate recovery codes', function () {
    actingAs($this->user);
    
    post(route('two-factor.enable'));
    $oldCodes = $this->user->fresh()->two_factor_recovery_codes;
    
    post(route('two-factor.recovery-codes'));
    $newCodes = $this->user->fresh()->two_factor_recovery_codes;
    
    expect($oldCodes)->not->toBe($newCodes);
});

test('user can disable two factor authentication', function () {
    actingAs($this->user);
    
    post(route('two-factor.enable'));
    
    delete(route('two-factor.disable'))
        ->assertStatus(200);
    
    expect($this->user->fresh()->two_factor_secret)->toBeNull();
});

// Browser Sessions Tests
test('user can view active browser sessions', function () {
    actingAs($this->user);
    
    get(route('profile.show'))
        ->assertSee('Browser Sessions');
});

test('user can logout other browser sessions', function () {
    actingAs($this->user);
    
    delete(route('other-browser-sessions.destroy'), [
        'password' => 'password',
    ])
        ->assertSessionHas('status');
});

test('logout other sessions requires password', function () {
    actingAs($this->user);
    
    delete(route('other-browser-sessions.destroy'), [
        'password' => '',
    ])
        ->assertSessionHasErrors('password');
});

// Profile Photo Tests (if implemented)
test('user can upload profile photo', function () {
    actingAs($this->user);
    
    $file = UploadedFile::fake()->image('avatar.jpg');
    
    post(route('profile.photo'), [
        'photo' => $file,
    ])
        ->assertSessionHasNoErrors();
});

test('profile photo must be an image', function () {
    actingAs($this->user);
    
    $file = UploadedFile::fake()->create('document.pdf');
    
    post(route('profile.photo'), [
        'photo' => $file,
    ])
        ->assertSessionHasErrors('photo');
});

test('user can delete profile photo', function () {
    actingAs($this->user);
    
    delete(route('profile.photo'))
        ->assertSessionHasNoErrors();
});

// Premium Status Tests
test('profile shows premium badge for premium users', function () {
    $this->user->update(['is_premium' => true]);
    actingAs($this->user);
    
    get(route('profile.show'))
        ->assertSee('Premium');
});

test('profile shows upgrade button for free users', function () {
    $this->user->update(['is_premium' => false]);
    actingAs($this->user);
    
    get(route('profile.show'))
        ->assertSee('Upgrade');
});

// Account Information Tests
test('profile shows account creation date', function () {
    actingAs($this->user);
    
    get(route('profile.show'))
        ->assertSee('Member since');
});

test('profile shows total ai credits used', function () {
    actingAs($this->user);
    
    get(route('profile.show'))
        ->assertSee('AI Credits');
});

test('profile shows current credit balance', function () {
    $this->user->update(['ai_credits' => 3]);
    actingAs($this->user);
    
    get(route('profile.show'))
        ->assertSee('3 credits remaining');
});

// Notification Preferences Tests
test('user can update notification preferences', function () {
    actingAs($this->user);
    
    put(route('profile.notifications'), [
        'email_notifications' => true,
        'credit_reset_notifications' => true,
    ])
        ->assertSessionHasNoErrors();
});

test('user can disable email notifications', function () {
    actingAs($this->user);
    
    put(route('profile.notifications'), [
        'email_notifications' => false,
    ])
        ->assertSessionHasNoErrors();
});

// Privacy Settings Tests
test('user can update privacy settings', function () {
    actingAs($this->user);
    
    put(route('profile.privacy'), [
        'profile_visibility' => 'private',
    ])
        ->assertSessionHasNoErrors();
});

// API Token Tests (if implemented)
test('user can generate api token', function () {
    actingAs($this->user);
    
    post(route('api-tokens.create'), [
        'name' => 'My API Token',
    ])
        ->assertSessionHasNoErrors();
});

test('user can delete api token', function () {
    actingAs($this->user);
    
    $token = $this->user->createToken('Test Token');
    
    delete(route('api-tokens.destroy', $token->accessToken->id))
        ->assertSessionHasNoErrors();
});
