<div class="flex gap-4 overflow-x-auto p-4">
    @foreach ($statuses as $status)
        {{-- Cada columna es un island: cuando llega un evento de otro usuario,
             solo se re-renderiza esta columna, no el tablero completo. --}}
        @island($status)
            <div class="w-72 flex-shrink-0 bg-gray-50 rounded-lg p-3" wire:key="column-{{ $status }}">
                <h3 class="font-semibold text-sm uppercase text-gray-500 mb-3">
                    {{ ucfirst($status) }}
                </h3>

                <ul wire:sort="moveTask('{{ $status }}')" class="space-y-2 min-h-[40px]">
                    @foreach ($this->tasksFor($status) as $task)
                        <li
                            wire:sort:item="{{ $task->id }}"
                            wire:key="task-{{ $task->id }}"
                            class="bg-white rounded-md shadow p-3 cursor-grab active:cursor-grabbing"
                        >
                            <p class="text-sm font-medium">{{ $task->title }}</p>

                            @if ($task->assignee)
                                <span class="text-xs text-gray-400">
                                    {{ $task->assignee->name }}
                                </span>
                            @endif

                            @if ($task->labels->isNotEmpty())
                                <div class="flex gap-1 mt-2">
                                    @foreach ($task->labels as $label)
                                        <span
                                            class="text-[10px] px-2 py-0.5 rounded-full text-white"
                                            style="background-color: {{ $label->color }}"
                                        >
                                            {{ $label->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endisland
    @endforeach
</div>
