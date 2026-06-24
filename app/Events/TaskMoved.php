<?php

namespace App\Events;

use App\Models\Task;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskMoved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Task $task,
        public ?string $previousStatus = null,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('board.'.$this->task->project_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'TaskMoved';
    }

    public function broadcastWith(): array
    {
        return [
            'task_id' => $this->task->id,
            'status' => $this->task->status,
            'order' => $this->task->order,
            'previous_status' => $this->previousStatus,
            'moved_by' => $this->task->updated_at?->timestamp,
        ];
    }
}
