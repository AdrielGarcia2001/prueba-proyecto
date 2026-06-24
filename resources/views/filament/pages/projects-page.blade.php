<x-filament-panels::page>
    <a href="{{ \App\Filament\Pages\Workspaces::getUrl() }}" class="text-sm text-primary-600 hover:underline mb-4 inline-block">
        ← Volver a Workspaces
    </a>

    <div class="flex items-center justify-between mb-4">
        <span></span>
        <a
            href="{{ route('projects.create', $workspace) }}"
            class="text-sm font-medium text-primary-600 hover:text-primary-700"
        >
            + Nuevo proyecto
        </a>
    </div>

    @if ($workspace->projects->isEmpty())
        <p class="text-gray-500">Sin proyectos todavía en este workspace.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($workspace->projects as $project)
                <a
                    href="{{ \App\Filament\Pages\BoardPage::getUrl(['project' => $project]) }}"
                    class="block bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:border-primary-400 hover:shadow-md transition"
                >
                    <span class="text-xs font-medium text-gray-400 uppercase">Proyecto</span>
                    <h4 class="font-medium text-gray-900 dark:text-white mt-1">{{ $project->name }}</h4>
                    @if ($project->description)
                        <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $project->description }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</x-filament-panels::page>
