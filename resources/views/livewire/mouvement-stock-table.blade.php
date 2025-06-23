<div class="p-4">
    <!-- Barre de recherche et filtre par page -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <input
            type="text"
            wire:model.debounce.500ms="search"
            placeholder="Rechercher un mouvement..."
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
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                    <th>#</th>
                    <th>Produit</th>
                    <th>Entrepot</th>
                    <th>Type</th>
                    <th>Quantite</th>
                    <th>Motif</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mouvements as $index=>$mouvement)
                    <tr>
                        

                        <!-- Avatar + Nom -->
                       
                        <td>{{ $loop->iteration + ($mouvements->currentPage() - 1) * $mouvements->perPage() }}</td>

                        <td>
                        <div class="font-semibold">{{ $mouvement->product->nom  ?? 'N/A'}}</div>
                        
                    </td>
                    <td><div class="font-semibold">{{ $mouvement->warehouse->nom  ?? 'N/A'}}</div></td>
                    <td>
                    @if($mouvement->type==='entree')
                    <span class="text-grren-600 font-semibold">Entrée</span>
                    @elseif($mouvement->type==='sortie')
                    <span class="text-red-600 font-semibold">Sortie</span>
                    @else
                    {{$mouvement->type}}
                    @endif
</td>
<td> {{$mouvement->quantite}}</td>
<td> {{$mouvement->motif}}</td>
<td> {{$mouvement->created_at->format('d/m/Y H:i')}}</td>
                        
                </tr>

                           
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">Aucun mouvement trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $mouvements->links() }}
    </div>
</div>
