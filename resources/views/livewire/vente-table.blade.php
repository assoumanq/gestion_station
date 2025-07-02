<div class= "p-4">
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
            placeholder="Rechercher une vente..."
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
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                    <th>#</th>
                    <th>Pompe</th>
                    <th>Employe</th>
                    <th>Date</th>
                    <th>Litres</th>
                    <th>Debut</th>
                    <th>Fin</th>
                    <th>Montant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($ventes as $vente)
            <tr>
                        <td>{{ $loop->iteration + ($ventes->currentPage() - 1) * $ventes->perPage() }}</td>
                        <td>{{ $vente->pompe->nom ?? 'N/A' }}</td>
                        <td>{{ $vente->employe->nom ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon ::parse($vente->date_vente)->format('d/m/Y') }}</td>
                        <td>{{ number_format($vente->quantite, 2, ',', ' ') }}</td>
                        <td>{{ $vente->index_ouverture }}</td>
                        <td>{{ $vente->index_fermeture }}</td>
                        <td>{{ $vente->montant }}</td>
                        <td class="text-center space-x-2">
                        <button wire:click="openModal({{ $vente->id }})" class="btn btn-xs btn-warning">Modifier</button>
                        <button wire:click="delete({{ $vente->id }})" class="btn btn-xs btn-error"
                            onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Aucune vente trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $ventes->appends(['search' => request('search'), 'perPage' => request('perPage')])->links() }}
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
            <h2 class="text-lg font-semibold mb-4">{{ $isEdit ? 'Modifier' : 'Ajouter' }} une vente</h2>

            <div class="space-y-4">
            <div>
            <div>
                        <label for= "pompe_id" class= "block mb-1 font-medium ">Pompe</label>
                        <select wire:model.lazy="pompe_id" id= "pompe_id" class= "select select-bordered w-full">
                            <option value= "">-- Choisir une pompe --</option>
                            @foreach($pompes as $pompe)
                                <option value= "{{ $pompe->id }}">{{ $pompe->nom }}</option>
                            @endforeach
                        </select>
                        @if($pompe_id)
                        @php
                        $pompe=App\Models\Pompe::with('cuve')->find($pompe_id);
                        @endphp
                         @if($pompe && $pompe->cuve)
                         <div class="text-sm text-gray-600 mt-2">
                         Cuve:
                         <strong>{{$pompe->cuve->nom}}</strong>
                         Stock actuel :
                         <strong>{{number_format($pompe->cuve->stock_actuel,2,',','')}}L</strong>
</div>
@endif
@endif
                        @error('pompe_id') <span class= "text-red-600 text-sm">{{ $message }}</span> @enderror
                       
                    </div>
                    <div>
    <label for="employe_id" class="block mb-1 font-medium">Employé</label>
    <select wire:model="employe_id" id="employe_id" class="select select-bordered w-full">
        <option value= "">-- Choisir un employé --</option>
        @foreach(\App\Models\Employe ::all() as $employe)
            <option value="{{ $employe->id }}">{{ $employe->nom }}</option>
        @endforeach
    </select>
    @error('employe_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>

   

    
                    

                    <div>
                        <label for= "date_vente" class="block mb-1 font-medium">Date de vente</label>
                        <input type="date" wire:model.defer="date_vente" id="date_vente" class= "input input-bordered w-full" />
                        @error('date_vente') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    

                    <div>
                        <label  class="block mb-1 font-medium">Index ouverture</label>
                       
                        <input 
                        type="number" 
                        wire:model="index_ouverture" 
                        class="input input-bordered w-full bg-gray-100 text-gray-800" readonly/>
                       
                   
                    <div>
                        <label for= "index_fermeture" class="block mb-1 font-medium">Index fermeture</label>
                        <input type="number" wire:model= "index_fermeture" id="index_fermeture" class= "input input-bordered w-full" min= "0" />
                        @error('index_fermeture') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-2">
                <button class="btn" wire:click="$set('showModal', false)">Annuler</button>
                <button class="btn btn-primary" wire:click="save">{{ $isEdit ? 'Mettre à jour' : 'Créer' }}</button>
            </div>
        </div>
    </div>
</div>


                
