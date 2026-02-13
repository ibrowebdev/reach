<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class LinkedinPost extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'topic',
        'tone',
        'audience',
        'generated_content',
        'is_favorite',
    ];

    protected $casts = [
        'is_favorite' => 'boolean',
    ];

    /**
     * Get the user that owns the LinkedIn post.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get word count of the generated content.
     */
    public function getWordCountAttribute(): int
    {
        return str_word_count(strip_tags($this->generated_content));
    }
}
