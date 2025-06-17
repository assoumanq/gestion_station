<x-layouts.app :title="__('Clients')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Liste des clients</h1>
            <a href="{{ route('clients.create') }} " class="btn btn-success mb-3 "><flux-button icon="plus" color="success">Ajouter un client</flux-button></a>
        </div>
        @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif




        <div class="overflow-x-auto">
            <livewire:client-table></livewire:client-table>
        </div>



    </div>
</x-layouts.app>
