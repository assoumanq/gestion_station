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
            placeholder="Rechercher un shift..."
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

    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                <th>#</th>
                    <th>Employé</th>
                    <th>Pompe</th>
                    <th>Date</th>
                    <th>Heure début</th>
                    <th>Heure fin</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shifts as $index => $shift)
                    <tr>
                        <td>{{ $loop->iteration + ($shifts->currentPage() - 1) * $shifts->perPage() }}</td>
                        <td>{{ $shift->employe->nom ?? 'N/A' }} {{ $shift->employe->prenom ?? '' }}</td>
                        <td>{{ $shift->pompe->nom ?? 'N/A' }} </td>
                        <td>{{ \Carbon\Carbon::parse($shift->date)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::createFromFormat('H:i:s', $shift->heure_debut)->format('H:i') }}</td>
                        <td>{{ \Carbon\Carbon::createFromFormat('H:i:s', $shift->heure_fin)->format('H:i') }}</td>

                        <td class="text-center space-x-2">
                            <button wire:click="openModal({{ $shift->id }})" class="btn btn-xs btn-warning">Modifier</button>
                            <button wire:click="delete({{ $shift->id }})" class="btn btn-xs btn-error" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan= "5" class="text-center py-6 text-gray-500">Aucun shift trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $shifts->appends(['search' => request('search'), 'perPage' => request('perPage')])->links() }}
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
            <h2 class="text-lg font-semibold mb-4">{{ $isEdit ? 'Modifier' : 'Ajouter' }} un produit</h2>

            <div class="space-y-4">
            <div>
                    <label for="employe_id" class="label">Employé</label>
                    <select wire:model.defer="employe_id" id="employe_id" class="select select-bordered w-full">
                        <option value= "">-- Sélectionner un employé --</option>
                        @foreach($employes as $employe)
                            <option value="{{ $employe->id }}">{{ $employe->nom }} {{ $employe->prenom }}</option>
                        @endforeach
                    </select>
                    @error('employe_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
    <label for="pompe_id" class="label">Pompe</label>
    <select wire:model.defer="pompe_id" id="pompe_id" class="select select-bordered w-full">
        <option value= "">-- Sélectionner une pompe --</option>
        @foreach($pompes as $pompe)
            <option value="{{ $pompe->id }}">{{ $pompe->nom }}</option>
        @endforeach
    </select>
    @error('pompe_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div>


                <div>
                    <label for="date" class="label">Date</label>
                    <input type="date" wire:model.defer="date" id="date" class="input input-bordered w-full" />
                    @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="heure_debut" class="label">Heure début</label>
                    <input type="time" wire:model.defer="heure_debut" id="heure_debut" class="input input-bordered w-full" />
                    @error('heure_debut') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="heure_fin" class="label">Heure Fin</label>
                    <input type="time" wire:model.defer="heure_fin" id="heure_fin" class="input input-bordered w-full" />
                    @error('heure_fin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button class="btn" wire:click="$set('showModal', false)">Annuler</button>
                <button class="btn btn-primary" wire:click="save">{{ $isEdit ? 'Mettre à jour' : 'Créer' }}</button>
            </div>
        </div>
    </div>
</div>

