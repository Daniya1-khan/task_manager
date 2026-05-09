<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Task;
 use App\Models\Project;

class DashboardController extends Controller
{

public function index()
{
    $total = Task::count();
    $completed = Task::where('status', 'done')->count();
    $pending = Task::where('status', 'pending')->count();
    $projects_count = Project::count();

    $overdue = Task::where('due_date', '<', now())
        ->where('status', '!=', 'done')
        ->count();

    $tasks = Task::with(['user', 'project'])->latest()->take(5)->get();

    return view('dashboard', compact(
        'total',
        'completed',
        'pending',
        'overdue',
        'projects_count',
        'tasks'
    ));
}
}
