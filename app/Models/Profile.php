<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'title',
        'subtitle',
        'bio',
        'bio_en',
        'email',
        'phone',
        'location',
        'avatar',
        'resume',
        'github_url',
        'linkedin_url',
        'twitter_url',
        'instagram_url',
        'website_url',
    ];

    public function getBio($locale = 'id')
    {
        return $locale === 'en' && $this->bio_en ? $this->bio_en : $this->bio;
    }

    /**
     * Get cached profile to minimize DB hits on every request.
     */
    public static function getCachedStatic($columns = ['*'])
    {
        return cache()->remember('profile_static', 3600, function () use ($columns) {
            return self::first($columns);
        });
    }
}
