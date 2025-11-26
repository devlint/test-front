@extends('layouts.app')

@section('title', 'Dashboard Commercial')

@section('content')
<div class="space-y-8">
    
    <!-- Stats Cards Section (jQuery) -->
    <section>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">📈 Statistiques Générales (jQuery)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Card 1: Total Revenue -->
            <div class="stat-card" data-component="jquery">
                <div class="flex items-center justify-between">
                    <div class="stat-icon bg-primary-100 text-primary-600">
                        💰
                    </div>
                    <span class="text-xs text-gray-500 px-2 py-1 bg-gray-100 rounded">jQuery</span>
                </div>
                <div class="stat-value" data-value="127500" data-format="currency">0</div>
                <div class="stat-label">Chiffre d'affaires</div>
            </div>

            <!-- Card 2: Total Orders -->
            <div class="stat-card" data-component="jquery">
                <div class="flex items-center justify-between">
                    <div class="stat-icon bg-success-100 text-success-600">
                        📦
                    </div>
                    <span class="text-xs text-gray-500 px-2 py-1 bg-gray-100 rounded">jQuery</span>
                </div>
                <div class="stat-value" data-value="342" data-format="number">0</div>
                <div class="stat-label">Commandes totales</div>
            </div>

            <!-- Card 3: Completion Rate -->
            <div class="stat-card" data-component="jquery">
                <div class="flex items-center justify-between">
                    <div class="stat-icon bg-warning-100 text-warning-600">
                        ✓
                    </div>
                    <span class="text-xs text-gray-500 px-2 py-1 bg-gray-100 rounded">jQuery</span>
                </div>
                <div class="stat-value" data-value="87" data-format="percent">0</div>
                <div class="stat-label">Taux de complétion</div>
            </div>

            <!-- Card 4: Average Order -->
            <div class="stat-card" data-component="jquery">
                <div class="flex items-center justify-between">
                    <div class="stat-icon bg-danger-100 text-danger-600">
                        📊
                    </div>
                    <span class="text-xs text-gray-500 px-2 py-1 bg-gray-100 rounded">jQuery</span>
                </div>
                <div class="stat-value" data-value="373" data-format="currency">0</div>
                <div class="stat-label">Panier moyen</div>
            </div>

        </div>
        <p class="text-sm text-gray-600 mt-4">
            💡 <strong>Instructions :</strong> Ces cartes utilisent jQuery pour les animations. Cliquez sur une carte pour voir l'animation. À migrer en Vue.js.
        </p>
    </section>

    <!-- Chart Section (AlpineJS) -->
    <section>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">📉 Évolution des Ventes (AlpineJS)</h2>
        <div class="chart-container" x-data="chartComponent()">
            <div class="flex items-center justify-between mb-4">
                <div class="chart-controls">
                    <button 
                        @click="changeChartType('bar')" 
                        :class="chartType === 'bar' ? 'active' : ''"
                        class="chart-btn">
                        📊 Barres
                    </button>
                    <button 
                        @click="changeChartType('line')" 
                        :class="chartType === 'line' ? 'active' : ''"
                        class="chart-btn">
                        📈 Ligne
                    </button>
                    <button 
                        @click="changeChartType('pie')" 
                        :class="chartType === 'pie' ? 'active' : ''"
                        class="chart-btn">
                        🥧 Camembert
                    </button>
                    <button 
                        @click="changeChartType('doughnut')" 
                        :class="chartType === 'doughnut' ? 'active' : ''"
                        class="chart-btn">
                        🍩 Donut
                    </button>
                </div>
                <span class="text-xs text-gray-500 px-2 py-1 bg-purple-100 text-purple-800 rounded font-medium">AlpineJS</span>
            </div>
            <div class="relative h-96">
                <canvas x-ref="chartCanvas"></canvas>
            </div>
        </div>
        <p class="text-sm text-gray-600 mt-4">
            💡 <strong>Instructions :</strong> Ce graphique utilise AlpineJS + Chart.js. Testez les différents types de graphiques. À migrer en Vue.js.
        </p>
    </section>

    <!-- DataTable Section (jQuery DataTables) -->
    <section>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">📋 Données de Ventes (DataTables)</h2>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-medium text-gray-900">Liste des ventes</h3>
                    <p class="text-sm text-gray-600">Tableau interactif avec recherche, tri et pagination</p>
                </div>
                <span class="text-xs text-gray-500 px-2 py-1 bg-gray-100 rounded">jQuery DataTables</span>
            </div>
            
            <table id="salesTable" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Montant</th>
                        <th>Quantité</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data loaded via AJAX -->
                </tbody>
            </table>
        </div>
        <p class="text-sm text-gray-600 mt-4">
            💡 <strong>Instructions :</strong> Ce tableau utilise DataTables pour la gestion des données. Testez la recherche, le tri et la pagination. À migrer en Vue.js avec une solution moderne (table custom ou librairie Vue).
        </p>
    </section>

    <!-- Vue Migration Hint -->
    <section class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex items-start gap-4">
            <div class="text-4xl">🚀</div>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">Mission : Migration Vue.js</h3>
                <p class="text-blue-800 mb-3">
                    Votre objectif est de migrer progressivement les composants ci-dessus vers Vue 3. 
                    Vue.js est déjà installé et configuré dans le projet.
                </p>
                <ul class="list-disc list-inside text-blue-700 space-y-1 text-sm">
                    <li>Composants Vue exemples disponibles dans <code class="bg-blue-100 px-1 rounded">resources/js/vue/components/</code></li>
                    <li>Configuration Vite prête pour Vue</li>
                    <li>Consultez le <code class="bg-blue-100 px-1 rounded">resources/js/vue/README.md</code> pour les instructions</li>
                    <li>Points bonus : utiliser la Composition API, gérer le state proprement, créer des composants réutilisables</li>
                </ul>
            </div>
        </div>
    </section>

</div>
@endsection
