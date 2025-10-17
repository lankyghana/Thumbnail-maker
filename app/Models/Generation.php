<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Generation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prompt_id',
        'custom_prompt',
        'style_options',
        'platform',
        'status',
        'images',
        'cost_credits',
        'job_id',
        'generation_params',
        'error_details',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'style_options' => 'array',
            'images' => 'array',
            'generation_params' => 'array',
            'error_details' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the generation.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the prompt used for this generation.
     */
    public function prompt()
    {
        return $this->belongsTo(Prompt::class);
    }

    /**
     * Get favorites for this generation.
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Scope to get completed generations.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope to get failed generations.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope to get pending generations.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if generation is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Get the main image URL.
     */
    public function getMainImageUrl(): ?string
    {
        if (!$this->images || !is_array($this->images)) {
            return null;
        }

        $mainImage = collect($this->images)->firstWhere('size', 'main');
        return $mainImage['url'] ?? null;
    }

    /**
     * Get thumbnail image URL.
     */
    public function getThumbnailUrl(): ?string
    {
        if (!$this->images || !is_array($this->images)) {
            return null;
        }

        $thumbnail = collect($this->images)->firstWhere('size', 'thumbnail');
        return $thumbnail['url'] ?? $this->getMainImageUrl();
    }
}