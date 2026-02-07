<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certificate;

class HomeController extends Controller
{
    public function index()
    {
        $locale = session('locale', 'id');
        
        $profile = Profile::first(['name', 'title', 'subtitle', 'avatar', 'github_url', 'linkedin_url', 'instagram_url']);
        $featuredProjects = Project::active()
            ->featured()
            ->select(['id', 'title', 'title_en', 'description', 'description_en', 'image', 'technologies', 'order', 'slug'])
            ->orderBy('order')
            ->limit(6)
            ->get();
            
        $skills = Skill::active()
            ->select(['id', 'name', 'category', 'proficiency', 'order', 'icon'])
            ->orderBy('order')
            ->get()
            ->groupBy('category');
            
        $experiences = Experience::active()
            ->work()
            ->select(['id', 'title', 'title_en', 'company', 'start_date', 'end_date', 'is_current', 'description', 'description_en'])
            ->orderBy('start_date', 'desc')
            ->limit(3)
            ->get();
            
        $certificates = Certificate::where('is_active', true)
            ->select(['id', 'name', 'name_en', 'issuer', 'issue_date', 'image', 'credential_url'])
            ->orderBy('issue_date', 'desc')
            ->limit(3)
            ->get();
        
        return view('pages.home', compact('profile', 'featuredProjects', 'skills', 'experiences', 'certificates', 'locale'));
    }
}
