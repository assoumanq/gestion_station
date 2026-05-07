<div class= "p-4">

    
    @if(session()->has('message'))
    <div
        x-data= "{ show : true } "
        x-init= "setTimeout(() => show = false, 3000) "
        x-show= "show"
        x-transition
        class= "fixed top-4 right-4 z-50 bg-success text-white px-4 py-2 rounded shadow-lg"
    >
        {{ session('message') }}
    </div>
    @endif

   
    <div class= "mb-4 flex justify-end">
        <button class= "btn btn-primary " wire:click="$set('showModal', true)">+ Nouvelle facture</button>
    </div>

    {{-- Tableau des factures --}}
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table table-zebra">
            <thead class="bg-base-200">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Total HT</th>
                    <th>TVA</th>
                    <th>Total TTC</th>
                    <th>Statut</th>
                    <th class= "text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($factures as $facture)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $facture->client->nom ?? '—' }}</td>
                    <td>{{ \Carbon\Carbon ::parse($facture->date_facture)->format('d/m/Y') }}</td>
                    <td>{{ number_format($facture->total_ht, 0, ',', '') }} FCFA</td>
                    <td>{{ number_format($facture->tva, 0, ',', '') }} FCFA</td>
                    <td>{{ number_format($facture->total_ttc, 0, ',', '') }} FCFA</td>
                    <td>
                        <span class= "capitalize ">{{ str_replace('_', '' , $facture->statut) }}</span>
                    </td>
                    <td class= "text-center space-x-2">
                        <button
                            class="btn btn-xs btn-info"
                            wire:click= "ouvrirPaiement({{ $facture->id }})"
                        >
                            Paiement
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan= "8" class="text-center py-6 text-gray-500">Aucune facture trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

   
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
            <h2 class= "text-lg font-semibold mb-4 ">Nouvelle facture</h2>

            <form wire:submit.prevent="enregistrerFacture" class="space-y-4">

              
                <div>
                    <label class="label" for="client_id">Client</label>
                    <select wire:model.defer= "client_id " id= "client_id" class= "select select-bordered w-full ">
                        <option value= "">-- Choisir un client --</option>
                        @foreach($clients as $client)
                            <option value= "{{ $client->id }}">{{ $client->nom }}</option>
                        @endforeach
                    </select>
                    @error("client_id") <span class= "text-red-500 text-sm ">{{ $message }}</span> @enderror
                </div>

                {{-- Date facture --}}
                <div>
                    <label class= "label" for="date_facture">Date de la facture</label>
                    <input type= "date " wire:model.defer="date_facture" id= "date_facture" class= "input input-bordered w-full" />
                    @error('date_facture') <span class= "text-red-500 text-sm ">{{ $message }}</span> @enderror
                </div>

                
                <div>
                    <label class= "label">Lignes</label>
                    <table class= "table w-full mb-4">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Prix Unitaire</th>
                                <th>Total</th>
                                <th class= "text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lignes as $index => $ligne)
                            <tr>
                                <td>
                                    <select
                                        wire:model= "lignes.{{ $index }}.product_id"
                                      class= "select select-bordered w-full"
                                    >
                                        <option value= "">-- Choisir --</option>
                                        @foreach($produits as $produit)
                                            <option value="{{ $produit->id }}">{{ $produit->nom }}</option>
                                        @endforeach
                                    </select>
                                    @error("lignes.{$index}.product_id "") <span class= "text-red-500 text-xs ">{{ $message }}</span> @enderror
                                </td>
                                <td>
                                    <input
                                        type= "number"
                                        min= "1"
                                        wire:model="lignes.{{ $index }}.quantite"
                                        class="input input-bordered w-20"
                                    />
                                    @error("lignes.{$index}.quantite") <span class= "ext-red-500 text-xs ">{{ $message }}</span> @enderror
                                </td>
                                <td>
                                    <input
                                        type= "number"
                                        min= "0"
                                        wire:model="lignes.{{ $index }}.prix_unitaire "
                                        class= "input input-bordered w-24 "
                                    />
                                    @error("lignes.{$index}.prix_unitaire") <span class= "text-red-500 text-xs ">{{ $message }}</span> @enderror
                                </td>
                                <td>
                                    {{ number_format(($ligne['quantite'] ?? 0) * ($ligne['prix_unitaire'] ?? 0), 0, ',', '') }} FCFA
                                </td>
                                <td class= "text-center ">
                                    @if(count($lignes) > 1)
                                    <button type= "button " class="btn btn-error btn-xs " wire:click= "supprimerLigne({{ $index }})">X</button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <button type= "button" class="btn btn-sm btn-outline" wire:click= "ajouterLigne ">+ Ajouter une ligne</button>
                </div>

               
                <div class="flex justify-end gap-8 mt-4 text-right">
                    <div>
                        <div class= "font-semibold ">Total HT :</div>
                        <div>{{ number_format($total_ht, 0, ',', '') }} FCFA</div>
                    </div>
                    <div>
                        <div class= "font-semibold">TVA (18%) :</div>
                        <div>{{ number_format($tva, 0, ',', '') }} FCFA</div>
                    </div>
                    <div>
                        <div class= "font-semibold">Total TTC :</div>
                        <div>{{ number_format($total_ttc, 0, ',', '') }} FCFA</div>
                    </div>
                </div>

                {{-- Boutons --}}
                <div class= "mt-6 flex justify-end gap-2">
                    <button type= "button" class= "btn" wire:click= "$set('showModal', false) ">Annuler</button>
                    <button type= "submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

   
    <div
        Wire:ignore.self
        x-data= "{ show : @entangle('paiementModal') }"
        x-show= "show "
        x-transition.opacity
        class= "fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 "
    >
    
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
        >
            <h2 class= "text-lg font-semibold mb-4">Enregistrer un paiement</h2>

            <form wire:submit.prevent= "enregistrerPaiement " class= "space-y-4 ">
                <div>
                    <label class= "label" for="montant_paiement">Montant</label>
                    <input
                        type= "number"
                        min="0.01"
                        step= "0.01 "
                        wire:model.defer= "montant_paiement"
                        id= "montant_paiement"
                        class="input input-bordered w-full"
                    />
                    @error('montant_paiement') <span class= 'text-red-500 text-sm'>{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class= "label" for="methode_paiement">Méthode de paiement</label>
                    <select wire:model.defer="methode_paiement" id="methode_paiement" class= »select select-bordered w-full »>
                        <option value= "espèces">Espèces</option>
                        <option value= "carte">Carte</option>
                        <option value= "virement ">Virement</option>
                    </select>
                    @error('methode_paiement') <span class= "text-red-500 text-sm ">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class= "label" for="date_paiement">Date de paiement</label>
                    <input
                        type= "date"
                        wire:model.defer= "date_paiement"
                        id="date_paiement"
                        class="input input-bordered w-full"
                    />
                    @error('date_paiement') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class= "mt-6 flex justify-end gap-2">
                    <button type="button" class="btn" wire:click="$set('paiementModal', false)">Annuler</button>
                    <button type= "submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
