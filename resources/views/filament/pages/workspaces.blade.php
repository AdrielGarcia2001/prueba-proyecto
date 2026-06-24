<x-filament-panels::page>
    @if ($this->getWorkspaces()->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 mb-4">Todavía no tenés ningún workspace.</p>
            <a
                href="{{ route('workspaces.create') }}"
                class="fi-btn inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-medium"
            >
                Crear workspace
            </a>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($this->getWorkspaces() as $workspace)
                <a
                    href="{{ \App\Filament\Pages\ProjectsPage::getUrl(['workspace' => $workspace]) }}"
                    class="block bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:border-primary-400 hover:shadow-md transition"
                >
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-9 h-9 rounded-lg bg-primary-600 flex items-center justify-center text-white font-semibold text-sm">
                            {{ \Illuminate\Support\Str::substr($workspace->name, 0, 1) }}
                        </div>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $workspace->name }}</span>
                    </div>
                    <span class="text-sm text-gray-500">{{ $workspace->projects_count }} proyectos</span>
                </a>
            @endforeach
        </div>
    @endif
</x-filament-panels::page>
