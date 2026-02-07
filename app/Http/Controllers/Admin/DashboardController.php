<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'experiences' => Experience::count(),
            'unread_messages' => Contact::unread()->count(),
        ];
        
        $recentProjects = Project::latest()->limit(5)->get();
        $recentMessages = Contact::latest()->limit(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recentProjects', 'recentMessages'));
    }
}
