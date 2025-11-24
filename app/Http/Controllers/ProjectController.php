<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $project = Project::latest()->get();
        return Inertia::render('project/index', compact('project'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('project/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'projectName' => 'required|string',
            'projectDate' => 'required|date',
            'projectDesc' => 'required|string',
        ]);

        Project::create($data);

        return redirect('project')->with('success', 'Project added succesfully!');

    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return Inertia::render('project/edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'projectName' => 'required|string',
            'projectDate' => 'required|date',
            'projectDesc' => 'required|string',
        ]);

        $project->update([
            'projectName' => $request->input('projectName'),
            'projectDate' => $request->input('projectDate'),
            'projectDesc' => $request->input('projectDesc'),
        ]);

        return redirect('project')->with('success', 'Project updated succesfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect('project')->with('success', 'Project deleted succesfully!');
    }
}
