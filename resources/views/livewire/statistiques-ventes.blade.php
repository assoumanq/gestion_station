

<div>
    <div class= "mb-4">
        <label for="annee">Année :</label>
        <select wire:model="annee" id="annee" class="form-select w-32">
            @for ($y = now()->year ; $y >= now()->year - 5 ; $y--)
                <option value="{{ $y }}">{{ $y }}</option>
            @endfor
        </select>
    </div>

    <div class="grid grid-cols-1 md :grid-cols-2 gap-4 mb-6">
        <div>
            <canvas id="chart" height="200"></canvas>
        </div>

        <div class="overflow-x-auto">
            <table class="table-auto w-full border border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border px-4 py-2">Mois</th>
                        <th class="border px-4 py-2">Carburant</th>
                        <th class="border px-4 py-2">Produits</th>
                        <th class="border px-4 py-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($statistiques as $stat)
                        <tr>
                            <td class="border px-4 py-2">{{ ucfirst($stat['mois']) }}</td>
                            <td class="border px-4 py-2">{{ number_format($stat['carburant'], 0, ',', ' ') }} F</td>
                            <td class="border px-4 py-2">{{ number_format($stat['produits'], 0, ',', ' ') }} F</td>
                            <td class="border px-4 py-2 font-bold">{{ number_format($stat['total'], 0, ',', ' ') }} F</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@once
@push('scripts')
    
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            let chart ;

           
            function renderChart(data) {
                const ctx = document.getElementById('chart').getContext('2d') ;
                if (chart) chart.destroy() ;
                chart = new Chart(ctx, {
                    type : 'bar',
                    data : {
                        labels : data.labels,
                        datasets : [
                            {
                                label : 'Carburant',
                                backgroundColor : '#3b82f6',
                                data : data.carburants,
                            },
                            {
                                label : 'Produits',
                                backgroundColor : '#10b981',
                                data : data.produits,
                            }
                        ]
                    },
                    options : {
                        responsive : true,
                        plugins : {
                            legend : {
                                position : 'top',
                            },
                            title : {
                                display : true,
                                text : 'Évolution des ventes mensuelles'
                            }
                        }
                    }
                }) ;
            }

            document.addEventListener("DOMContentLoaded",function () {
                renderChart(@json($chartData)) ;
            }) ;

            window.addEventListener('refreshChart', event => {
                renderChart(event.detail) ;
            }) ;
        </script>
    @endpush
    @endonce
</div>


