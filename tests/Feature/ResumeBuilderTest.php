<?php

use App\Models\User;
use App\Models\Resume;
use App\Models\WorkExperience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Certification;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use function Pest\Laravel\{actingAs, get};

beforeEach(function () {
    $this->user = User::factory()->create([
        'ai_credits' => 3,
        'is_premium' => false,
    ]);
});

// Resume List Tests
test('user can view resume list page', function () {
    actingAs($this->user);
    
    get(route('resumes.index'))
        ->assertStatus(200)
        ->assertSeeLivewire('resume-list');
});

test('user can see their own resumes', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'My Resume',
    ]);
    
    get(route('resumes.index'))
        ->assertSee('My Resume');
});

test('user cannot see other users resumes', function () {
    $otherUser = User::factory()->create();
    $otherResume = Resume::factory()->create([
        'user_id' => $otherUser->id,
        'title' => 'Other Resume',
    ]);
    
    actingAs($this->user);
    
    get(route('resumes.index'))
        ->assertDontSee('Other Resume');
});

// Resume Creation Tests
test('user can access resume create page', function () {
    actingAs($this->user);
    
    get(route('resumes.create'))
        ->assertStatus(200)
        ->assertSeeLivewire('resume-builder');
});

test('user can create resume with basic information', function () {
    actingAs($this->user);
    
    Livewire::test('resume-builder')
        ->set('title', 'Senior Software Engineer')
        ->set('full_name', 'John Doe')
        ->set('email', 'john@example.com')
        ->set('phone', '+1234567890')
        ->set('location', 'San Francisco, CA')
        ->set('professional_summary', 'Experienced software engineer')
        ->call('save', false)
        ->assertHasNoErrors()
        ->assertRedirect(route('resumes.index'));
    
    expect(Resume::where('title', 'Senior Software Engineer')->exists())->toBeTrue();
});

test('resume creation requires title', function () {
    actingAs($this->user);
    
    Livewire::test('resume-builder')
        ->set('title', '')
        ->set('full_name', 'John Doe')
        ->call('save', false)
        ->assertHasErrors('title');
});

test('resume creation requires full name', function () {
    actingAs($this->user);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->set('full_name', '')
        ->call('save', false)
        ->assertHasErrors('full_name');
});

test('resume email must be valid', function () {
    actingAs($this->user);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->set('full_name', 'John Doe')
        ->set('email', 'invalid-email')
        ->call('save', false)
        ->assertHasErrors('email');
});

// AI Summary Generation Tests
test('user can generate professional summary with AI', function () {
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated professional summary for a software engineer.']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->call('generateSummary')
        ->assertSet('professional_summary', 'Generated professional summary for a software engineer.');
});

test('AI summary generation deducts one credit', function () {
    actingAs($this->user);
    
    $initialCredits = $this->user->ai_credits;
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated summary']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->call('generateSummary');
    
    expect($this->user->fresh()->ai_credits)->toBe($initialCredits - 1);
});

test('AI generation fails when user has no credits', function () {
    $this->user->update([
        'ai_credits' => 0,
        'credits_reset_date' => now()->addWeek(),
    ]);
    actingAs($this->user);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->call('generateSummary')
        ->assertHasErrors('professional_summary');
});

test('premium users can generate AI content without credit deduction', function () {
    $this->user->update(['is_premium' => true, 'ai_credits' => 0]);
    actingAs($this->user);
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => 'Generated summary']]
                ]
            ]]
        ], 200)
    ]);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->call('generateSummary')
        ->assertHasNoErrors();
    
    expect($this->user->fresh()->ai_credits)->toBe(0);
});

test('AI generation does not deduct credit on API failure', function () {
    actingAs($this->user);
    
    $initialCredits = $this->user->ai_credits;
    
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([], 500)
    ]);
    
    Livewire::test('resume-builder')
        ->set('title', 'Software Engineer')
        ->call('generateSummary');
    
    expect($this->user->fresh()->ai_credits)->toBe($initialCredits);
});

// Work Experience Tests
test('user can add work experience to resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newWorkExperience.company', 'Tech Corp')
        ->set('newWorkExperience.job_title', 'Senior Developer')
        ->set('newWorkExperience.start_date', '2020-01')
        ->set('newWorkExperience.end_date', '2023-12')
        ->set('newWorkExperience.description', 'Led development team')
        ->call('addWorkExperience')
        ->call('save')
        ->assertHasNoErrors();
    
    expect(WorkExperience::where('company', 'Tech Corp')->exists())->toBeTrue();
});

test('work experience requires company name', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newWorkExperience.company', '')
        ->set('newWorkExperience.job_title', 'Developer')
        ->call('addWorkExperience')
        ->assertHasErrors('newWorkExperience.company');
});

test('work experience end date must be after start date', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newWorkExperience.company', 'Tech Corp')
        ->set('newWorkExperience.job_title', 'Developer')
        ->set('newWorkExperience.start_date', '2023-01')
        ->set('newWorkExperience.end_date', '2022-01')
        ->call('addWorkExperience')
        ->assertHasErrors('newWorkExperience.end_date');
});

test('current position does not require end date', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newWorkExperience.company', 'Tech Corp')
        ->set('newWorkExperience.position', 'Developer')
        ->set('newWorkExperience.start_date', '2023-01')
        ->set('newWorkExperience.is_current', true)
        ->call('addWorkExperience')
        ->assertHasNoErrors();
});

// Work Experience Edit/Delete Tests - Features not implemented in component yet
// test('user can edit work experience', ...);
// test('user can delete work experience', ...);

// Education Tests
test('user can add education to resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newEducation.institution', 'MIT')
        ->set('newEducation.degree', 'Bachelor of Science')
        ->set('newEducation.field_of_study', 'Computer Science')
        ->set('newEducation.start_date', '2014-09')
        ->set('newEducation.end_date', '2018-05')
        ->set('newEducation.gpa', '3.8')
        ->call('addEducation')
        ->call('save')
        ->assertHasNoErrors();
    
    expect(Education::where('institution', 'MIT')->exists())->toBeTrue();
});

test('GPA must be between 0 and 4', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newEducation.institution', 'MIT')
        ->set('newEducation.degree', 'Bachelor')
        ->set('newEducation.gpa', '5.0')
        ->call('addEducation')
        ->assertHasErrors('newEducation.gpa');
});

// Skills Tests
test('user can add skills to resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newSkill.name', 'Laravel')
        ->set('newSkill.proficiency', 'expert')
        ->call('addSkill')
        ->call('save')
        ->assertHasNoErrors();
    
    expect(Skill::where('name', 'Laravel')->exists())->toBeTrue();
});

test('skill proficiency must be valid', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newSkill.name', 'Laravel')
        ->set('newSkill.proficiency', 'invalid')
        ->call('addSkill')
        ->assertHasErrors('newSkill.proficiency');
});

// Certifications Tests
test('user can add certifications to resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-builder', ['resume' => $resume])
        ->set('newCertification.name', 'AWS Certified')
        ->set('newCertification.issuing_organization', 'Amazon')
        ->set('newCertification.issue_date', '2023-01')
        ->call('addCertification')
        ->call('save')
        ->assertHasNoErrors();
    
    expect(Certification::where('name', 'AWS Certified')->exists())->toBeTrue();
});

// Resume Edit Tests
test('user can edit their own resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Old Title',
    ]);
    
    get(route('resumes.edit', $resume))
        ->assertStatus(200)
        ->assertSeeLivewire('resume-builder');
});

test('user cannot edit other users resume', function () {
    $otherUser = User::factory()->create();
    $otherResume = Resume::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('resumes.edit', $otherResume))
        ->assertStatus(403);
});

// Resume Delete Tests
test('user can delete their own resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    
    Livewire::test('resume-list')
        ->call('deleteResume', $resume->id);
    
    expect(Resume::find($resume->id))->toBeNull();
});

test('deleting resume cascades to related records', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create(['user_id' => $this->user->id]);
    $workExp = WorkExperience::factory()->create(['resume_id' => $resume->id]);
    $education = Education::factory()->create(['resume_id' => $resume->id]);
    $skill = Skill::factory()->create(['resume_id' => $resume->id]);
    
    Livewire::test('resume-list')
        ->call('deleteResume', $resume->id);
    
    expect(WorkExperience::find($workExp->id))->toBeNull();
    expect(Education::find($education->id))->toBeNull();
    expect(Skill::find($skill->id))->toBeNull();
});

// PDF Export Tests
test('user can download resume as PDF', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Software Engineer',
        'full_name' => 'John Doe',
    ]);
    
    get(route('resumes.download', $resume))
        ->assertStatus(200)
        ->assertHeader('Content-Type', 'application/pdf');
});

test('user cannot download other users resume PDF', function () {
    $otherUser = User::factory()->create();
    $otherResume = Resume::factory()->create(['user_id' => $otherUser->id]);
    
    actingAs($this->user);
    
    get(route('resumes.download', $otherResume))
        ->assertStatus(403);
});

// Resume Duplication Tests
test('user can duplicate their resume', function () {
    actingAs($this->user);
    
    $resume = Resume::factory()->create([
        'user_id' => $this->user->id,
        'title' => 'Original Resume',
    ]);
    
    Livewire::test('resume-list')
        ->call('duplicateResume', $resume->id);
    
    expect(Resume::where('title', 'Original Resume (Copy)')->exists())->toBeTrue();
});
