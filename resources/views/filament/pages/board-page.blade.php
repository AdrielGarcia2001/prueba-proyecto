<x-filament-panels::page>
    <a
        href="{{ \App\Filament\Pages\ProjectsPage::getUrl(['workspace' => $project->workspace]) }}"
        class="text-sm text-primary-600 hover:underline mb-4 inline-block"
    >
        ← Volver a {{ $project->workspace->name }}
    </a>

    {{-- Reutilizamos exactamente el mismo componente Livewire que ya armamos
         para resources/views/projects/show.blade.php — no se duplica lógica. --}}
    <livewire:board :project="$project" />
</x-filament-panels::page>
