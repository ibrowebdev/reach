<?php

use App\Models\User;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create([
        'ai_credits' => 3,
        'credits_reset_date' => now()->addWeek(),
        'is_premium' => false,
    ]);
});

// Credit Display Tests
test('free user sees correct credit count', function () {
    actingAs($this->user);
    
    expect($this->user->credits_display)->toBe('3');
});

test('premium user sees infinity symbol', function () {
    $this->user->update(['is_premium' => true]);
    actingAs($this->user);
    
    expect($this->user->credits_display)->toBe('∞');
});

test('user with zero credits sees zero', function () {
    $this->user->update(['ai_credits' => 0]);
    actingAs($this->user);
    
    expect($this->user->credits_display)->toBe('0');
});

// Credit Check Tests
test('user with credits passes hasCredits check', function () {
    expect($this->user->hasCredits())->toBeTrue();
});

test('user with zero credits fails hasCredits check', function () {
    $this->user->update(['ai_credits' => 0]);
    
    expect($this->user->hasCredits())->toBeFalse();
});

test('premium user with zero credits passes hasCredits check', function () {
    $this->user->update(['is_premium' => true, 'ai_credits' => 0]);
    
    expect($this->user->hasCredits())->toBeTrue();
});

// Credit Deduction Tests
test('deductCredit reduces credits by one', function () {
    $initialCredits = $this->user->ai_credits;
    
    $this->user->deductCredit();
    
    expect($this->user->fresh()->ai_credits)->toBe($initialCredits - 1);
});

test('deductCredit does not reduce premium user credits', function () {
    $this->user->update(['is_premium' => true, 'ai_credits' => 5]);
    
    $this->user->deductCredit();
    
    expect($this->user->fresh()->ai_credits)->toBe(5);
});

test('deductCredit does not go below zero', function () {
    $this->user->update(['ai_credits' => 0]);
    
    $this->user->deductCredit();
    
    expect($this->user->fresh()->ai_credits)->toBe(0);
});

test('multiple deductions work correctly', function () {
    $this->user->update(['ai_credits' => 5]);
    
    $this->user->deductCredit();
    $this->user->deductCredit();
    $this->user->deductCredit();
    
    expect($this->user->fresh()->ai_credits)->toBe(2);
});

// Credit Reset Tests
test('credits reset when reset date has passed', function () {
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => now()->subDay(),
    ]);
    
    $this->user->resetCreditsIfNeeded();
    
    expect($this->user->fresh()->ai_credits)->toBe(3);
});

test('credits do not reset before reset date', function () {
    $this->user->update([
        'ai_credits' => 1,
        'credits_reset_date' => now()->addWeek(),
    ]);
    
    $this->user->resetCreditsIfNeeded();
    
    expect($this->user->fresh()->ai_credits)->toBe(1);
});

test('reset date is set to one week from now after reset', function () {
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => now()->subDay(),
    ]);
    
    $this->user->resetCreditsIfNeeded();
    
    $resetDate = $this->user->fresh()->credits_reset_date;
    expect($resetDate->isToday())->toBeFalse();
    expect($resetDate->isFuture())->toBeTrue();
    expect($resetDate->diffInDays(now()))->toBeGreaterThanOrEqual(6);
});

test('credits reset to 3 regardless of previous amount', function () {
    $this->user->update([
        'ai_credits' => 10,
        'credits_reset_date' => now()->subDay(),
    ]);
    
    $this->user->resetCreditsIfNeeded();
    
    expect($this->user->fresh()->ai_credits)->toBe(3);
});

test('hasCredits triggers automatic reset', function () {
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => now()->subDay(),
    ]);
    
    $hasCredits = $this->user->hasCredits();
    
    expect($hasCredits)->toBeTrue();
    expect($this->user->fresh()->ai_credits)->toBe(3);
});

test('credits_display triggers automatic reset', function () {
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => now()->subDay(),
    ]);
    
    $display = $this->user->credits_display;
    
    expect($display)->toBe('3');
    expect($this->user->fresh()->ai_credits)->toBe(3);
});

// Weekly Reset Tests
test('credits reset exactly one week after last reset', function () {
    $lastReset = now()->subWeek()->subDay();
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => $lastReset,
    ]);
    
    $this->user->resetCreditsIfNeeded();
    
    expect($this->user->fresh()->ai_credits)->toBe(3);
});

test('credits do not reset 6 days after last reset', function () {
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => now()->addDay(),
    ]);
    
    $this->user->resetCreditsIfNeeded();
    
    expect($this->user->fresh()->ai_credits)->toBe(0);
});

// Premium User Tests
test('premium user always has credits', function () {
    $this->user->update(['is_premium' => true, 'ai_credits' => 0]);
    
    expect($this->user->hasCredits())->toBeTrue();
});

test('premium status bypasses credit system', function () {
    $this->user->update(['is_premium' => true, 'ai_credits' => 0]);
    
    // Should not deduct
    $this->user->deductCredit();
    $this->user->deductCredit();
    $this->user->deductCredit();
    
    expect($this->user->fresh()->ai_credits)->toBe(0);
    expect($this->user->hasCredits())->toBeTrue();
});

// Edge Cases
test('null reset date triggers reset', function () {
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => null,
    ]);
    
    $this->user->resetCreditsIfNeeded();
    
    expect($this->user->fresh()->ai_credits)->toBe(3);
    expect($this->user->fresh()->credits_reset_date)->not->toBeNull();
});

test('new user gets initial credits', function () {
    $newUser = User::factory()->create();
    
    expect($newUser->ai_credits)->toBe(3);
});

test('credit badge shows correct value in UI', function () {
    actingAs($this->user);
    
    Livewire::test('resume-builder')
        ->assertSee('3 credits');
});

test('credit badge updates after deduction', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated content']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->call('generateSummary')
        ->assertSee('2 credits');
});

// Concurrent Request Tests
test('concurrent credit deductions are handled correctly', function () {
    $this->user->update(['ai_credits' => 3]);
    
    // Simulate concurrent deductions
    $this->user->deductCredit();
    $this->user->fresh()->deductCredit();
    $this->user->fresh()->deductCredit();
    
    expect($this->user->fresh()->ai_credits)->toBe(0);
});

// Migration Tests
test('users table has ai_credits column', function () {
    expect(Schema::hasColumn('users', 'ai_credits'))->toBeTrue();
});

test('users table has credits_reset_date column', function () {
    expect(Schema::hasColumn('users', 'credits_reset_date'))->toBeTrue();
});

test('users table has is_premium column', function () {
    expect(Schema::hasColumn('users', 'is_premium'))->toBeTrue();
});

test('ai_credits has default value of 3', function () {
    $user = User::factory()->create();
    
    expect($user->ai_credits)->toBe(3);
});

test('is_premium has default value of false', function () {
    $user = User::factory()->create();
    
    expect($user->is_premium)->toBe(false);
});
