<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $resumeCount = auth()->user()->resumes()->count();
        $coverLetterCount = auth()->user()->coverLetters()->count();
        $urlShortenerCount = auth()->user()->shortUrls()->count();
        $recentResumes = auth()->user()->resumes()->latest()->take(5)->get();
        $recentCoverLetters = auth()->user()->coverLetters()->latest()->take(5)->get();
        
        return view('livewire.dashboard', [
            'resumeCount' => $resumeCount,
            'coverLetterCount' => $coverLetterCount,
            'urlShortenerCount' => $urlShortenerCount,
            'recentResumes' => $recentResumes,
            'recentCoverLetters' => $recentCoverLetters,
        ]);
    }
}
