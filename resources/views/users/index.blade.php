<x-layouts.app :title="__('Utilisateurs')">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Liste des utilisateurs</h1>
            <button wire:click="$emit('openUserModal')" class="btn btn-success flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajouter un utilisateur
            </button>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <livewire:user-table />
        </div>

        {{-- Modal Livewire --}}
        <livewire:user-modal />
    </div>
</x-layouts.app>
