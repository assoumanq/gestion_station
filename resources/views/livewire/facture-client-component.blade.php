

<div>
<div class="space-y-4">
 
        <div class="flex items-center justify-between">
       
@if(!$formVisible)
            <h1 class="text-xl font-semibold">Liste des factures</h1>
            <button wire:click="afficherFormulaire" class="btn btn-success mb-3 "><flux-button icon="plus" color="success">Ajoutter Facture</flux-button></button>
        </div>


    
        @if(session('success'))
        <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif



        <div class="overflow-x-auto">
            <livewire:facture-table></livewire:facture-table>
        </div>


    </div>


@else
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="font-semibold">@if($facture) Détail de la Facture @else Nouvelle Facture @endif</h2>
    <form wire:submit.prevent="{{ $facture ? 'effectuerPaiement' : 'enregistrerFacture'}}">
        @if( !$facture)
        <label class="block">Client</label>
        <select wire:model="client_id" class="border rounded w-full mb-2">
            <option value=" ">-- Choisir --</option>
            @foreach($clients as $client)
            <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
            @endforeach
        </select>
        @endif
        <div class="border p-2 my-1">

            <p><strong>Numéro : {{ $numero_facture }}</strong></p>
            <label><strong>Date Facture </strong></label>
            @if($facture)
            <p>{{\Carbon\Carbon::parse($date_facture)->format('d/m/Y')}}</p>
            @else
            <input type="date" wire:model="date_facture" class="border rounded w-full mb-1">
            @endif
        </div>
        @if( !$facture)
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
                <input type="number" wire:model="quantite" placeholder="Quantité " class="border rounded px-2 mb-1">
                <input type="number" wire:model="prix_unitaire" placeholder="Prix Unit. " class="border rounded px-2 mb-1">
                <button type="button" wire:click="addLigne"  class="btn btn-xs btn-outline btn-blue">  Ajouter Ligne</button>
            </div>
        </div>
        @endif
        @if($facture)
        <div class="my-4">

            @foreach($lignes as $ligne)
            <div class="border p-2 my-1">
                <p><strong>Description :</strong> {{ $ligne['description'] }}</p>
                <p><strong>Quantité :</strong> {{ $ligne['quantite'] }}</p>
                <p><strong>Prix unitaire :</strong> {{ $ligne['prix_unitaire'] }} €</p>
                <p><strong>Montant TTC :</strong> {{ $ligne['montant_ttc'] }} €</p>
            </div>
            @endforeach
        </div>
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
            <select wire:model="mode_paiement" class="border rounded w-full mb-1">
                <option value="">-- Choisir mode de paiement --</option>
                <option value="carte">Carte bancaire</option>
                <option value="espece">Espece</option>
                <option value="virement">Virement</option>
            </select>
            <input type="date" wire:model="date_paiement" class="border rounded w-full mb-1">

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
</div>
    @endif
    @if (session()->has('message'))
    <div class="text-green-600 mt-4">{{ session('message') }}</div>
    @endif
    @if (session()->has('error'))
    <div class="text-red-600 mt-4">{{ session('error') }}</div>
    @endif

</div>

