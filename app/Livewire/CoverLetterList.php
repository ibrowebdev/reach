<?php

namespace App\Livewire;

use App\Models\CoverLetter;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('My Cover Letters')]
class CoverLetterList extends Component
{
    public function render()
    {
        $coverLetters = auth()->user()->coverLetters()->latest()->get();
        
        return view('livewire.cover-letter-list', [
            'coverLetters' => $coverLetters,
        ]);
    }

    public function deleteCoverLetter($id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        
        $coverLetter->delete();
        
        session()->flash('message', 'Cover letter deleted successfully.');
    }

    public function duplicateCoverLetter($id)
    {
        $coverLetter = CoverLetter::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        
        $newCoverLetter = $coverLetter->replicate();
        $newCoverLetter->title = $coverLetter->title . ' (Copy)';
        $newCoverLetter->is_published = false;
        $newCoverLetter->save();
        
        session()->flash('message', 'Cover letter duplicated successfully.');
        
        return redirect()->route('cover-letters.edit', $newCoverLetter);
    }
}
