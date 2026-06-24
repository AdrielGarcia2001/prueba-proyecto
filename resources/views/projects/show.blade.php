<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $project->name }}
            </h2>
            <div id="presence-avatars" class="flex -space-x-2"></div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <livewire:board :project="$project" />
        </div>
    </div>

    @script
    <script>
        Echo.join(`board.${@js($project->id)}`)
            .here((users) => {
                document.getElementById('presence-avatars').innerHTML = users
                    .map(u => `<span class="w-8 h-8 rounded-full bg-indigo-500 text-white flex items-center justify-center text-xs border-2 border-white" title="${u.name}">${u.name[0]}</span>`)
                    .join('');
            })
            .joining((user) => console.log(user.name + ' se unió'))
            .leaving((user) => console.log(user.name + ' se fue'));
    </script>
    @endscript
</x-app-layout>
