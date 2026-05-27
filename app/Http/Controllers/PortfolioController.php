<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Experience;
use App\Models\Skill;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        $skills = Skill::all()->groupBy('category');
        return view('pages.about', compact('skills'));
    }

    public function projects()
    {
        $projects = Project::latest()->get();
        return view('pages.projects', compact('projects'));
    }

    public function showProject(Project $project)
    {
        return view('pages.project-show', compact('project'));
    }

    public function experience()
    {
        $experiences = Experience::latest()->get();
        return view('pages.experience', compact('experiences'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}