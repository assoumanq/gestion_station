<div class="p-4">

    <!-- Notification toast -->
    @if (session()->has('message'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)"
        x-show="show"
        x-transition
        class="fixed top-4 right-4 z-50 bg-success text-white px-4 py-2 rounded shadow-lg">
        {{ session('message') }}
    </div>
    @endif

    <!-- Barre de recherche et filtre -->
    <form method="GET" class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Rechercher un inventaire..."
            class="input input-bordered w-full md:w-1/3" />

        <div class="flex items-center gap-2">
            <label class="text-sm">Afficher</label>
            <select name="perPage" onchange="this.form.submit()" class="select select-sm select-bordered">
                <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
            </select>
            <span class="text-sm">par page</span>
        </div>

        <button type="submit" class="btn btn-sm">Rechercher</button>
        <button type="button" class="btn btn-primary btn-sm" wire:click="openModal">+ Ajouter</button>
    </form>

    <!-- Tableau des produits -->
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
    <thead class="bg-base-200">
        <tr>
            <th>#</th>
            <th>Cuve</th>
            <th>Date</th>
            <th>Initial</th>
            <th>Entrée</th>
            <th>Sortie</th>
            <th>Théorique</th>
            <th>Réel</th>
            <th>Écart</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($inventaires as $index => $inv)
        <tr>
            <td>{{ $loop->iteration + ($inventaires->currentPage() - 1) * $inventaires->perPage() }}</td>
            <td>{{ $inv->cuve->nom ?? 'N/A' }}</td>
            <td>{{ $inv->date }}</td>
            <td>{{ $inv->stock_initial }}</td>
            <td>{{ $inv->entree }}</td>
            <td>{{ $inv->sortie }}</td>
            <td>{{ $inv->stock_theorique }}</td>
            <td>{{ $inv->stock_reel }}</td>
            <td class="{{ $inv->ecart != 0 ? 'text-red-600 font-bold' : 'text-green-600' }}">{{ $inv->ecart }}</td>
            <td class="text-center space-x-2">
                <button wire:click="openModal({{ $inv->id }})" class="btn btn-xs btn-warning">Modifier</button>
                <button wire:click="delete({{ $inv->id }})" class="btn btn-xs btn-error"
                        onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
            </td>
        </tr>
        @empty
        <tr><td colspan="10" class="text-center">Aucun inventaire trouvé.</td></tr>
        @endforelse
    </tbody>
</table>

    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $inventaires->appends(['search' => request('search'), 'perPage' => request('perPage')])->links() }}
    </div>

    <!-- Modal animé -->
    <div
        wire:ignore.self
        x-data="{ show: @entangle('showModal') }"
        x-show="show"
        x-transition.opacity
        class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
        <div
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.outside="show = false"
            class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg transform transition-all dark:bg-gray-800">
            <h2 class="text-lg font-semibold mb-4">{{ $isEdit ? 'Modifier' : 'Ajouter' }} un inventaire</h2>

            <div class="space-y-4">
                 <div>
                        <label class="block text-sm">Cuve</label>
                        <select wire:model="cuve_id" class="w-full border p-2 rounded">
                            <option value="">Sélectionner...</option>
                            @foreach ($cuves as $cuve)
                                <option value="{{ $cuve->id }}">{{ $cuve->nom }}</option>
                            @endforeach
                        </select>
                        @error('cuve_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

              <div>
                        <label class="block text-sm">Date</label>
                        <input type="date" wire:model="date" class="w-full border p-2 rounded" />
                        @error('date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm">Stock réel</label>
                        <input type="number" wire:model="stock_reel" step="0.01" class="w-full border p-2 rounded" />
                        @error('stock_reel') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button class="btn" wire:click="$set('showModal', false)">Annuler</button>
                <button class="btn btn-primary" wire:click="save">{{ $isEdit ? 'Mettre à jour' : 'Créer' }}</button>
            </div>
        </div>
    </div>
</div>
