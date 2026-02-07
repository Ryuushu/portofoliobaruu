<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certificate;

class AboutController extends Controller
{
    public function index()
    {
        $locale = session('locale', 'id');
        
        $profile = Profile::first(['name', 'title', 'location', 'avatar', 'bio', 'bio_en', 'email', 'resume']);
        $skills = Skill::active()
            ->select(['id', 'name', 'category', 'proficiency', 'order'])
            ->orderBy('order')
            ->get()
            ->groupBy('category');
            
        $workExperiences = Experience::active()
            ->work()
            ->select(['id', 'title', 'title_en', 'company', 'start_date', 'end_date', 'is_current', 'description', 'description_en'])
            ->orderBy('start_date', 'desc')
            ->get();
            
        $educationExperiences = Experience::active()
            ->education()
            ->select(['id', 'title', 'title_en', 'company', 'start_date', 'end_date', 'is_current', 'description', 'description_en'])
            ->orderBy('start_date', 'desc')
            ->get();
            
        $certificates = Certificate::where('is_active', true)
            ->select(['id', 'name', 'name_en', 'issuer', 'issue_date', 'expiry_date', 'credential_id', 'credential_url', 'image'])
            ->orderBy('issue_date', 'desc')
            ->get();
        
        return view('pages.about', compact('profile', 'skills', 'workExperiences', 'educationExperiences', 'certificates', 'locale'));
    }
}
