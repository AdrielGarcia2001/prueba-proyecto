<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis proyectos
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @php
                $workspaces = auth()->user()->workspaces()->with('projects')->get();
            @endphp

            @if ($workspaces->isEmpty())
                {{-- Estado vacío --}}
                <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
                    <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-slate-900 mb-1">Todavía no tenés un workspace</h3>
                    <p class="text-slate-500 mb-6">Creá uno para empezar a organizar tareas con tu equipo.</p>

                    <a
                        href="{{ route('workspaces.create') }}"
                        class="inline-flex px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition"
                    >
                        Crear workspace
                    </a>
                </div>
            @else
                @foreach ($workspaces as $workspace)
                    <section>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-semibold text-sm">
                                    {{ Str::substr($workspace->name, 0, 1) }}
                                </div>
                                <h3 class="text-lg font-semibold text-slate-800">{{ $workspace->name }}</h3>
                            </div>

                            <a
                                href="{{ route('projects.create', $workspace) }}"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
                            >
                                + Nuevo proyecto
                            </a>
                        </div>

                        @if ($workspace->projects->isEmpty())
                            <p class="text-sm text-slate-400 pl-12">Sin proyectos todavía.</p>
                        @else
                            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($workspace->projects as $project)
                                    <a
                                        href="{{ route('projects.show', $project) }}"
                                        class="block bg-white rounded-xl border border-slate-200 p-5 hover:border-indigo-300 hover:shadow-md transition"
                                    >
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-xs font-medium text-slate-400 uppercase">Proyecto</span>
                                            <span class="text-xs text-slate-400">
                                                {{ $project->tasks()->count() }} tareas
                                            </span>
                                        </div>

                                        <h4 class="font-medium text-slate-900 mb-1">{{ $project->name }}</h4>

                                        @if ($project->description)
                                            <p class="text-sm text-slate-500 line-clamp-2">
                                                {{ $project->description }}
                                            </p>
                                        @endif

                                        {{-- Mini barra de progreso --}}
                                        @php
                                            $total = $project->tasks()->count();
                                            $done = $project->tasks()->where('status', 'done')->count();
                                            $pct = $total > 0 ? round(($done / $total) * 100) : 0;
                                        @endphp

                                        <div class="mt-4">
                                            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-indigo-500" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <span class="text-[11px] text-slate-400 mt-1 block">
                                                {{ $pct }}% completado
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
