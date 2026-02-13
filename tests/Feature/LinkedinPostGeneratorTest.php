<?php

use App\Models\User;
use App\Models\LinkedinPost;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use function Pest\Laravel\{actingAs, get};

beforeEach(function () {
    $this->user = User::factory()->create([
        'ai_credits' => 3,
        'is_premium' => false,
    ]);
});

// LinkedIn Post List Tests
test('user can view linkedin posts list page', function () {
    actingAs($this->user);
    
    get(route('linkedin-posts.index'))
        ->assertStatus(200)
        ->assertSeeLivewire('linkedin-post-list');
});

test('user can see their own linkedin posts', function () {
    actingAs($this->user);
    
    $post = LinkedinPost::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'My LinkedIn Post',
    ]);
    
    get(route('linkedin-posts.index'))
        ->assertSee('My LinkedIn Post');
});

test('user cannot see other users linkedin posts', function () {
    $otherUser = User::factory()->create();
    $otherPost = LinkedinPost::factory()->create([
        'user_id' => $otherUser->id,
        'title' => 'Other Post',
    ]);
    
    actingAs($this->user);
    
    get(route('linkedin-posts.index'))
        ->assertDontSee('Other Post');
});

// LinkedIn Post Creation Tests
test('user can access linkedin post create page', function () {
    actingAs($this->user);
    
    get(route('linkedin-posts.create'))
        ->assertStatus(200)
        ->assertSeeLivewire('linkedin-post-generator');
});

test('user can create linkedin post manually', function () {
    actingAs($this->user);
    
    Livewire::test('linkedin-post-generator')
        ->set('title', 'My Achievement Post')
        ->set('content', 'Excited to share that I just completed...')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('linkedin-posts.index'));
    
    expect(LinkedinPost::where('title', 'My Achievement Post')->exists())->toBeTrue();
});

test('linkedin post requires topic for AI generation', function () {
    actingAs($this->user);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', '')
        ->call('generate')
        ->assertHasErrors('topic');
});

test('topic must be at least 10 characters', function () {
    actingAs($this->user);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'Short')
        ->call('generate')
        ->assertHasErrors('topic');
});

// AI Generation Tests
test('user can generate linkedin post with AI', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [[
                        'text' => "Excited to share my latest project!\n\nBuilt an amazing app using Laravel.\n\n#Laravel #WebDevelopment #BuildInPublic"
                    ]]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'I just completed a project using Laravel')
        ->set('tone', 'professional')
        ->set('audience', 'developers')
        ->call('generate')
        ->assertSet('generatedPost', "Excited to share my latest project!\n\nBuilt an amazing app using Laravel.\n\n#Laravel #WebDevelopment #BuildInPublic");
});

test('AI linkedin post generation deducts one credit', function () {
    actingAs($this->user);
    
    $initialCredits = $this->user->ai_credits;
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated post content']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'My latest achievement in software development')
        ->call('generate');
    
    expect($this->user->fresh()->ai_credits)->toBe($initialCredits - 1);
});

test('AI generation fails when user has no credits', function () {
    $this->user->update(['ai_credits' => 0]);
    actingAs($this->user);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'My latest achievement')
        ->call('generate')
        ->assertHasErrors('topic');
});

test('premium users can generate AI posts without credit deduction', function () {
    $this->user->update(['is_premium' => true, 'ai_credits' => 0]);
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated post']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'My achievement')
        ->call('generate')
        ->assertHasNoErrors();
    
    expect($this->user->fresh()->ai_credits)->toBe(0);
});

// Tone Tests
test('user can select different tones', function () {
    actingAs($this->user);
    
    $tones = ['professional', 'casual', 'inspirational', 'educational', 'humorous', 'thought-provoking', 'auto'];
    
    foreach ($tones as $tone) {
        Livewire::test('linkedin-post-generator')
            ->set('tone', $tone)
            ->assertSet('tone', $tone);
    }
});

test('tone must be valid option', function () {
    actingAs($this->user);
    
    Livewire::test('linkedin-post-generator')
        ->set('tone', 'invalid-tone')
        ->call('generate')
        ->assertHasErrors('tone');
});

// Audience Tests
test('user can select different audiences', function () {
    actingAs($this->user);
    
    $audiences = ['recruiters', 'entrepreneurs', 'developers', 'marketers', 'executives', 'students', 'general'];
    
    foreach ($audiences as $audience) {
        Livewire::test('linkedin-post-generator')
            ->set('audience', $audience)
            ->assertSet('audience', $audience);
    }
});

test('audience must be valid option', function () {
    actingAs($this->user);
    
    Livewire::test('linkedin-post-generator')
        ->set('audience', 'invalid-audience')
        ->call('generate')
        ->assertHasErrors('audience');
});

// Different Tone Generation Tests
test('professional tone generates appropriate content', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Professional post content']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'Career milestone')
        ->set('tone', 'professional')
        ->call('generate');
    
    Http::assertSent(function ($request) {
        return str_contains($request->body(), 'professional');
    });
});

test('casual tone generates appropriate content', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Casual post content']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'Weekend project')
        ->set('tone', 'casual')
        ->call('generate');
    
    Http::assertSent(function ($request) {
        return str_contains($request->body(), 'casual');
    });
});

// Copy to Clipboard Tests
test('user can copy generated post to clipboard', function () {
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
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'My achievement')
        ->call('generate')
        ->call('copyToClipboard')
        ->assertDispatched('post-copied');
});

// Save Post Tests
test('user can save generated post', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated post content']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'My achievement')
        ->call('generate')
        ->set('title', 'My Saved Post')
        ->call('save')
        ->assertHasNoErrors();
    
    expect(LinkedinPost::where('title', 'My Saved Post')->exists())->toBeTrue();
});

test('saving post requires title', function () {
    actingAs($this->user);
    
    Livewire::test('linkedin-post-generator')
        ->set('generatedPost', 'Some content')
        ->set('title', '')
        ->call('save')
        ->assertHasErrors('title');
});

// Edit Tests
test('user can edit their own linkedin post', function () {
    actingAs($this->user);
    
    $post = LinkedinPost::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Old Title',
    ]);
    
    get(route('linkedin-posts.edit', $post))
        ->assertStatus(200)
        ->assertSeeLivewire('linkedin-post-generator');
});

test('user cannot edit other users linkedin post', function () {
    $otherUser = User::factory()->create();
    $otherPost = LinkedinPost::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('linkedin-posts.edit', $otherPost))
        ->assertStatus(403);
});

// Delete Tests
test('user can delete their own linkedin post', function () {
    actingAs($this->user);
    
    $post = LinkedinPost::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('linkedin-post-list')
        ->call('delete', $post->id);
    
    expect(LinkedinPost::find($post->id))->toBeNull();
});

test('user cannot delete other users linkedin post', function () {
    $otherUser = User::factory()->create();
    $otherPost = LinkedinPost::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    Livewire::test('linkedin-post-list')
        ->call('delete', $otherPost->id)
        ->assertStatus(403);
});

// Hashtag Tests
test('generated post includes hashtags', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [[
                        'text' => "Great content here\n\n#Laravel #PHP #WebDevelopment"
                    ]]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'Laravel development')
        ->call('generate');
    
    Http::assertSent(function ($request) {
        return str_contains($request->body(), 'hashtags') || str_contains($request->body(), '3-5 relevant');
    });
});

// Character Count Tests
test('generated post is within character limits', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => str_repeat('a', 250)]]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('linkedin-post-generator')
        ->set('topic', 'My achievement')
        ->call('generate');
    
    Http::assertSent(function ($request) {
        return str_contains($request->body(), '150-300 words') || str_contains($request->body(), 'concise');
    });
});

// Search Tests
test('user can search linkedin posts', function () {
    actingAs($this->user);
    
    LinkedinPost::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Laravel Achievement',
    ]);
    
    LinkedinPost::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'React Project',
    ]);
    
    Livewire::test('linkedin-post-list')
        ->set('search', 'Laravel')
        ->assertSee('Laravel Achievement')
        ->assertDontSee('React Project');
});

// View Post Tests
test('user can view their saved post', function () {
    actingAs($this->user);
    
    $post = LinkedinPost::factory()->create([
        'user_id' => $this->user->id,
        'content' => 'My post content',
    ]);
    
    get(route('linkedin-posts.show', $post))
        ->assertStatus(200)
        ->assertSee('My post content');
});

test('user cannot view other users post', function () {
    $otherUser = User::factory()->create();
    $otherPost = LinkedinPost::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('linkedin-posts.show', $otherPost))
        ->assertStatus(403);
});
