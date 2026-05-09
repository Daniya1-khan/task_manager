<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function tasks()
    {
        return response()->json(Task::with(['user', 'project'])->latest()->get());
    }

    public function projects()
    {
        return response()->json(Project::withCount('tasks')->with('owner')->latest()->get());
    }

    public function task(Task $task)
    {
        return response()->json($task->load(['user', 'project']));
    }

    public function project(Project $project)
    {
        return response()->json($project->load(['tasks', 'owner']));
    }
}
