<?php

namespace App\Livewire;

use App\Models\CoverLetter;
use App\Models\Resume;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Cover Letter Builder')]
class CoverLetterBuilder extends Component
{
    public ?CoverLetter $coverLetter = null;
    
    public $title = '';
    public $company_name = '';
    public $position = '';
    public $hiring_manager = '';
    public $content = '';
    public $template = 'professional';
    public $resume_id = null;

    public function mount(?CoverLetter $coverLetter = null)
    {
        if ($coverLetter && $coverLetter->exists) {
            // Check ownership
            if ($coverLetter->user_id !== auth()->id()) {
                abort(403);
            }

            $this->coverLetter = $coverLetter;
            
            $this->title = $this->coverLetter->title;
            $this->company_name = $this->coverLetter->company_name;
            $this->position = $this->coverLetter->position;
            $this->hiring_manager = $this->coverLetter->hiring_manager;
            $this->content = $this->coverLetter->content;
            $this->template = $this->coverLetter->template;
            $this->resume_id = $this->coverLetter->resume_id;
        }
    }

    public function render()
    {
        $resumes = auth()->user()->resumes;
        
        return view('livewire.cover-letter-builder', [
            'resumes' => $resumes,
        ]);
    }

    public function generateWithAI()
    {
        // Check if user has credits
        if (!auth()->user()->hasCredits()) {
            $this->addError('content', 'You have no AI credits remaining. Credits reset monthly or upgrade to premium for unlimited access.');
            return;
        }

        $context = "";
        if ($this->resume_id) {
             $resume = Resume::find($this->resume_id);
             if ($resume) {
                 $context = "Candidate Context: " . $resume->professional_summary . 
                            "\nJob Title: " . $resume->title;
                 if ($resume->skills->count() > 0) {
                     $context .= "\nKey Skills: " . $resume->skills->pluck('name')->join(', ');
                 }
             }
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . config('services.gemini.api_key'), [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are a professional career coach. Write a tailored, persuasive cover letter only without any extra sentence. And the applicant name is " . auth()->user()->name . ".\n\nUser Request: Write a cover letter for the position of " . ($this->position ?: 'role') . " at " . ($this->company_name ?: 'company') . ". Hiring Manager: " . ($this->hiring_manager ?: 'Hiring Manager') . ".\n\n" . $context]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $this->content = $response->json('candidates.0.content.parts.0.text');
                
                // Deduct credit after successful generation
                auth()->user()->deductCredit();
            } else {
                 $this->addError('content', 'AI Generation failed. Try again.');
            }
        } catch (\Exception $e) {
             $this->addError('content', 'Request failed. Try again.');
        }
    }

    public function save($publish = false)
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'content' => 'required|string',
            'resume_id' => ['nullable', \Illuminate\Validation\Rule::exists('resumes', 'id')->where(function ($query) {
                return $query->where('user_id', auth()->id());
            })],
        ]);

        if ($this->coverLetter) {
            $this->coverLetter->update([
                'title' => $this->title,
                'company_name' => $this->company_name,
                'position' => $this->position,
                'hiring_manager' => $this->hiring_manager,
                'content' => $this->content,
                'template' => $this->template,
                'resume_id' => $this->resume_id,
                'is_published' => $publish,
            ]);
        } else {
            $this->coverLetter = CoverLetter::create([
                'user_id' => auth()->id(),
                'title' => $this->title,
                'company_name' => $this->company_name,
                'position' => $this->position,
                'hiring_manager' => $this->hiring_manager,
                'content' => $this->content,
                'template' => $this->template,
                'resume_id' => $this->resume_id,
                'is_published' => $publish,
            ]);
        }

        session()->flash('message', $publish ? 'Cover letter published successfully!' : 'Cover letter saved as draft!');
        
        return redirect()->route('cover-letters.index');
    }

    public function saveAndPublish()
    {
        return $this->save(true);
    }
}
