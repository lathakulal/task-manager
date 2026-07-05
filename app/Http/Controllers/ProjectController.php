<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $query = Project::where('user_id', auth()->id());

        if (request()->filled('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        $projects = $query
            ->latest()
            ->paginate(5);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
       return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        // Security: Allow only the owner to update
        abort_if($project->user_id !== auth()->id(), 403);

        // Validate the request
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required|in:Active,Completed',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Update the project
        $project->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }
    public function destroy(Project $project)
    {
        // Security: only owner can delete
        abort_if($project->user_id !== auth()->id(), 403);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}