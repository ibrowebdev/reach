<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'full_name',
        'email',
        'phone',
        'location',
        'linkedin',
        'website',
        'github',
        'professional_summary',
        'template',
        'custom_sections',
        'is_published',
    ];

    protected $casts = [
        'custom_sections' => 'array',
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workExperiences()
    {
        return $this->hasMany(WorkExperience::class)->orderBy('order');
    }

    public function educations()
    {
        return $this->hasMany(Education::class)->orderBy('order');
    }

    public function skills()
    {
        return $this->hasMany(Skill::class)->orderBy('order');
    }

    public function certifications()
    {
        return $this->hasMany(Certification::class)->orderBy('order');
    }

    public function coverLetters()
    {
        return $this->hasMany(CoverLetter::class);
    }
}
