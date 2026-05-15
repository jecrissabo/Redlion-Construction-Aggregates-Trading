<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // ✅ Premium slider: ALL projects with image (NO LIMIT)
        $projects = Project::query()
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->latest()
            ->get();

        // ✅ Other completed: ALL completed (with OR without image)
        // So projects WITH image appear in BOTH sections ✅
        $otherCompletedProjects = Project::query()
            ->where('status', 'Completed')
            ->latest()
            ->get();

        return view('welcome', compact('projects', 'otherCompletedProjects'));
    }
}