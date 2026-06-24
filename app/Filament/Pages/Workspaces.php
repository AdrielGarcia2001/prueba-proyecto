<?php

namespace App\Filament\Pages;

use App\Models\Workspace;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;

class Workspaces extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Workspaces';

    protected static ?string $title = 'Mis Workspaces';

    protected static ?string $slug = 'workspaces';

    protected string $view = 'filament.pages.workspaces';

    public function getWorkspaces(): Collection
    {
        return auth()->user()
            ->workspaces()
            ->withCount('projects')
            ->get();
    }
}
