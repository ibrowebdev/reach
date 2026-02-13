<?php

namespace App\Livewire;

use App\Models\Resume;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('My Resumes')]
class ResumeList extends Component
{
    public function render()
    {
        $resumes = auth()->user()->resumes()->latest()->get();
        
        return view('livewire.resume-list', [
            'resumes' => $resumes,
        ]);
    }

    public function deleteResume($resumeId)
    {
        $resume = Resume::where('id', $resumeId)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        
        $resume->delete();
        
        session()->flash('message', 'Resume deleted successfully.');
    }

    public function duplicateResume($resumeId)
    {
        $resume = Resume::where('id', $resumeId)
            ->where('user_id', auth()->id())
            ->with(['workExperiences', 'educations', 'skills', 'certifications'])
            ->firstOrFail();
        
        $newResume = $resume->replicate();
        $newResume->title = $resume->title . ' (Copy)';
        $newResume->is_published = false;
        $newResume->save();
        
        // Duplicate related records
        foreach ($resume->workExperiences as $experience) {
            $newExperience = $experience->replicate();
            $newExperience->resume_id = $newResume->id;
            $newExperience->save();
        }
        
        foreach ($resume->educations as $education) {
            $newEducation = $education->replicate();
            $newEducation->resume_id = $newResume->id;
            $newEducation->save();
        }
        
        foreach ($resume->skills as $skill) {
            $newSkill = $skill->replicate();
            $newSkill->resume_id = $newResume->id;
            $newSkill->save();
        }
        
        foreach ($resume->certifications as $certification) {
            $newCertification = $certification->replicate();
            $newCertification->resume_id = $newResume->id;
            $newCertification->save();
        }
        
        session()->flash('message', 'Resume duplicated successfully.');
        
        return redirect()->route('resumes.edit', $newResume);
    }
}
