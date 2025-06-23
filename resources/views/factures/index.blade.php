<x-layouts.app :title="__('Factures')">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
          
        </div>
        @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif



        
        <div class="overflow-x-auto">
            <livewire:facture-client-component></livewire:facture-client-component>
        </div>



    </div>
</x-layouts.app>
