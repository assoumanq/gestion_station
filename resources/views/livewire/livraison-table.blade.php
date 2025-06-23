@php_check_syntaxuse Illuminate\Support\Str;
@endphp
<div class="p-4">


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
    <!-- Barre de recherche et filtre par page -->
    <form method="GET" class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <input
            type="text"
            wire:model.debounce.500ms="search"
            placeholder="Rechercher une livraison..."
            class="input input-bordered w-full md:w-1/3"
        />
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

    <!-- Tableau des utilisateurs -->
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                    <th>#</th>
                    <th>Quantite</th>
                    <th>Cuve</th>
                    <th>Date</th>

                   
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($livraisons as $index => $livraison)
                    <tr>
                      

                    <td>{{ $loop->iteration + ($livraisons->currentPage() - 1) * $livraisons->perPage() }}</td>
                        <!-- Avatar + Nom -->
                        <td>
                            
                                <div>
                                <div class="font-semibold">{{ $livraison->quantite }}</div>
                               
                                </div>
                            </div>
                        </td>
                        <td class="text-sm text-gray-700">{{ $livraison->cuve->nom?? 'Non assignée' }}</td>


                        <!-- Email -->
                        <td class="text-sm text-gray-700">{{ $livraison->date_livraison }}</td>

                        <!-- Rôle -->
                        

                        <!-- Actions -->
                        <td class="text-center space-x-2">
                        <button wire:click="openModal({{ $livraison->id }})" class="btn btn-xs btn-warning">Modifier</button>
                        <button wire:click="delete({{ $livraison->id }})" class="btn btn-xs btn-error"
                            onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Aucune livraison trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $livraisons->appends(['search' => request('search'), 'perPage' => request('perPage')])->links() }}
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
            <h2 class="text-lg font-semibold mb-4">{{ $isEdit ? 'Modifier' : 'Ajouter' }} une livraison</h2>

            <div class="space-y-4">
            <div>
                        <label class="label">Quantite</label>
                        <input type="number" wire:model.defer="quantite" class="input input-bordered w-full">
                        @error('quantite') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                <div>
                <label class="label">Cuve</label>
                        <select wire:model.defer="cuve_id" class="select select-bordered w-full">
                            <option value="">-- Selectionner --</option>
                @foreach($cuves as $cuve)
                <option value="{{$cuve->id}}">{{$cuve->nom}}</option>
                @endforeach
                        </select>
                        @error('cuve_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for= "date_livraison" class="block mb-1 font-medium">Date de livraison</label>
                        <input type="date" wire:model.defer="date_livraison" id="date_livraison" class= "input input-bordered w-full" />
                        @error('date_livraison') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

</div>
                    <div class="mt-6 flex justify-end gap-2">
                <button class="btn" wire:click="$set('showModal', false)">Annuler</button>
                <button class="btn btn-primary" wire:click="save">{{ $isEdit ? 'Mettre à jour' : 'Créer' }}</button>
            </div>
        </div>
    </div>
</div>