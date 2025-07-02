
<div class="p-4">
@if($errorMessage)
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
    {{$errorMessage}}
</div>
@endif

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
            placeholder="Rechercher un salaire..."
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
                    <th>heure travaillees</th>
                    <th>Employe</th>
                    <th>Horaire</th>
                    <th>Salaire Mensuel</th>
                    <th>Mois</th>

                   
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salaires as $index => $salaire)
                    <tr>
                      

                    <td>{{ $loop->iteration + ($salaires->currentPage() - 1) * $salaires->perPage() }}</td>
                        <!-- Avatar + Nom -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="avatar">
                                    
                                </div>
                                <div>
                                <div class="font-semibold">{{ $salaire->heure_travaillees }}</div>
                               
                                </div>
                            </div>
                        </td>
                        <td class="text-sm text-gray-700">{{ $salaire->employe->nom?? 'Non assignée' }}</td>


                        <!-- Email -->
                       
                        <td class="text-sm text-gray-700">{{ $salaire->taux_horaire }}</td>
                        <td class="text-sm text-gray-700">{{ $salaire->salaire_mensuel }}</td>
                        <td class="text-sm text-gray-700">{{ $salaire->mois }}</td>
                        <!-- Rôle -->
                        

                        <!-- Actions -->
                        <td class="text-center space-x-2">
                        <button wire:click="openModal({{ $salaire->id }})" class="btn btn-xs btn-warning">Modifier</button>
                        <button wire:click="delete({{ $salaire->id }})" class="btn btn-xs btn-error"
                            onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Aucune salaire trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $salaires->appends(['search' => request('search'), 'perPage' => request('perPage')])->links() }}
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
            <h2 class="text-lg font-semibold mb-4">{{ $isEdit ? 'Modifier' : 'Ajouter' }} un salaire</h2>

            <div class="space-y-4">
                <div>
                    <label class="label">heure travaillees</label>
                    <input type="number" wire:model.defer="heure_travaillees" class="input input-bordered w-full">
                    @error('heure_travaillees') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                <label class="label">Employe</label>
                        <select wire:model.defer="employe_id" class="select select-bordered w-full">
                            <option value="">-- Selectionner --</option>
                @foreach($employes as $employe)
                <option value="{{$employe->id}}">{{$employe->nom}}</option>
                @endforeach
                        </select>
                        @error('employe_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    

                    <div>
                <label for="label">horaire</label>
                <input type="number" wire:model.defer="taux_horaire" class="input input-bordered w-full">
                    @error('taux_horaire') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                <label for="label">Mois</label>
                <input type="date" wire:model.defer="mois" class="input input-bordered w-full">
                    @error('mois') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

</div>
                    <div class="mt-6 flex justify-end gap-2">
                <button class="btn" wire:click="$set('showModal', false)">Annuler</button>
                <button class="btn btn-primary" wire:click="save">{{ $isEdit ? 'Mettre à jour' : 'Créer' }}</button>
            </div>
        </div>
    </div>
</div>