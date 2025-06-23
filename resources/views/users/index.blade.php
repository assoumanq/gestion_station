<x-layouts.app :title="__('Utilisateurs')">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Liste des utilisateurs</h1>
            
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
