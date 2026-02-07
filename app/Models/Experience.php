<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Experience extends Model
{
    protected $fillable = [
        'title',
        'title_en',
        'company',
        'location',
        'type',
        'description',
        'description_en',
        'start_date',
        'end_date',
        'is_current',
        'order',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWork($query)
    {
        return $query->where('type', 'work');
    }

    public function scopeEducation($query)
    {
        return $query->where('type', 'education');
    }

    public function getTitle($locale = 'id')
    {
        return $locale === 'en' && $this->title_en ? $this->title_en : $this->title;
    }

    public function getDescription($locale = 'id')
    {
        return $locale === 'en' && $this->description_en ? $this->description_en : $this->description;
    }

    public function getDuration($locale = 'id')
    {
        $start = $this->start_date->format('M Y');
        if ($this->is_current) {
            $end = ($locale === 'en') ? 'Present' : 'Sampai Sekarang';
        } else {
            $end = $this->end_date ? $this->end_date->format('M Y') : (($locale === 'en') ? 'Present' : 'Sampai Sekarang');
        }
        return "{$start} - {$end}";
    }
}
