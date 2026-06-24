<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    public function create()
    {
        return view('workspaces.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $workspace = Workspace::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(5),
            'owner_id' => $request->user()->id,
        ]);

        // El creador entra como owner automáticamente
        $workspace->users()->attach($request->user(), ['role' => 'owner']);

        return redirect()->route('dashboard')->with('status', 'Workspace creado correctamente.');
    }
}
