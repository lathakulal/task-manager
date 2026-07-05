<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $projects = Project::where('user_id', auth()->id())->count();

        $tasks = Task::whereHas('project', function ($query) {
            $query->where('user_id', auth()->id());
        })->count();

        $completed = Task::where('status', 'Completed')
            ->whereHas('project', function ($query) {
                $query->where('user_id', auth()->id());
            })->count();

        $pending = Task::where('status', 'Pending')
            ->whereHas('project', function ($query) {
                $query->where('user_id', auth()->id());
            })->count();

        $recentProjects = Project::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        $recentTasks = Task::whereHas('project', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->take(5)
            ->get();    

        return view('dashboard', compact(
            'projects',
            'tasks',
            'completed',
            'pending',
            'recentProjects',
            'recentTasks'
        ));
    }
}
