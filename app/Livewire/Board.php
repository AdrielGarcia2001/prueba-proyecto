<?php

namespace App\Livewire;

use App\Events\TaskMoved;
use App\Models\Project;
use App\Models\Task;
use Livewire\Attributes\On;
use Livewire\Component;

class Board extends Component
{
    public Project $project;

    public array $statuses = ['todo', 'doing', 'review', 'done'];

    public function mount(Project $project): void
    {
        $this->project = $project;
    }

    /**
     * Llamado por wire:sort cuando se suelta una tarjeta.
     * $item es el ID de la tarea, $position es el nuevo índice dentro de la columna.
     */
    public function moveTask(string $status, int $item, int $position): void
    {
        $task = Task::findOrFail($item);
        $this->authorize('update', $task);

        $previousStatus = $task->status;

        $task->update([
            'status' => $status,
            'order' => $position,
        ]);

        // Reordena el resto de tareas de la columna destino
        Task::where('project_id', $this->project->id)
            ->where('status', $status)
            ->where('id', '!=', $task->id)
            ->orderBy('order')
            ->get()
            ->values()
            ->each(function (Task $t, int $i) use ($position) {
                $t->update(['order' => $i >= $position ? $i + 1 : $i]);
            });

        broadcast(new TaskMoved($task, $previousStatus))->toOthers();
    }

    /**
     * Escuchado desde el cliente (Echo) cuando otro usuario mueve una tarea.
     * Al estar las columnas envueltas en @island, solo se re-renderiza
     * la columna afectada, no el tablero completo.
     */
    #[On('echo:board.{project.id},TaskMoved')]
    public function onTaskMoved(): void
    {
        // No-op intencional: el simple hecho de recibir el evento
        // dispara el re-render del island correspondiente al status.
    }

    public function tasksFor(string $status)
    {
        return $this->project->tasks()
            ->where('status', $status)
            ->orderBy('order')
            ->with(['assignee', 'labels'])
            ->get();
    }

    public function render()
    {
        return view('livewire.board');
    }
}
