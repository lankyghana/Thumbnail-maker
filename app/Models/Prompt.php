<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prompt extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'language',
        'template_text',
        'category',
        'default_style',
        'thumbnail_preview',
        'platform',
        'created_by',
        'public',
        'featured',
        'usage_count',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'default_style' => 'array',
            'public' => 'boolean',
            'featured' => 'boolean',
            'tags' => 'array',
        ];
    }

    /**
     * Get the user who created this prompt.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get generations using this prompt.
     */
    public function generations()
    {
        return $this->hasMany(Generation::class);
    }

    /**
     * Scope to get public prompts.
     */
    public function scopePublic($query)
    {
        return $query->where('public', true);
    }

    /**
     * Scope to get featured prompts.
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Scope to filter by platform.
     */
    public function scopeForPlatform($query, string $platform)
    {
        return $query->where('platform', $platform);
    }

    /**
     * Scope to filter by category.
     */
    public function scopeInCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Increment usage count.
     */
    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }

    /**
     * Get processed template text with placeholders.
     */
    public function getProcessedTemplate(array $variables = []): string
    {
        $template = $this->template_text;
        
        foreach ($variables as $key => $value) {
            $template = str_replace("{{$key}}", $value, $template);
        }
        
        return $template;
    }
}