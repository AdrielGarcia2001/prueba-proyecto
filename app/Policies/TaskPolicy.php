<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Cualquier miembro del workspace puede ver las tareas del proyecto.
     */
    public function view(User $user, Task $task): bool
    {
        return $task->project->workspace->users->contains($user->id);
    }

    /**
     * Cualquier miembro (member o admin) puede crear tareas.
     */
    public function create(User $user, Task $task): bool
    {
        $role = $user->roleIn($task->project->workspace);

        return in_array($role, ['owner', 'admin', 'member']);
    }

    /**
     * Solo el creador, el asignado, o un admin/owner pueden editar.
     */
    public function update(User $user, Task $task): bool
    {
        $role = $user->roleIn($task->project->workspace);

        return $task->created_by === $user->id
            || $task->assigned_to === $user->id
            || in_array($role, ['owner', 'admin']);
    }

    /**
     * Solo admin/owner pueden eliminar tareas.
     */
    public function delete(User $user, Task $task): bool
    {
        $role = $user->roleIn($task->project->workspace);

        return in_array($role, ['owner', 'admin']);
    }
}
