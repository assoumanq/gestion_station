<x-layouts.app :title="__('Dashboard')">
    <div class="space-y-6">
        <div class="flex items-center gap-4">
    <form method="GET" action="{{ route('dashboard') }}">
        <label for="date" class="font-semibold text-gray-700">Sélectionner une date :</label>
        <input 
            type="date" 
            id="date" 
            name="date" 
            value="{{ request('date', \Carbon\Carbon::today()->format('Y-m-d')) }}" 
            class="border rounded px-2 py-1"
        >
        <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Afficher</button>
    </form>
</div>

        <div class="grid gap-4 md :grid-cols-2">
            <div class="p-6 bg-green-100 rounded-2xl shadow-md">
                <h2 class="text-lg font-semibold text-green-700">
                    {{ $central ? "Chiffre d'affaires global (Aujourd'hui)" :"Chiffre d'affaires (Aujourd'hui)" }}
                </h2>
                <p class="text-3xl font-bold text-green-800 mt-2">
                    {{ number_format($globalCA, 0, ',', '') }} FCFA
                </p>
            </div>

            <div class="p-6 bg-blue-100 rounded-2xl shadow-md">
                <h2 class="text-lg font-semibold text-blue-700">
                    {{ $central ? "Litres vendus global" : "Litres vendus" }}
                </h2>
                <p class="text-3xl font-bold text-blue-800 mt-2">
                    {{ number_format($globalLitres, 2, ',', '') }} L
                </p>
            </div>
        </div>

        
        @if($central)
            <div class="grid gap-6 md:grid-cols-2 mt-8">
                <div class="bg-white dark:bg-neutral-800 p-6 rounded-2xl shadow-lg">
                    <h3 class= "text-xl font-semibold mb-4">Chiffre d'affaires par station</h3>
                    <canvas id="caChart"></canvas>
                </div>

                <div class="bg-white dark:bg-neutral-800 p-6 rounded-2xl shadow-lg">
                    <h3 class= "text-xl font-semibold mb-4">Répartition des litres vendus</h3>
                    <canvas id="litresChart"></canvas>
                </div>
            </div>

            <div class="mt-10">
                <h3 class="text-xl font-semibold mb-4">Détail par station</h3>
                <table class="min-w-full border rounded-xl overflow-hidden shadow-md">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 border">Station</th>
                            <th class= "px-4 py-2 border">Chiffre d'affaires</th>
                            <th class= "px-4 py-2 border">Litres vendus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parTenant as $tenant)
                            <tr class="hover:bg-gray-50">
                                <td class= "px-4 py-2 border">{{ $tenant['nom'] }}</td>
                                <td class= "px-4 py-2 border">{{ number_format($tenant['chiffreAffaire'], 0, ',', '') }} FCFA</td>
                                <td class= "px-4 py-2 border">{{ number_format($tenant['litresVendues'], 2, ',', '') }} L</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        
        @else
            <div class="grid gap-6 md:grid-cols-2 mt-8">
                <div class= "bg-white dark:bg-neutral-800 p-6 rounded-2xl shadow-lg">
                    <h3 class= "text-xl font-semibold mb-4">Chiffre d'affaires (station)</h3>
                    <canvas id= "caChart"></canvas>
                </div>

                <div class="bg-white dark:bg-neutral-800 p-6 rounded-2xl shadow-lg">
                    <h3 class="text-xl font-semibold mb-4">Litres vendus (station)</h3>
                    <canvas id= "litresChart"></canvas>
                </div>
            </div>

            <div class="mt-10">
                <h3 class="text-xl font-semibold mb-4 ">Détail de la station</h3>
                <table class="min-w-full border rounded-xl overflow-hidden shadow-md">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class= "px-4 py-2 border">Station</th>
                            <th class= "px-4 py-2 border">Chiffre d'affaires</th>
                            <th class= "px-4 py-2 border">Litres vendus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parTenant as $tenant)
                            <tr class="hover:bg-gray-50">
                                <td class= "px-4 py-2 border">{{ $tenant['nom'] }}</td>
                                <td class= "px-4 py-2 border">{{ number_format($tenant['chiffreAffaire'], 0, ',', '') }} FCFA</td>
                                <td class= "px-4 py-2 border">{{ number_format($tenant['litresVendues'], 2, ',', '') }} L</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

           
            <div class="mt-10">
                <h3 class= "text-xl font-semibold mb-4">Produits critiques</h3>
                <table class="min-w-full border rounded-xl overflow-hidden shadow-md">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class= "px-4 py-2 border">Produit</th>
                            <th class= "px-4 py-2 border">Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produitsCritiques as $produit)
                            <tr class= "hover:bg-gray-50 ">
                                <td class= "px-4 py-2 border">{{ $produit->product->nom }}</td>
                                <td class= "px-4 py-2 border">{{ $produit->quantite }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan= "2" class="text-center p-4 text-gray-500 ">Aucun produit critique</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

           
            <div class= "mt-10">
                <h3 class= "text-xl font-semibold mb-4 ">Carburants critiques</h3>
                <table class="min-w-full border rounded-xl overflow-hidden shadow-md ">
                    <thead>
                        <tr class= "bg-gray-100 ">
                            <th class= "px-4 py-2 border">Cuve</th>
                            <th class= "px-4 py-2 border">Stock actuel</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($carburantsCritiques as $cuve)
                            <tr class= "hover:bg-gray-50">
                                <td class= "px-4 py-2 border">{{ $cuve->nom }}</td>
                                <td class= "px-4 py-2 border">{{ $cuve->stock_actuel }} L</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2&" class= "text-center p-4 text-gray-500">Aucune cuve critique</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const tenants = @json(collect($parTenant)->pluck('nom')) ;
        const caData = @json(collect($parTenant)->pluck('chiffreAffaire')) ;
        const litresData = @json(collect($parTenant)->pluck('litresVendues')) ;

        // Bar Chart – CA
        new Chart(document.getElementById('caChart'), {
            type : 'bar',
            data : {
                labels : tenants,
                datasets : [{
                    label : "CA (FCFA)",
                    data : caData,
                    backgroundColor : 'rgba(34,197,94,0.6)',
                    borderColor : 'rgba(22,163,74,1)',
                    borderWidth : 1,
                }]
            },
            options : {
                responsive : true,
                plugins : { legend : { display : false } },
                scales : { y : { beginAtZero : true } }
            }
        }) ;

        // Pie Chart – Litres
        new Chart(document.getElementById('litresChart'), {
            type : 'pie',
            data : {
                labels : tenants,
                datasets : [{
                    label : "Litres vendus",
                    data : litresData,
                    backgroundColor : [
                        'rgba(59,130,246,0.6)',
                        'rgba(234,179,8,0.6)',
                        'rgba(239,68,68,0.6)',
                        'rgba(16,185,129,0.6)',
                        'rgba(168,85,247,0.6)',
                    ],
                    borderWidth : 1,
                }]
            },
            options : { responsive : true }
        }) ;
    </script>
</x-layouts.app>

