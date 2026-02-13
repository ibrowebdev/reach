<?php

namespace App\Livewire;

use App\Models\Resume;
use App\Models\WorkExperience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Certification;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Resume Builder')]
class ResumeBuilder extends Component
{
    public ?Resume $resume = null;
    public $resumeId;
    
    // Personal Information
    public $title = '';
    public $full_name = '';
    public $email = '';
    public $phone = '';
    public $location = '';
    public $linkedin = '';
    public $website = '';
    public $github = '';
    public $professional_summary = '';
    public $template = 'modern';
    public $isGenerating = false;
    
    // Work Experience
    public $workExperiences = [];

    public function generateSummary()
    {
        if (!env('GEMINI_API_KEY')) {
            $this->addError('professional_summary', 'To use AI features, please set GEMINI_API_KEY in your .env file.');
            return;
        }

        // Check if user has credits
        if (!auth()->user()->hasCredits()) {
            $this->addError('professional_summary', 'You have no AI credits remaining. Credits reset weekly or upgrade to premium for unlimited access.');
            return;
        }

        $this->isGenerating = true;

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . config('services.gemini.api_key'), [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are an expert resume writer. Write a professional, punchy summary for a resume based on the users job title. Keep it under 200 words. Do not include placeholders.\n\nUser Request: Write a professional summary for a " . ($this->title ?: 'Professional') . "."]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $this->professional_summary = $response->json('candidates.0.content.parts.0.text');
                
                // Deduct credit after successful generation
                auth()->user()->deductCredit();
            } else {
                $this->addError('professional_summary', 'AI Generation failed. Try again later!' . $response->body());
            }
        } catch (\Exception $e) {
            $this->addError('professional_summary', 'AI Request failed');
        }

        $this->isGenerating = false;
    }
    public $newWorkExperience = [
        'job_title' => '',
        'company' => '',
        'location' => '',
        'start_date' => '',
        'end_date' => '',
        'is_current' => false,
        'description' => '',
        'achievements' => [''],
    ];
    
    // Education
    public $educations = [];
    public $newEducation = [
        'institution' => '',
        'degree' => '',
        'field_of_study' => '',
        'location' => '',
        'start_date' => '',
        'end_date' => '',
        'is_current' => false,
        'gpa' => '',
        'description' => '',
        'achievements' => [''],
    ];
    
    // Skills
    public $skills = [];
    public $newSkill = [
        'name' => '',
        'category' => 'Technical',
        'proficiency' => 'Intermediate',
    ];
    
    // Certifications
    public $certifications = [];
    public $newCertification = [
        'name' => '',
        'issuing_organization' => '',
        'issue_date' => '',
        'expiry_date' => '',
        'credential_id' => '',
        'credential_url' => '',
    ];
    
    public $currentStep = 1;
    public $showWorkExperienceForm = false;
    public $showEducationForm = false;
    public $showSkillForm = false;
    public $showCertificationForm = false;

    public function mount(?Resume $resume = null)
    {
        if ($resume && $resume->exists) {
            if ($resume->user_id !== auth()->id()) {
                abort(403);
            }

            $this->resume = $resume->load(['workExperiences', 'educations', 'skills', 'certifications']);
            
            $this->resumeId = $this->resume->id;
            $this->title = $this->resume->title;
            $this->full_name = $this->resume->full_name;
            $this->email = $this->resume->email;
            $this->phone = $this->resume->phone;
            $this->location = $this->resume->location;
            $this->linkedin = $this->resume->linkedin;
            $this->website = $this->resume->website;
            $this->github = $this->resume->github;
            $this->professional_summary = $this->resume->professional_summary;
            $this->template = $this->resume->template ?: 'modern';
            
            $this->workExperiences = $this->resume->workExperiences->toArray();
            $this->educations = $this->resume->educations->toArray();
            $this->skills = $this->resume->skills->toArray();
            $this->certifications = $this->resume->certifications->toArray();
        } else {
            // Set defaults from user
            $this->resume = null;
            $user = auth()->user();
            $this->full_name = $user->name;
            $this->email = $user->email;
        }
    }

    public function render()
    {
        return view('livewire.resume-builder');
    }

    public function nextStep()
    {
        $this->currentStep++;
    }

    public function previousStep()
    {
        $this->currentStep--;
    }

    public function goToStep($step)
    {
        $this->currentStep = $step;
    }

    // Work Experience Methods
    public function addWorkExperience()
    {
        $rules = [
            'newWorkExperience.job_title' => 'required|string',
            'newWorkExperience.company' => 'required|string',
            'newWorkExperience.start_date' => 'required|date',
        ];

        if ($this->newWorkExperience['is_current']) {
            $this->newWorkExperience['end_date'] = null;
        } else {
            $rules['newWorkExperience.end_date'] = 'required|date|after_or_equal:newWorkExperience.start_date';
        }

        $this->validate($rules);

        $this->workExperiences[] = $this->newWorkExperience;
        
        $this->resetNewWorkExperience();
        $this->showWorkExperienceForm = false;
    }

    public function removeWorkExperience($index)
    {
        unset($this->workExperiences[$index]);
        $this->workExperiences = array_values($this->workExperiences);
    }

    public function resetNewWorkExperience()
    {
        $this->newWorkExperience = [
            'job_title' => '',
            'company' => '',
            'location' => '',
            'start_date' => '',
            'end_date' => '',
            'is_current' => false,
            'description' => '',
            'achievements' => [''],
        ];
    }

    public function addAchievementToNewWork()
    {
        $this->newWorkExperience['achievements'][] = '';
    }

    public function removeAchievementFromNewWork($index)
    {
        unset($this->newWorkExperience['achievements'][$index]);
        $this->newWorkExperience['achievements'] = array_values($this->newWorkExperience['achievements']);
    }

    // Education Methods
    public function addEducation()
    {
        $this->validate([
            'newEducation.institution' => 'required|string',
            'newEducation.degree' => 'required|string',
            'newEducation.gpa' => 'nullable|numeric|between:0,4.0',
        ]);

        $this->educations[] = $this->newEducation;
        
        $this->resetNewEducation();
        $this->showEducationForm = false;
    }

    public function removeEducation($index)
    {
        unset($this->educations[$index]);
        $this->educations = array_values($this->educations);
    }

    public function resetNewEducation()
    {
        $this->newEducation = [
            'institution' => '',
            'degree' => '',
            'field_of_study' => '',
            'location' => '',
            'start_date' => '',
            'end_date' => '',
            'is_current' => false,
            'gpa' => '',
            'description' => '',
            'achievements' => [''],
        ];
    }

    // Skill Methods
    public function addSkill()
    {
        $this->validate([
            'newSkill.name' => 'required|string',
            'newSkill.proficiency' => 'required|in:Beginner,Intermediate,Advanced,Expert,beginner,intermediate,advanced,expert',
        ]);

        $this->skills[] = $this->newSkill;
        
        $this->resetNewSkill();
        $this->showSkillForm = false;
    }

    public function removeSkill($index)
    {
        unset($this->skills[$index]);
        $this->skills = array_values($this->skills);
    }

    public function resetNewSkill()
    {
        $this->newSkill = [
            'name' => '',
            'category' => 'Technical',
            'proficiency' => 'Intermediate',
        ];
    }

    // Certification Methods
    public function addCertification()
    {
        $this->validate([
            'newCertification.name' => 'required|string',
            'newCertification.issuing_organization' => 'required|string',
            'newCertification.issue_date' => 'required|date',
            'newCertification.expiry_date' => 'nullable|date|after_or_equal:newCertification.issue_date',
        ]);

        $this->certifications[] = $this->newCertification;
        
        $this->resetNewCertification();
        $this->showCertificationForm = false;
    }

    public function removeCertification($index)
    {
        unset($this->certifications[$index]);
        $this->certifications = array_values($this->certifications);
    }

    public function resetNewCertification()
    {
        $this->newCertification = [
            'name' => '',
            'issuing_organization' => '',
            'issue_date' => '',
            'expiry_date' => '',
        ];
    }

    public function save($publish = false)
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        if ($this->resume) {
            $this->resume->update([
                'title' => $this->title,
                'full_name' => $this->full_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'location' => $this->location,
                'linkedin' => $this->linkedin,
                'website' => $this->website,
                'github' => $this->github,
                'professional_summary' => $this->professional_summary,
                'template' => $this->template,
                'is_published' => $publish,
            ]);
        } else {
            $this->resume = Resume::create([
                'user_id' => auth()->id(),
                'title' => $this->title,
                'full_name' => $this->full_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'location' => $this->location,
                'linkedin' => $this->linkedin,
                'website' => $this->website,
                'github' => $this->github,
                'professional_summary' => $this->professional_summary,
                'template' => $this->template,
                'is_published' => $publish,
            ]);
        }

        // Save work experiences
        $this->resume->workExperiences()->delete();
        foreach ($this->workExperiences as $index => $experience) {
            WorkExperience::create([
                'resume_id' => $this->resume->id,
                'job_title' => $experience['job_title'],
                'company' => $experience['company'],
                'location' => $experience['location'] ?? null,
                'start_date' => $experience['start_date'],
                'end_date' => $experience['end_date'] ?? null,
                'is_current' => $experience['is_current'] ?? false,
                // 'description' => $experience['description'] ?? null,
                'achievements' => array_filter($experience['achievements'] ?? []),
                'order' => $index,
            ]);
        }

        // Save educations
        $this->resume->educations()->delete();
        foreach ($this->educations as $index => $education) {
            Education::create([
                'resume_id' => $this->resume->id,
                'institution' => $education['institution'],
                'degree' => $education['degree'],
                'field_of_study' => $education['field_of_study'] ?? null,
                'location' => $education['location'] ?? null,
                'start_date' => $education['start_date'] ?? null,
                'end_date' => $education['end_date'] ?? null,
                'is_current' => $education['is_current'] ?? false,
                'gpa' => $education['gpa'] ?? null,
                'description' => $education['description'] ?? null,
                'achievements' => array_filter($education['achievements'] ?? []),
                'order' => $index,
            ]);
        }

        // Save skills
        $this->resume->skills()->delete();
        foreach ($this->skills as $index => $skill) {
            Skill::create([
                'resume_id' => $this->resume->id,
                'name' => $skill['name'],
                'category' => $skill['category'] ?? null,
                'proficiency' => $skill['proficiency'] ?? null,
                'order' => $index,
            ]);
        }

        // Save certifications
        $this->resume->certifications()->delete();
        foreach ($this->certifications as $index => $certification) {
            Certification::create([
                'resume_id' => $this->resume->id,
                'name' => $certification['name'],
                'issuing_organization' => $certification['issuing_organization'],
                'issue_date' => $certification['issue_date'] ?? null,
                'order' => $index,
            ]);
        }
//Make the copy to clipboard work, in sha allah
        session()->flash('message', $publish ? 'Resume published successfully!' : 'Resume saved as draft!');
        
        return redirect()->route('resumes.index');
    }

    public function saveAndPublish()
    {
        return $this->save(true);
    }
}
