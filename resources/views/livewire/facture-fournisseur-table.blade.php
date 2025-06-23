@php_check_syntaxuse Illuminate\Support\Str;
@endphp

<div class="p-4">
    <!-- Barre de recherche et filtre par page -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
        <input
            type="text"
            wire:model.debounce.500ms="search"
            placeholder="Rechercher une facture..."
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
        <button type="submit" class="btn btn-sm">Rechercher</button>
        
        
    </div>
    
    <!-- Tableau des utilisateurs -->
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                    <th>#</th>
                    <th>Fournisseur</th>
                    <th>Date</th>
                    <th>Montant TTC</th>
                    <th>Statut</th>
                    
                   
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($factures as $f)
                    <tr>
                        

                        <!-- Avatar + Nom -->
                       
                        <td class="text-sm text-gray-700">{{ $f->numero }}</td>

                        <td>
                            <div class="flex items-center gap-3">
                                <div class="avatar">
                                     <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                    {{ Str::ucfirst(Str::substr($f->fournisseur->nom, 0, 1))}}
                                    </span>
                                </span>
                                </div>
                                <div>
                                <div class="font-semibold">{{ $f->fournisseur->nom }}</div>
                               
                                </div>
                            </div>
                        </td>
                        <!-- Email -->
                        <td class="text-sm text-gray-700">
                        {{ $f->date_facture }}

                        </td>
                        <td class="text-sm text-gray-700">
                        {{ $f->montant_ttc }}

                        </td>
                        <td class="text-sm text-gray-700">
                        {{ $f->statut }}

                        </td>

                        <!-- Rôle -->
                       
                        <!-- Actions -->
                        <td class="text-center">
                            
                            <a href= "{{ url('/factures-fournisseur/' . $f->id) }} " class="btn btn-xs btn-outline btn-info">Voir</a>
                        <button wire:click="supprimerFacture({{$f->id}})"class="btn btn-xs btn-error"  onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </td>
                </tr>

                           
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Aucune facture trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $factures->links() }}
    </div>
</div>
