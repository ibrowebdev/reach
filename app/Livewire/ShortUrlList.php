<?php

namespace App\Livewire;

use App\Models\ShortUrl;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('My Short URLs')]
class ShortUrlList extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $shortUrl = ShortUrl::where('user_id', auth()->id())->findOrFail($id);
        $shortUrl->delete();

        session()->flash('message', 'Short URL deleted successfully!');
    }

    public function render()
    {
        $shortUrls = auth()->user()
            ->shortUrls()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('original_url', 'like', '%' . $this->search . '%')
                      ->orWhere('slug', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.short-url-list', [
            'shortUrls' => $shortUrls,
        ]);
    }
}
