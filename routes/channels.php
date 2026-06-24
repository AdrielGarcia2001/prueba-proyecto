<?php

use App\Models\Project;
use Illuminate\Support\Facades\Broadcast;

// Quién puede unirse al canal de presencia de un tablero:
// cualquier miembro del workspace al que pertenece el proyecto.
Broadcast::channel('board.{projectId}', function ($user, $projectId) {
    $project = Project::with('workspace.users')->findOrFail($projectId);

    $member = $project->workspace->users->firstWhere('id', $user->id);

    return $member
        ? ['id' => $user->id, 'name' => $user->name]
        : false;
});
