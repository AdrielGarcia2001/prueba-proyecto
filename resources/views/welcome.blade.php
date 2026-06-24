<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-slate-50 flex flex-col">

        {{-- Navbar --}}
        <header class="px-6 lg:px-12 py-6 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center">
                    <span class="text-white font-bold text-sm">TC</span>
                </div>
                <span class="font-semibold text-lg text-slate-800">TareasColab</span>
            </div>

            <nav class="flex items-center gap-3">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition"
                    >
                        Ir al panel
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 transition"
                    >
                        Iniciar sesión
                    </a>
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition"
                        >
                            Crear cuenta
                        </a>
                    @endif
                @endauth
            </nav>
        </header>

        {{-- Hero --}}
        <main class="flex-1 flex items-center">
            <div class="max-w-6xl mx-auto px-6 lg:px-12 py-12 grid lg:grid-cols-2 gap-12 items-center">

                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-medium mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                        Colaboración en tiempo real
                    </span>

                    <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 leading-tight mb-6">
                        Organizá el trabajo de tu equipo,
                        <span class="text-indigo-600">sin fricción.</span>
                    </h1>

                    <p class="text-lg text-slate-600 mb-8 max-w-md">
                        Tableros, tareas y comentarios que se actualizan al instante
                        para todo tu equipo. Sin recargar, sin perder el ritmo.
                    </p>

                    <div class="flex items-center gap-4">
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20"
                            >
                                Ir a mis proyectos
                            </a>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20"
                            >
                                Empezar gratis
                            </a>
                            <a
                                href="{{ route('login') }}"
                                class="px-6 py-3 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition"
                            >
                                Ya tengo cuenta
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Mini preview del tablero (estático, decorativo) --}}
                <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-5">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-slate-400">Sprint actual</span>
                        <div class="flex -space-x-2">
                            <span class="w-6 h-6 rounded-full bg-indigo-400 border-2 border-white"></span>
                            <span class="w-6 h-6 rounded-full bg-emerald-400 border-2 border-white"></span>
                            <span class="w-6 h-6 rounded-full bg-amber-400 border-2 border-white"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        @php
                            $columns = [
                                ['label' => 'Por hacer', 'items' => ['Diseñar onboarding', 'Revisar copy']],
                                ['label' => 'En curso', 'items' => ['API de tareas']],
                                ['label' => 'Hecho', 'items' => ['Setup proyecto', 'Auth']],
                            ];
                        @endphp

                        @foreach ($columns as $col)
                            <div class="bg-slate-50 rounded-lg p-2.5">
                                <p class="text-[11px] font-semibold text-slate-400 uppercase mb-2">{{ $col['label'] }}</p>
                                <div class="space-y-1.5">
                                    @foreach ($col['items'] as $item)
                                        <div class="bg-white rounded-md px-2 py-1.5 text-xs text-slate-600 shadow-sm">
                                            {{ $item }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>

        <footer class="px-6 lg:px-12 py-6 text-center text-sm text-slate-400">
            &copy; {{ date('Y') }} TareasColab
        </footer>
    </div>
</x-guest-layout>
