<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('tasks')->get();
        return Inertia::render('Tasks/Index', [
            'projects' => $projects
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:projects,name',
            'description' => 'nullable|string|max:500',
        ]);

        Project::create($request->only('name', 'description'));

        return redirect()->back()->with('success', 'Project created successfully!');
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:projects,name,' . $project->id,
            'description' => 'nullable|string|max:500',
        ]);

        $project->update($request->only('name', 'description'));

        return redirect()->back()->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        // Check if project has tasks
        if ($project->tasks()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete project with existing tasks.');
        }

        $projectName = $project->name;
        $project->delete();

        return redirect()->back()->with('success', "Project '{$projectName}' deleted successfully!");
    }
}
