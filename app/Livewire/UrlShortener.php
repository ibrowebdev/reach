<?php

namespace App\Livewire;

use App\Models\ShortUrl;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('URL Shortener')]
class UrlShortener extends Component
{
    public $original_url = '';

    public $title = '';

    public $custom_slug = '';

    public $generated_slug = '';

    public $short_url = '';

    public $showResult = false;

    protected $rules = [
        'original_url' => 'required|url|max:2048',
        'title' => 'nullable|string|max:255',
        'custom_slug' => 'nullable|string|min:5|max:12|alpha_dash|unique:short_urls,slug',
    ];

    protected $messages = [
        'original_url.required' => 'Please enter a URL to shorten.',
        'original_url.url' => 'Please enter a valid URL.',
        'custom_slug.min' => 'Custom slug must be at least 5 characters.',
        'custom_slug.max' => 'Custom slug cannot exceed 12 characters.',
        'custom_slug.alpha_dash' => 'Custom slug can only contain letters, numbers, dashes and underscores.',
        'custom_slug.unique' => 'Try another slug.',
    ];

    public function generateSlug()
    {
        do {
            $slug = Str::random(5);
        } while (ShortUrl::where('slug', $slug)->exists());

        return $slug;
    }

    public function shorten()
    {
        $this->validate();

        $slug = $this->custom_slug ?: $this->generateSlug();

        $shortUrl = ShortUrl::create([
            'user_id' => auth()->id(),
            'original_url' => $this->original_url,
            'slug' => $slug,
            'title' => $this->title,
        ]);

        $this->generated_slug = $slug;
        $this->short_url = $shortUrl->short_url;
        $this->showResult = true;

        session()->flash('message', 'URL shortened successfully!');
    }

    public function resetForm()
    {
        $this->original_url = '';
        $this->title = '';
        $this->custom_slug = '';
        $this->generated_slug = '';
        $this->short_url = '';
        $this->showResult = false;
        $this->resetValidation();
    }

    public function copyToClipboard()
    {
        $this->dispatch('url-copied');
    }

    public function render()
    {
        return view('livewire.url-shortener');
    }
}
