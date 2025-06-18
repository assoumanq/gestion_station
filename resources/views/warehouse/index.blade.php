<x-layouts.app :title="__('Roles')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Liste des entrepots</h1>
            <a href="{{ route('roles.create') }} " class="btn btn-success mb-3 "><flux-button icon="plus" color="success">Ajouter un entrepot</flux-button></a>
        </div>
        @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif



        <div class="overflow-x-auto">
            <livewire:warehouse-table></livewire:warehouse-table>
    
        </div>



    </div>
</x-layouts.app>
