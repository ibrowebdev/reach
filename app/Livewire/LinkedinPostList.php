<?php

namespace App\Livewire;

use App\Models\LinkedinPost;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('My LinkedIn Posts')]
class LinkedinPostList extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleFavorite($id)
    {
        $post = LinkedinPost::where('user_id', auth()->id())->findOrFail($id);
        $post->update(['is_favorite' => !$post->is_favorite]);
    }

    public function delete($id)
    {
        $post = LinkedinPost::where('user_id', auth()->id())->findOrFail($id);
        $post->delete();

        session()->flash('message', 'LinkedIn post deleted successfully!');
    }

    public function render()
    {
        $posts = auth()->user()
            ->linkedinPosts()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('topic', 'like', '%' . $this->search . '%')
                      ->orWhere('generated_content', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.linkedin-post-list', [
            'posts' => $posts,
        ]);
    }
}
