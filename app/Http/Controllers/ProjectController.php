<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Homepage
    public function index(Request $request)
    {
        /**
         * ✅ PREMIUM SLIDER (NO LIMIT)
         * - show ALL projects that have an image (not null + not empty)
         * - optional location filter applies too
         */
        $premiumQuery = Project::query()
            ->whereNotNull('image')
            ->where('image', '!=', '');

        if ($request->filled('location')) {
            $premiumQuery->where('location', $request->location);
        }

        // ✅ NO LIMIT (ALL images)
        $projects = $premiumQuery->latest()->get();

        /**
         * ✅ OTHER COMPLETED PROJECTS
         * - show ALL completed projects (with OR without image)
         * - optional location filter applies too
         */
        $otherCompletedQuery = Project::query()->where('status', 'Completed');

        if ($request->filled('location')) {
            $otherCompletedQuery->where('location', $request->location);
        }

        $otherCompletedProjects = $otherCompletedQuery->latest()->get();

        // Locations dropdown
        $locations = Project::query()
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        // ✅ pass variables to welcome
        return view('welcome', compact('projects', 'otherCompletedProjects', 'locations'));
    }

    // Form
    public function create()
    {
        $locations = Project::query()
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        return view('projects.create', compact('locations'));
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'owner_name'     => 'nullable|string|max:255',
            'location'       => 'nullable|string|max:255',
            'project_year'   => 'nullable|integer|min:2000|max:2100',
            'description'    => 'required|string',
            'status'         => 'required|in:Completed,Ongoing,Pending,Cancelled',

            'date_started'   => 'nullable|date',
            'date_completed' => 'nullable|date|after_or_equal:date_started',

            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
        }

        $project = Project::create([
            'name'           => $request->name,
            'owner_name'     => $request->owner_name,
            'project_year'   => $request->project_year,
            'location'       => $request->location,
            'description'    => $request->description,
            'image'          => $path,
            'status'         => $request->status,
            'date_started'   => $request->date_started ?: null,
            'date_completed' => $request->date_completed ?: null,
            'user_id'        => auth()->id(),
        ]);

        /**
         * ✅ Redirect rule:
         * - If NO image -> go to Other Completed section
         * - If HAS image -> go to Premium Projects section
         *
         * NOTE: Make sure your welcome sections have these IDs:
         *   <section id="premium-projects">...</section>
         *   <section id="other-completed-projects">...</section>
         */
        if (empty($project->image)) {
            return redirect()
                ->to(route('projects.create') . '#other-completed-projects')
                ->with('success', 'Project posted! Added to Other Completed Projects.');
        }

        return redirect()
            ->to(route('projects.create') . '#premium-projects')
            ->with('success', 'Project posted! Featured in Premium Projects.');
    }

    // Show single project
    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    // Portfolio (group by created_at year)
    public function portfolio()
    {
        $projectsByYear = Project::latest()
            ->get()
            ->groupBy(function ($project) {
                return optional($project->created_at)->format('Y') ?: 'No Year';
            });

        return view('portfolio', compact('projectsByYear'));
    }

    // Update status
    public function updateStatus(Request $request, Project $project)
    {
        $request->validate([
            'status' => 'required|in:Pending,Ongoing,Completed,Cancelled',
        ]);

        $project->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Project status updated successfully!');
    }
}