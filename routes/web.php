<?php

use Illuminate\Support\Facades\Route;
use App\Models\ShortUrl;

Route::get('/', function () {
    return view('welcome');
})->name('home');



// Public short URL redirect route
Route::get('/s/{slug}', function ($slug) {
    $shortUrl = ShortUrl::where('slug', $slug)->firstOrFail();
    $shortUrl->incrementClicks();
    return redirect($shortUrl->original_url);
})->name('short-url.redirect');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', App\Livewire\Dashboard::class)->name('dashboard');
    Route::get('/resumes', App\Livewire\ResumeList::class)->name('resumes.index');
    Route::get('/resumes/create', App\Livewire\ResumeBuilder::class)->name('resumes.create');
    Route::get('/resumes/{resume}/edit', App\Livewire\ResumeBuilder::class)->name('resumes.edit');
    Route::get('/resumes/{resume}/download', function (App\Models\Resume $resume) {
        if ($resume->user_id !== auth()->id()) {
            abort(403);
        }

        $resume->load(['workExperiences', 'educations', 'skills', 'certifications']);

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('resumes.print', compact('resume'))
            ->setPaper('a4', 'portrait')
            ->setWarnings(false)
            ->download($resume->title . '_resume.pdf');
    })->name('resumes.download');
    
    Route::get('/cover-letters', App\Livewire\CoverLetterList::class)->name('cover-letters.index');
    Route::get('/cover-letters/create', App\Livewire\CoverLetterBuilder::class)->name('cover-letters.create');
    Route::get('/cover-letters/{coverLetter}/edit', App\Livewire\CoverLetterBuilder::class)->name('cover-letters.edit');
    
    // URL Shortener routes
    Route::get('/short-urls', App\Livewire\ShortUrlList::class)->name('short-urls.index');
    Route::get('/short-urls/create', App\Livewire\UrlShortener::class)->name('short-urls.create');

    // LinkedIn Post Generator routes
    Route::get('/linkedin-posts', App\Livewire\LinkedinPostList::class)->name('linkedin-posts.index');
    Route::get('/linkedin-posts/create', App\Livewire\LinkedinPostGenerator::class)->name('linkedin-posts.create');
});

require __DIR__.'/settings.php';

