@php use Illuminate\Support\Str;
@endphp

<div class="p-4">
@if(!$formVisible)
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
        <button type="button" wire:click="afficherFormulaire" class="btn btn-primary btn-sm" >+ Ajouter</button>
        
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
                        <td colspan="6" class="text-center py-6 text-gray-500">Aucune facture trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="font-semibold">@if($facture) Détail de la Facture @else Nouvelle Facture @endif</h2>
    <form wire:submit.prevent="{{ $facture ? 'effectuerPaiement' : 'enregistrerFacture'}}">

   
    @if( !$facture)
    <fieldset>
        <legend class="font-semibold mb-2"> Fournisseur</legend>
    <select wire:model="fournisseur_id" class="border rounded w-full mb-2">
        <option value= "">-- Choisir --</option>
        @foreach($fournisseurs as $fournisseur)
            <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }} {{ $fournisseur->prenom }}</option>
        @endforeach
    </select>
    @error('fournisseur_id')<span class="text-red-500 text-sm">{{$message}}</span>
    @enderror
</fieldset>
    @endif
    <fieldset>
    <legend class="font-seminold mb-2">Informations facture</legend>
    <p><strong>Numéro : {{ $numero_facture }}</strong></p>
    <label><strong>Date Facture </strong></label>
    @if($facture)
    <p>{{\Carbon\Carbon::parse($date_facture)->format('d/m/Y')}}</p>
    @else
    <input type= "date" wire:model="date_facture" class="border rounded w-full mb-1">
    @error('date_facture')<span class="text-red-500 text-sm">{{$message}}</span>
    @enderror
    @endif
</fieldset>


    @if( !$facture)
    <fieldset>
    <div class="my-4">
        <legend class="font-semibold mb-2">Lignes</legend>
        @foreach($lignes as $index => $ligne)
            <div class="flex justify-between items-center p-2 mb-1 border rounded bg-gray-50">
                <p>{{ $ligne['description'] }} - {{ $ligne['quantite'] }} x {{ $ligne['prix_unitaire'] }} €</p>
                <button type="button" wire:click="removeLigne({{ $index }})" class="text-red-500 text-sm hover:underline">Supprimer</button>
            </div>
        @endforeach
<div class="space-y-2">
    <input 
        type="text" 
        wire:model="description" 
        placeholder="Description produit" 
        class="inut input-bordered w-full"
    />
    @if(!empty($description))
        <ul class="bg-blue-100 text-gray-800 rounded max-h-40 overflow-y-auto shadow-sm">
            @foreach($this->suggestions as $product)
                    <li 
                        wire:click="selectionnerProduit({{ $product['id'] }})" 
                        class="px-2 py-1 hover:bg-blue-100 cursor-pointer text-sm"
                    >
                        {{ $product['nom'] }} — {{number_format($product['prix_vente'],2, ',' ,' ')}} FCFA
                    </li>
                
            @endforeach
        </ul>
    @endif


            <input type="number" wire:model="quantite" placeholder= "Quantité " class="inut input-bordered w-full">
            <input type="number" wire:model="prix_unitaire" placeholder="Prix Unit. " class="inut input-bordered w-full">
            <button type="button" wire:click="addLigne" class="btn btn-sm btn-outline btn-blue w-full">Ajouter Ligne</button>
        
    </div>
</fieldset>
        
    @endif
    @if($facture)
    <fieldset>
        <legend class="font-semibold mb-2">Résumé</legend>
        @foreach($lignes as $ligne)
            <div class="border p-2 my-1">
                <p><strong>Description :</strong> {{ $ligne['description'] }}</p>
                <p><strong>Quantité :</strong> {{ $ligne['quantite'] }}</p>
                <p><strong>Prix unitaire :</strong> {{ $ligne['prix_unitaire'] }} €</p>
                <p><strong>Montant TTC :</strong> {{ $ligne['montant_ttc'] }} €</p>
            </div>
        @endforeach
</fieldset>
    @endif

   
    <div class="my-2">
    <div class="border p-2 my-1">
        <p><strong> HT : {{ $montant_ht }} FCFA</strong></p>
        <p><strong>TVA : {{ $montant_tva }} FCFA</strong></p>
        <p><strong>TTC : {{ $montant_ttc }} FCFA</strong></p>
    </div>

</div>
    @if( !$facture)
<input type="hidden" wire:model="statut">
        <button type="submit" class="btn btn-xs btn-outline btn-info">Enregistrer la facture</button>
   @endif
        @if($facture && $reste_a_payer > 0)
        
        <div class="mt-4">
            <h3 class="font-semibold">Effectuer un paiement</h3>
            <input type="number" wire:model="montant_paiement" placeholder="Montant" class="border rounded w-full mb-1">
            <select wire:model= "mode_paiement" class="border rounded w-full mb-1">
            <option value="">-- Choisir mode de paiement --</option>
            <option value="carte">Carte bancaire</option>
            <option value="espece">Espece</option>
            <option value="virement">Virement</option>
</select>
            <input type= "date" wire:model="date_paiement" class="border rounded w-full mb-1">
            
            <button type="submit" class="btn btn-xs btn-outline btn-success">Payer</button>
        </div>
        @endif
@if($facture)
        <div class="mt-2">
        <div class="border p-2 my-1">
            <p><strong>Montant payé : {{ $montant_paye }} FCFA</strong></p>
            <p><strong>Reste à payer : {{ $reste_a_payer }} FCFA</strong></p>
            <p><strong>Statut : {{ $facture->statut }}</strong></p>
        </div>
</div>
    @endif
</form>
@endif
@if (session()->has('message'))
    <div class="text-green-600 mt-4">{{ session('message') }}</div>
@endif
@if (session()->has('error'))
    <div class="text-red-600 mt-4">{{ session('error') }}</div>
@endif

</div>
