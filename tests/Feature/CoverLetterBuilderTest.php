<?php

use App\Models\User;
use App\Models\Resume;
use App\Models\CoverLetter;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use function Pest\Laravel\{actingAs, get};

beforeEach(function () {
    $this->user = User::factory()->create([
        'ai_credits' => 3,
        'is_premium' => false,
    ]);
});

// Cover Letter List Tests
test('user can view cover letter list page', function () {
    actingAs($this->user);
    
    get(route('cover-letters.index'))
        ->assertStatus(200)
        ->assertSeeLivewire('cover-letter-list');
});

test('user can see their own cover letters', function () {
    actingAs($this->user);
    
    $coverLetter = CoverLetter::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'My Cover Letter',
    ]);
    
    get(route('cover-letters.index'))
        ->assertSee('My Cover Letter');
});

test('user cannot see other users cover letters', function () {
    $otherUser = User::factory()->create();
    $otherCoverLetter = CoverLetter::factory()->create([
        'user_id' => $otherUser->id,
        'title' => 'Other Cover Letter',
    ]);
    
    actingAs($this->user);
    
    get(route('cover-letters.index'))
        ->assertDontSee('Other Cover Letter');
});

// Cover Letter Creation Tests
test('user can access cover letter create page', function () {
    actingAs($this->user);
    
    get(route('cover-letters.create'))
        ->assertStatus(200)
        ->assertSeeLivewire('cover-letter-builder');
});

test('user can create cover letter with basic information', function () {
    actingAs($this->user);
    
    Livewire::test('cover-letter-builder')
        ->set('title', 'Application for Senior Developer')
        ->set('company_name', 'Google')
        ->set('position', 'Senior Software Engineer')
        ->set('hiring_manager', 'Jane Smith')
        ->set('content', 'Dear Jane Smith, I am writing to apply...')
        ->call('save', false)
        ->assertHasNoErrors()
        ->assertRedirect(route('cover-letters.index'));
    
    expect(CoverLetter::where('title', 'Application for Senior Developer')->exists())->toBeTrue();
});

test('cover letter creation requires title', function () {
    actingAs($this->user);
    
    Livewire::test('cover-letter-builder')
        ->set('title', '')
        ->set('company_name', 'Google')
        ->call('save', false)
        ->assertHasErrors('title');
});

test('cover letter creation requires company name', function () {
    actingAs($this->user);
    
    Livewire::test('cover-letter-builder')
        ->set('title', 'Application')
        ->set('company_name', '')
        ->call('save', false)
        ->assertHasErrors('company_name');
});

test('cover letter creation requires position', function () {
    actingAs($this->user);
    
    Livewire::test('cover-letter-builder')
        ->set('title', 'Application')
        ->set('company_name', 'Google')
        ->set('position', '')
        ->call('save', false)
        ->assertHasErrors('position');
});

// AI Generation Tests
test('user can generate cover letter with AI', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Dear Hiring Manager, I am excited to apply for the position...']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('cover-letter-builder')
        ->set('company_name', 'Google')
        ->set('position', 'Software Engineer')
        ->call('generateWithAI')
        ->assertSet('content', 'Dear Hiring Manager, I am excited to apply for the position...');
});

test('AI cover letter generation deducts one credit', function () {
    actingAs($this->user);
    
    $initialCredits = $this->user->ai_credits;
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated cover letter content']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('cover-letter-builder')
        ->set('company_name', 'Google')
        ->set('position', 'Software Engineer')
        ->call('generateWithAI');
    
    expect($this->user->fresh()->ai_credits)->toBe($initialCredits - 1);
});

test('AI generation fails when user has no credits', function () {
    $this->user->update(['ai_credits' => 0]);
    actingAs($this->user);
    
    Livewire::test('cover-letter-builder')
        ->set('company_name', 'Google')
        ->set('position', 'Software Engineer')
        ->call('generateWithAI')
        ->assertHasErrors('content');
});

test('premium users can generate AI cover letters without credit deduction', function () {
    $this->user->update(['is_premium' => true, 'ai_credits' => 0]);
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
    
    Livewire::test('cover-letter-builder')
        ->set('company_name', 'Google')
        ->set('position', 'Software Engineer')
        ->call('generateWithAI')
        ->assertHasNoErrors();
    
    expect($this->user->fresh()->ai_credits)->toBe(0);
});

// Context-Aware Generation Tests
test('AI uses resume data when resume is linked', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Senior Developer',
        'professional_summary' => 'Experienced developer with 10 years',
    ]);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated with context']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('cover-letter-builder')
        ->set('resume_id', $resume->id)
        ->set('company_name', 'Google')
        ->set('position', 'Software Engineer')
        ->call('generateWithAI');
    
    // Verify the API was called with context
    Http::assertSent(function ($request) {
        return str_contains($request->body(), 'Experienced developer with 10 years');
    });
});

// Cover Letter Edit Tests
test('user can edit their own cover letter', function () {
    actingAs($this->user);
    
    $coverLetter = CoverLetter::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Old Title',
    ]);
    
    get(route('cover-letters.edit', $coverLetter))
        ->assertStatus(200)
        ->assertSeeLivewire('cover-letter-builder');
});

test('user cannot edit other users cover letter', function () {
    $otherUser = User::factory()->create();
    $otherCoverLetter = CoverLetter::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('cover-letters.edit', $otherCoverLetter))
        ->assertStatus(403);
});

test('user can update cover letter', function () {
    actingAs($this->user);
    
    $coverLetter = CoverLetter::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Old Title',
    ]);
    
    Livewire::test('cover-letter-builder', ['coverLetter' => $coverLetter])
        ->set('title', 'New Title')
        ->call('save', false)
        ->assertHasNoErrors();
    
    expect($coverLetter->fresh()->title)->toBe('New Title');
});

// Cover Letter Delete Tests
test('user can delete their own cover letter', function () {
    actingAs($this->user);
    
    $coverLetter = CoverLetter::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('cover-letter-list')
        ->call('deleteCoverLetter', $coverLetter->id);
    
    expect(CoverLetter::find($coverLetter->id))->toBeNull();
});

test('user cannot delete other users cover letter', function () {
    $otherUser = User::factory()->create();
    $otherCoverLetter = CoverLetter::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    Livewire::test('cover-letter-list')
        ->call('deleteCoverLetter', $otherCoverLetter->id)
        ->assertStatus(403);
});

// PDF Export Tests
// PDF Export Tests - Feature not available yet

// Template Tests
test('user can select different templates', function () {
    actingAs($this->user);
    
    Livewire::test('cover-letter-builder')
        ->set('template', 'professional')
        ->assertSet('template', 'professional')
        ->set('template', 'modern')
        ->assertSet('template', 'modern')
        ->set('template', 'creative')
        ->assertSet('template', 'creative');
});

// Resume Linking Tests
test('user can link cover letter to resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('cover-letter-builder')
        ->set('resume_id', $resume->id)
        ->set('title', 'Application')
        ->set('company_name', 'Google')
        ->set('position', 'Developer')
        ->set('content', 'Content here')
        ->call('save', false)
        ->assertHasNoErrors();
    
    $coverLetter = CoverLetter::where('title', 'Application')->first();
    expect($coverLetter->resume_id)->toBe($resume->id);
});

test('user can only link their own resumes', function () {
    $otherUser = User::factory()->create();
    $otherResume = Resume::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    Livewire::test('cover-letter-builder')
        ->set('resume_id', $otherResume->id)
        ->call('save', false)
        ->assertHasErrors('resume_id');
});

// Duplication Tests
test('user can duplicate their cover letter', function () {
    actingAs($this->user);
    
    $coverLetter = CoverLetter::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Original Letter',
    ]);
    
    Livewire::test('cover-letter-list')
        ->call('duplicateCoverLetter', $coverLetter->id);
    
    expect(CoverLetter::where('title', 'Original Letter (Copy)')->exists())->toBeTrue();
});

// Search and Filter Tests
test('user can search cover letters', function () {
    actingAs($this->user);
    
    CoverLetter::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Google Application',
    ]);
    
    CoverLetter::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Microsoft Application',
    ]);
    
    Livewire::test('cover-letter-list')
        ->set('search', 'Google')
        ->assertSee('Google Application')
        ->assertDontSee('Microsoft Application');
});
