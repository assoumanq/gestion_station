<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                
            <h2 class="text-lg font-semibold text-neutral-800 dark:text-white">Chiffre d'affaires (Aujourd'hui)</h2>
        <p class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">
            {{ number_format($chiffreAffaireJournalier, 0, ',', ' ') }} FCFA
        </p>
                
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <h2 class="text-lg font-semibold text-neutral-800 dark:text-white">Litres Vendus (Aujourd'hui)</h2>
        <p class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400">
            {{ number_format($litresVendues, 0, ',', ' ') }} L
        </p>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
               <h2 class="text-lg font-semibold text-neutral-800 dark:text-white">Nombre de Ventes</h2>
        <p class="mt-2 text-2xl font-bold text-purple-600 dark:text-purple-400">
            {{ $nombreVentes }} ventes
        </p>
            </div>
        </div>
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
             @livewire('statistiques-ventes')
        </div>
    </div>
</x-layouts.app>
