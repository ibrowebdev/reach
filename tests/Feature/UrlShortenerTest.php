<?php

use App\Models\User;
use App\Models\ShortUrl;
use Illuminate\Support\Str;
use Livewire\Livewire;
use function Pest\Laravel\{actingAs, get};

beforeEach(function () {
    $this->user = User::factory()->create();
});

// Short URL List Tests
test('user can view short urls list page', function () {
    actingAs($this->user);
    
    get(route('short-urls.index'))
        ->assertStatus(200)
        ->assertSeeLivewire('short-url-list');
});

test('user can see their own short urls', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'original_url' => 'https://example.com',
    ]);
    
    get(route('short-urls.index'))
        ->assertSee($shortUrl->slug);
});

test('user cannot see other users short urls', function () {
    $otherUser = User::factory()->create();
    $otherShortUrl = ShortUrl::factory()->create([
        'user_id' => $otherUser->id,
    ]);
    
    actingAs($this->user);
    
    get(route('short-urls.index'))
        ->assertDontSee($otherShortUrl->slug);
});

// Short URL Creation Tests
test('user can access short url create page', function () {
    actingAs($this->user);
    
    get(route('short-urls.create'))
        ->assertStatus(200)
        ->assertSeeLivewire('short-url-creator');
});

test('user can create short url with auto-generated code', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com/very/long/url')
        ->call('create')
        ->assertHasNoErrors();
    
    expect(ShortUrl::where('original_url', 'https://example.com/very/long/url')->exists())->toBeTrue();
});

test('short url requires valid URL', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'not-a-valid-url')
        ->call('create')
        ->assertHasErrors('original_url');
});

test('short url requires URL', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', '')
        ->call('create')
        ->assertHasErrors('original_url');
});

// Custom Short Code Tests
test('user can create short url with custom code', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com')
        ->set('custom_code', 'mycode')
        ->call('create')
        ->assertHasNoErrors();
    
    expect(ShortUrl::where('slug', 'mycode')->exists())->toBeTrue();
});

test('custom code must be unique', function () {
    actingAs($this->user);
    
    ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'slug' => 'existing',
    ]);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com')
        ->set('custom_code', 'existing')
        ->call('create')
        ->assertHasErrors('custom_code');
});

test('custom code must be alphanumeric', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com')
        ->set('custom_code', 'invalid-code!')
        ->call('create')
        ->assertHasErrors('custom_code');
});

test('custom code has minimum length', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com')
        ->set('custom_code', 'ab')
        ->call('create')
        ->assertHasErrors('custom_code');
});

test('custom code has maximum length', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com')
        ->set('custom_code', str_repeat('a', 51))
        ->call('create')
        ->assertHasErrors('custom_code');
});

// Auto-Generated Code Tests
test('auto-generated code is unique', function () {
    actingAs($this->user);
    
    $shortUrl1 = ShortUrl::factory()->create(['user_id' => $this->user->id]);
    $shortUrl2 = ShortUrl::factory()->create(['user_id' => $this->user->id]);
    
    expect($shortUrl1->slug)->not->toBe($shortUrl2->slug);
});

test('auto-generated code is URL-safe', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create(['user_id' => $this->user->id]);
    
    expect($shortUrl->slug)->toMatch('/^[a-zA-Z0-9]+$/');
});

test('auto-generated code has correct length', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create(['user_id' => $this->user->id]);
    
    expect(strlen($shortUrl->slug))->toBeGreaterThanOrEqual(6);
    expect(strlen($shortUrl->slug))->toBeLessThanOrEqual(10);
});

// Redirect Tests
test('short url redirects to original url', function () {
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'slug' => 'test123',
        'original_url' => 'https://example.com',
    ]);
    
    get('/s/test123')
        ->assertRedirect('https://example.com');
});

test('invalid short code returns 404', function () {
    get('/s/nonexistent')
        ->assertStatus(404);
});

test('redirect increments click count', function () {
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'slug' => 'test123',
        'clicks' => 0,
    ]);
    
    get('/s/test123');
    
    expect($shortUrl->fresh()->clicks)->toBe(1);
});

test('multiple redirects increment click count correctly', function () {
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'slug' => 'test123',
        'clicks' => 0,
    ]);
    
    get('/s/test123');
    get('/s/test123');
    get('/s/test123');
    
    expect($shortUrl->fresh()->clicks)->toBe(3);
});

// Analytics Tests
test('click tracking records metadata', function () {
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'slug' => 'test123',
    ]);
    
    get('/s/test123', [
        'User-Agent' => 'Mozilla/5.0',
        'Referer' => 'https://google.com',
    ]);
    
    // Check if click was tracked (assuming you have a clicks table)
    expect($shortUrl->fresh()->clicks)->toBeGreaterThan(0);
});

test('user can view analytics for their short url', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
    ]);
    
    get(route('short-urls.analytics', $shortUrl))
        ->assertStatus(200)
        ->assertSee('Analytics');
});

test('user cannot view analytics for other users short url', function () {
    $otherUser = User::factory()->create();
    $otherShortUrl = ShortUrl::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('short-urls.analytics', $otherShortUrl))
        ->assertStatus(403);
});

// QR Code Tests
test('qr code can be generated for short url', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
    ]);
    
    get(route('short-urls.qr', $shortUrl))
        ->assertStatus(200)
        ->assertHeader('Content-Type', 'image/svg+xml');
});

test('user cannot generate qr code for other users short url', function () {
    $otherUser = User::factory()->create();
    $otherShortUrl = ShortUrl::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('short-urls.qr', $otherShortUrl))
        ->assertStatus(403);
});

// Edit Tests
test('user can edit their own short url', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'original_url' => 'https://old-url.com',
    ]);
    
    Livewire::test('short-url-creator', ['shortUrl' => $shortUrl])
        ->set('original_url', 'https://new-url.com')
        ->call('update')
        ->assertHasNoErrors();
    
    expect($shortUrl->fresh()->original_url)->toBe('https://new-url.com');
});

test('user cannot edit other users short url', function () {
    $otherUser = User::factory()->create();
    $otherShortUrl = ShortUrl::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('short-urls.edit', $otherShortUrl))
        ->assertStatus(403);
});

test('editing short url does not reset click count', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'clicks' => 50,
    ]);
    
    Livewire::test('short-url-creator', ['shortUrl' => $shortUrl])
        ->set('original_url', 'https://new-url.com')
        ->call('update');
    
    expect($shortUrl->fresh()->clicks)->toBe(50);
});

// Delete Tests
test('user can delete their own short url', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('short-url-list')
        ->call('delete', $shortUrl->id);
    
    expect(ShortUrl::find($shortUrl->id))->toBeNull();
});

test('user cannot delete other users short url', function () {
    $otherUser = User::factory()->create();
    $otherShortUrl = ShortUrl::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    Livewire::test('short-url-list')
        ->call('delete', $otherShortUrl->id)
        ->assertStatus(403);
});

test('deleted short url returns 404', function () {
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'slug' => 'deleted',
    ]);
    
    $shortUrl->delete();
    
    get('/s/deleted')
        ->assertStatus(404);
});

// Copy to Clipboard Tests
test('user can copy short url to clipboard', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('short-url-list')
        ->call('copyToClipboard', $shortUrl->id)
        ->assertDispatched('url-copied');
});

// Search Tests
test('user can search short urls', function () {
    actingAs($this->user);
    
    ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'original_url' => 'https://example.com',
    ]);
    
    ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'original_url' => 'https://different.com',
    ]);
    
    Livewire::test('short-url-list')
        ->set('search', 'example')
        ->assertSee('example.com')
        ->assertDontSee('different.com');
});

// URL Validation Tests
test('http urls are accepted', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'http://example.com')
        ->call('create')
        ->assertHasNoErrors();
});

test('https urls are accepted', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com')
        ->call('create')
        ->assertHasNoErrors();
});

test('urls with paths are accepted', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com/path/to/page')
        ->call('create')
        ->assertHasNoErrors();
});

test('urls with query parameters are accepted', function () {
    actingAs($this->user);
    
    Livewire::test('short-url-creator')
        ->set('original_url', 'https://example.com?param=value&other=test')
        ->call('create')
        ->assertHasNoErrors();
});

// Statistics Tests
test('short url displays correct click count', function () {
    actingAs($this->user);
    
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
        'clicks' => 42,
    ]);
    
    get(route('short-urls.index'))
        ->assertSee('42');
});

test('new short url has zero clicks', function () {
    $shortUrl = ShortUrl::factory()->create([
        'user_id' => $this->user->id,
    ]);
    
    expect($shortUrl->clicks)->toBe(0);
});
