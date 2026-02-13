<?php

use App\Models\User;
use App\Models\Resume;
use App\Models\CoverLetter;
use App\Models\LinkedinPost;
use App\Models\ShortUrl;
use function Pest\Laravel\{actingAs, get};

beforeEach(function () {
    $this->user = User::factory()->create();
});

// Dashboard Access Tests
test('authenticated user can access dashboard', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('Dashboard');
});

test('guest cannot access dashboard', function () {
    get(route('dashboard'))
        ->assertRedirect(route('login'));
});

// Dashboard Stats Tests
test('dashboard shows resume count', function () {
    actingAs($this->user);
    
    Resume::factory()->count(5)->create(['user_id' => $this->user->id]);
    
    get(route('dashboard'))
        ->assertSee('5');
});

test('dashboard shows cover letter count', function () {
    actingAs($this->user);
    
    CoverLetter::factory()->count(3)->create(['user_id' => $this->user->id]);
    
    get(route('dashboard'))
        ->assertSee('3');
});

test('dashboard shows linkedin post count', function () {
    actingAs($this->user);
    
    LinkedinPost::factory()->count(7)->create(['user_id' => $this->user->id]);
    
    get(route('dashboard'))
        ->assertSee('7');
});

test('dashboard shows short url count', function () {
    actingAs($this->user);
    
    ShortUrl::factory()->count(4)->create(['user_id' => $this->user->id]);
    
    get(route('dashboard'))
        ->assertSee('4');
});

test('dashboard shows zero when no content', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('0');
});

// Credit Display Tests
test('dashboard shows user credit count', function () {
    $this->user->update(['ai_credits' => 3]);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('3 credits');
});

test('dashboard shows infinity for premium users', function () {
    $this->user->update(['is_premium' => true]);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('∞');
});

test('dashboard shows credit reset date', function () {
    $this->user->update(['credits_reset_date' => now()->addWeek()]);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Resets');
});

// Recent Activity Tests
test('dashboard shows recent resumes', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Recent Resume',
    ]);
    
    get(route('dashboard'))
        ->assertSee('Recent Resume');
});

test('dashboard shows recent cover letters', function () {
    actingAs($this->user);
    
    $coverLetter = CoverLetter::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Recent Cover Letter',
    ]);
    
    get(route('dashboard'))
        ->assertSee('Recent Cover Letter');
});

test('dashboard shows recent linkedin posts', function () {
    actingAs($this->user);
    
    $post = LinkedinPost::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Recent Post',
    ]);
    
    get(route('dashboard'))
        ->assertSee('Recent Post');
});

test('dashboard limits recent items to 5', function () {
    actingAs($this->user);
    
    Resume::factory()->count(10)->create(['user_id' => $this->user->id]);
    
    $response = get(route('dashboard'));
    
    // Should only show 5 most recent
    expect(substr_count($response->content(), 'resume-item'))->toBeLessThanOrEqual(5);
});

// User Info Tests
test('dashboard shows user name', function () {
    $this->user->update(['name' => 'John Doe']);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('John Doe');
});

test('dashboard shows welcome message', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Welcome');
});

// Quick Actions Tests
test('dashboard has create resume button', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Create Resume')
        ->assertSee(route('resumes.create'));
});

test('dashboard has create cover letter button', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Create Cover Letter')
        ->assertSee(route('cover-letters.create'));
});

test('dashboard has create linkedin post button', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Create Post')
        ->assertSee(route('linkedin-posts.create'));
});

test('dashboard has create short url button', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Shorten URL')
        ->assertSee(route('short-urls.create'));
});

// Empty State Tests
test('dashboard shows empty state when no resumes', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('No resumes yet');
});

test('dashboard shows empty state when no cover letters', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('No cover letters yet');
});

test('dashboard shows empty state when no linkedin posts', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('No posts yet');
});

// Navigation Tests
test('dashboard has navigation to all sections', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee(route('resumes.index'))
        ->assertSee(route('cover-letters.index'))
        ->assertSee(route('linkedin-posts.index'))
        ->assertSee(route('short-urls.index'));
});

// Profile Link Tests
test('dashboard has link to profile', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Profile');
});

test('dashboard has logout button', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Logout');
});

// Dark Mode Tests
test('dashboard has dark mode toggle', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('dark-mode-toggle');
});

// Mobile Responsive Tests
test('dashboard is mobile responsive', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('responsive')
        ->assertStatus(200);
});

// Performance Tests
test('dashboard loads efficiently', function () {
    actingAs($this->user);
    
    // Create some data
    Resume::factory()->count(5)->create(['user_id' => $this->user->id]);
    CoverLetter::factory()->count(5)->create(['user_id' => $this->user->id]);
    LinkedinPost::factory()->count(5)->create(['user_id' => $this->user->id]);
    
    $start = microtime(true);
    get(route('dashboard'));
    $end = microtime(true);
    
    $loadTime = $end - $start;
    
    // Should load in less than 1 second
    expect($loadTime)->toBeLessThan(1.0);
});

// Analytics Tests
test('dashboard shows total ai generations', function () {
    actingAs($this->user);
    
    $this->user->update(['ai_credits' => 0]); // Used 3 credits
    
    get(route('dashboard'))
        ->assertSee('AI Generations');
});

test('dashboard shows account creation date', function () {
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Member since');
});

// Upgrade Prompt Tests
test('free user sees upgrade prompt', function () {
    $this->user->update(['is_premium' => false]);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('Upgrade to Premium');
});

test('premium user does not see upgrade prompt', function () {
    $this->user->update(['is_premium' => true]);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertDontSee('Upgrade to Premium');
});

// Low Credits Warning Tests
test('dashboard shows warning when credits are low', function () {
    $this->user->update(['ai_credits' => 0, 'is_premium' => false]);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertSee('out of credits');
});

test('dashboard does not show warning when user has credits', function () {
    $this->user->update(['ai_credits' => 3]);
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertDontSee('out of credits');
});

// Recent Activity Timestamps
test('dashboard shows when items were created', function () {
    actingAs($this->user);
    
    Resume::factory()->create([
        'user_id' => $this->user->id,
        'created_at' => now()->subHours(2),
    ]);
    
    get(route('dashboard'))
        ->assertSee('2 hours ago');
});

// User Only Sees Their Own Data
test('dashboard only shows users own content', function () {
    $otherUser = User::factory()->create();
    
    Resume::factory()->create([
        'user_id' => $otherUser->id,
        'title' => 'Other User Resume',
    ]);
    
    actingAs($this->user);
    
    get(route('dashboard'))
        ->assertDontSee('Other User Resume');
});