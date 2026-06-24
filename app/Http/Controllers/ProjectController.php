<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function create(Workspace $workspace)
    {
        $this->authorizeMember($workspace);

        return view('projects.create', compact('workspace'));
    }

    public function store(Request $request, Workspace $workspace)
    {
        $this->authorizeMember($workspace);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $project = $workspace->projects()->create($data);

        return redirect()->route('projects.show', $project);
    }

    public function show(Project $project)
    {
        $project->load('workspace.users');

        $this->authorizeMember($project->workspace);

        return view('projects.show', compact('project'));
    }

    /**
     * Chequeo simple: el usuario tiene que ser miembro del workspace.
     * (Para reglas más finas usamos TaskPolicy en las acciones sobre tareas puntuales.)
     */
    private function authorizeMember(Workspace $workspace): void
    {
        abort_unless($workspace->users->contains(auth()->id()), 403);
    }
}
