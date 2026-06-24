<?php

namespace App\Filament\Pages;

use App\Models\Workspace;
use Filament\Pages\Page;

class ProjectsPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-folder';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'workspaces/{workspace}/projects';

    protected string $view = 'filament.pages.projects-page';

    public Workspace $workspace;

    public function mount(Workspace $workspace): void
    {
        abort_unless($workspace->users->contains(auth()->id()), 403);

        $this->workspace = $workspace->load('projects');
    }

    public function getTitle(): string
    {
        return "Proyectos · {$this->workspace->name}";
    }
}
