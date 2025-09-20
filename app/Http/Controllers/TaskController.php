<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index()
    {
         $projects = Project::with(['tasks' => function ($query) {
        $query->orderBy('priority');
    }])->get();

    // Ensure each task knows its project info
    $projects->each(function ($project) {
        $project->tasks->each(function ($task) use ($project) {
            $task->project_name = $project->name;
            $task->project_id = $project->id;
        });
    });

    return Inertia::render('Tasks/Index', [
        'projects' => $projects
    ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
        ]);

        $priority = Task::where('project_id', $request->project_id)->max('priority') + 1;

        Task::create([
            'name' => $request->name,
            'description' => $request->description,
            'project_id' => $request->project_id,
            'priority' => $priority,
        ]);

        return redirect()->back();
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'priority' => 'required|integer',
        ]);

        $task->update($request->only('name', 'description', 'project_id', 'priority'));

        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'tasks' => 'required|array',
            'tasks.*' => 'exists:tasks,id',
        ]);

        foreach ($request->tasks as $index => $taskId) {
            Task::where('id', $taskId)->update(['priority' => $index + 1]);
        }

        return response()->json(['message' => 'Tasks reordered successfully']);
    }
}
