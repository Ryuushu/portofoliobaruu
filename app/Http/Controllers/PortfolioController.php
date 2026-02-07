<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $locale = session('locale', 'id');
        $category = $request->get('category');
        
        $query = Project::active()
            ->select(['id', 'title', 'title_en', 'description', 'description_en', 'image', 'category', 'technologies', 'order', 'slug'])
            ->orderBy('order');
        
        if ($category) {
            $query->where('category', $category);
        }
        
        $projects = $query->paginate(9);
        $categories = Project::active()->distinct()->pluck('category')->filter();
        
        return view('pages.portfolio.index', compact('projects', 'categories', 'category', 'locale'));
    }

    public function show(Project $project)
    {
        if (!$project->is_active) {
            abort(404);
        }
        
        $locale = session('locale', 'id');
        $relatedProjects = Project::active()
            ->select(['id', 'title', 'title_en', 'description', 'description_en', 'image', 'category', 'technologies', 'order', 'slug'])
            ->where('id', '!=', $project->id)
            ->where('category', $project->category)
            ->limit(3)
            ->get();
        
        return view('pages.portfolio.show', compact('project', 'relatedProjects', 'locale'));
    }
}
