<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'credits_reset_date' => 'date',
            'is_premium' => 'boolean',
            'ai_credits' => 'integer',
        ];
    }

    /**
     * Check if user has enough credits
     */
    public function hasCredits(): bool
    {
        $this->resetCreditsIfNeeded();
        return $this->ai_credits > 0 || $this->is_premium;
    }

    /**
     * Deduct one credit from user
     */
    public function deductCredit(): void
    {
        if (!$this->is_premium && $this->ai_credits > 0) {
            $this->decrement('ai_credits');
        }
    }

    /**
     * Reset credits if a month has passed
     */
    public function resetCreditsIfNeeded(): void
    {
        if (!$this->credits_reset_date || now()->greaterThan($this->credits_reset_date)) {
            $this->update([
                'ai_credits' => 3,
                'credits_reset_date' => now()->addWeek()->startOfDay(),
            ]);
        }
    }

    /**
     * Get remaining credits display text
     */
    public function getCreditsDisplayAttribute(): string
    {
        $this->resetCreditsIfNeeded();
        
        if ($this->is_premium) {
            return '∞';
        }
        
        return (string) $this->ai_credits;
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function resumes()
    {
        return $this->hasMany(Resume::class);
    }

    public function coverLetters()
    {
        return $this->hasMany(CoverLetter::class);
    }

    public function shortUrls()
    {
        return $this->hasMany(ShortUrl::class);
    }

    public function linkedinPosts()
    {
        return $this->hasMany(LinkedinPost::class);
    }
}
