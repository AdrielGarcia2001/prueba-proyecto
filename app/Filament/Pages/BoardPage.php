<?php

namespace App\Filament\Pages;

use App\Models\Project;
use Filament\Pages\Page;

class BoardPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-view-columns';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'board/{project}';

    protected string $view = 'filament.pages.board-page';

    public Project $project;

    public function mount(Project $project): void
    {
        $project->load('workspace.users');

        abort_unless($project->workspace->users->contains(auth()->id()), 403);

        $this->project = $project;
    }

    public function getTitle(): string
    {
        return $this->project->name;
    }
}
