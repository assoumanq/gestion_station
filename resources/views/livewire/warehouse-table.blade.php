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
            placeholder="Rechercher un entrepot..."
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
                    <th>Nom</th>
                    <th>Emplacement</th>
                   
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wareHouses as $index => $wareHouse)
                <tr>
                    <td>{{ $loop->iteration + ($wareHouses->currentPage() - 1) * $wareHouses->perPage() }}</td>
                    <td>
                        <div class="font-semibold">{{ $wareHouse->nom }}</div>
                        
                    </td>
                    <td>{{ ($wareHouse->emplacement) }}</td>
                    <td class="text-center space-x-2">
                        <button wire:click="openModal({{ $wareHouse->id }})" class="btn btn-xs btn-warning">Modifier</button>
                        <button wire:click="delete({{ $wareHouse->id }})" class="btn btn-xs btn-error"
                            onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500">Aucun entrepot trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $wareHouses->appends(['search' => request('search'), 'perPage' => request('perPage')])->links() }}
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
            <h2 class="text-lg font-semibold mb-4">{{ $isEdit ? 'Modifier' : 'Ajouter' }} un entrepot</h2>

            <div class="space-y-4">
                <div>
                    <label class="label">Nom</label>
                    <input type="text" wire:model.defer="nom" class="input input-bordered w-full">
                    @error('nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

               
                
                    <div>
                        <label class="label">Emplacement</label>
                        <input type="text" wire:model.defer="emplacement" class="input input-bordered w-full">
                        @error('emplacement') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                

               
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button class="btn" wire:click="$set('showModal', false)">Annuler</button>
                <button class="btn btn-primary" wire:click="save">{{ $isEdit ? 'Mettre à jour' : 'Créer' }}</button>
            </div>
        </div>
    </div>
</div>
