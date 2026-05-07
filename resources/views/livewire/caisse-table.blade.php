

<div class="p-4">
    <!-- Barre de recherche et filtre par page -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <input
            type="text"
            wire:model.debounce.500ms="search"
            placeholder="Recherche dans la caisse..."
            class="input input-bordered w-full md:w-1/3"
        />

        <div class="flex items-center gap-2">
            <label class="text-sm">Afficher</label>
            <select wire:model="perPage" class="select select-sm select-bordered">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
            </select>
            <span class="text-sm">par page</span>
        </div>
        
    </div>
    
    <!-- Tableau des utilisateurs -->

<div class="mb-2">
    <div class="text-sm text-gray-600">
        Montant attendu aujourd'hui :
        <span class="font-bold text-blue-600">
            {{number_format($montantDuJour,2, ',',' ')}}FCFA</span>
</div>
</div>
    
<div class="mb-4">
    <button wire:click="openModal"
    class="btn btn-primary">
    Voir Ecart
</button>
</div>


    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                    
                    <th>Date</th>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Type</th>
                    <th>Solde</th>
                    
                </tr>
            </thead>
            <tbody>
                @forelse($caisses as $index=>$caisse)
                    <tr >
                        

                        <!-- Avatar + Nom -->
                       
                       

                        
                        <td> {{$caisse->created_at->format('d/m/Y H:i')}}</td>
                        
                    
                    <td><div class="font-semibold">{{ $caisse->description}}</div></td>
                    
                    <td> {{number_format($caisse->montant,2,',',' ')}}</td>

<td @class([
    'text-green-600 font-bold' => $caisse->type === 'entree',
    'text-red-600 font-bold'   => $caisse->type === 'sortie',
    'text-blue-600 font-bold'  => $caisse->type === 'info',
])>
    {{ ucfirst($caisse->type) }}
</td>

<td> {{number_format($caisse->solde,2,',',' ')}}</td>

                        
                

                           
                        
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">Aucune caisse trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4 flex justify-center">
        {{$caisses->links()}}
</div>
    @if($showModal)
<div class="fixed inset-0 flex items-center justify-center bg-transparent z-50">
    <div class="bg-white p-6 rounded-lg w-full max-w-md shadow-lg">
        <h2 class="text-lg font-bold mb-4">Remise de caisse</h2>

        <div class="mb-4">
            <label class="block text-sm font-medium">Montant attendu</label>
            <input type="text" class="input input-bordered w-full" wire:model="montantAttendu" readonly>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Montant remis</label>
            <input type="number" class="input input-bordered w-full" wire:model="montantRemis">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Manquant</label>
            <input type="text" class="input input-bordered w-full" wire:model="manquant" readonly>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Surplus</label>
            <input type="text" class="input input-bordered w-full" wire:model="surplus" readonly>
        </div>

        <div class="flex justify-end gap-2">
            <button wire:click="validerRemise" class="btn btn-success">Valider</button>
            <button wire:click="$set('showModal', false)" class="btn btn-outline">Annuler</button>
        </div>
    </div>
</div>
@endif


    
</div>