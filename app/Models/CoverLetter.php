<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CoverLetter extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'resume_id',
        'title',
        'company_name',
        'position',
        'hiring_manager',
        'content',
        'template',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}
