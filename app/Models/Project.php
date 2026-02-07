<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'description',
        'description_en',
        'image',
        'gallery',
        'url',
        'github_url',
        'technologies',
        'category',
        'project_date',
        'is_featured',
        'is_active',
        'order',
    ];

    protected $casts = [
        'gallery' => 'array',
        'technologies' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'project_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getTitle($locale = 'id')
    {
        return $locale === 'en' && $this->title_en ? $this->title_en : $this->title;
    }

    public function getDescription($locale = 'id')
    {
        return $locale === 'en' && $this->description_en ? $this->description_en : $this->description;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
