<div class= "max-w-4xl mx-auto p-4 ">
    <h2 class= "text-xl font-semibold mb-4 ">
        @if($commande) Détail de la Commande @else Nouvelle Commande @endif
    </h2>

    <form wire:submit.prevent= "enregistrerCommande ">
        @if( !$commande)
            <label class= "block mb-1 ">Fournisseur</label>
            <select wire:model= "fournisseur_id" class= "border rounded w-full mb-4">
                <option value= "">-- Choisir --</option>
                @foreach($fournisseurs as $fournisseur)
                    <option value= "{{ $fournisseur->id }} ">{{ $fournisseur->nom }} {{ $fournisseur->prenom }}</option>
                @endforeach
            </select>
        @else
            <p><strong>Fournisseur :</strong> {{ $commande->fournisseur->nom }} {{ $commande->fournisseur->prenom }}</p>
        @endif

        <div class= "mb-4 ">
            <p><strong>Numéro :</strong> {{ $numero_commande }}</p>
            <label><strong>Date Commande </strong></label>
    @if($commande)
    <p>{{\Carbon\Carbon::parse($date_commande)->format('d/m/Y')}}</p>
    @else
    <input type= "date" wire:model="date_commande" class="border rounded w-full mb-1">
    @endif
        </div>
        @if( !$commande)
        <div class="my-4">
        <h3 class="font-semibold">Lignes</h3>
        @foreach($lignes as $index => $ligne)
            <div class="border p-2 my-1">
                <p>{{ $ligne['description'] }} - {{ $ligne['quantite'] }} x {{ $ligne['prix_unitaire'] }} €</p>
                <button type="button" wire:click="removeLigne({{ $index }})" class="text-red-500 text-sm">Supprimer</button>
            </div>
        @endforeach

        <div class="mt-4">
            <input type="text" wire:model="description" placeholder="Description " class="border rounded px-2 mb-1">
            <input type="number" wire:model="quantite" placeholder= "Quantité " class="border rounded px-2 mb-1">
            <input type="number" wire:model="prix_unitaire" placeholder="Prix Unit. " class="border rounded px-2 mb-1">
            <button type="button" wire:click="addLigne" class="bg-blue-500 text-white px-2 py-1 rounded">Ajouter Ligne</button>
        </div>
    </div>
    @endif
    @if($commande)
    <div class= "my-4">
        
        @foreach($lignes as $ligne)
            <div class="border p-2 my-1">
                <p><strong>Description :</strong> {{ $ligne['description'] }}</p>
                <p><strong>Quantité :</strong> {{ $ligne['quantite'] }}</p>
                <p><strong>Prix unitaire :</strong> {{ $ligne['prix_unitaire'] }} fcfa</p>
                <p><strong>Montant HT :</strong> {{ $ligne['montant_ht'] }} fca</p>
                <p><strong>Montant TVA :</strong> {{ $ligne['montant_tva'] }} fcfa</p>
                <p><strong>Montant TTC :</strong> {{ $ligne['montant_ttc'] }} fcfa</p>
            </div>
        @endforeach
    </div>
    @endif
       
  
        @if($commande)
        @if($statut !== 'facturée')
            <div class= "mb-4 ">
                <h3 class= "font-semibold mb-2 ">Changer le statut</h3>
                <div class= "flex flex-wrap gap-2 ">
                    @php
                        $statuts = ['brouillon', 'validée', 'partiellement livrée', 'livrée', 'annulée', 'facturée'] ;
                    @endphp
                    @foreach($statuts as $statutOption)
                        <button 
                            type= "button" 
                            wire:click= "changerStatut('{{ $statutOption }}') "
                            class= "px-3 py-1 rounded 
                                {{ $statut === $statutOption ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800' }} ">
                            {{ ucfirst($statutOption) }}
                        </button>
                    @endforeach
                </div>
                <p class= "mt-3 "><strong>Statut actuel :</strong> {{ ucfirst($statut) }}</p>
            </div>

           
                <button 
                    type= "button" 
                    wire:click= "genererFacture" 
                    class="bg-blue-500 text-white px-2 py-1 rounded">
                    Générer la facture depuis cette commande
                </button>
            @endif
            <p class= "mt-3 "><strong>Statut actuel :</strong> {{ ucfirst($statut) }}</p>
        @else
            <button type= "submit" style="display:block !important; background:green; color:white; font-size: 20px;">
                Enregistrer la commande
            </button>
        @endif
        
          
            
        @if(session()->has('message'))
            <div class= "mt-4 p-3 bg-green-200 text-green-800 rounded">
                {{ session('message') }}
            </div>
        @endif
        @if(session()->has('error'))
            <div class= "mt-4 p-3 bg-red-200 text-red-800 rounded ">
                {{ session('error') }}
            </div>
        @endif
    </form>
</div>

