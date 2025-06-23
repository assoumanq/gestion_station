<x-layouts.app :title="__('Fournisseurs')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Liste des fournisseurs</h1>
           
        </div>
        @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif




        <div class="overflow-x-auto">
            <livewire:fournisseur-table></livewire:fournisseur-table>
        </div>



    </div>
</x-layouts.app>
