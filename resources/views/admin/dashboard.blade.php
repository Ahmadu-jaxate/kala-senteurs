@extends('layouts.admin')

@section('title', 'Admin — Kala Senteurs')
@section('active-menu', 'dashboard')
@section('page-heading', 'Tableau de bord')

@section('content')
    <div class="stats-grid">
        <div class="stat-card gold">
            <div class="stat-icon gold">
                <svg viewBox="0 0 24 24" fill="#d4af37"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
            </div>
            <div class="stat-label">Chiffre d'affaires</div>
            <div class="stat-number">{{ number_format(\App\Models\Order::sum('total'), 0) }} FCFA</div>
            <div class="stat-sub">Total des ventes</div>
        </div>
        <div class="stat-card blue">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="#0f3460"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            </div>
            <div class="stat-label">Clients</div>
            <div class="stat-number">{{ \App\Models\User::count() }}</div>
            <div class="stat-sub">Comptes enregistrés</div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="#28a745"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.35C18 2.53 15.86.4 13.35.4c-1.41 0-2.73.62-3.64 1.71L12 4.5l2.29-2.39C14.79 1.6 15.56 1.4 16 1.4c1.38 0 2.5 1.12 2.5 2.5 0 1.38-1.12 2.5-2.5 2.5H3c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h18c.55 0 1-.45 1-1V7c0-.55-.45-1-1-1z"/></svg>
            </div>
            <div class="stat-label">Commandes</div>
            <div class="stat-number">{{ \App\Models\Order::count() }}</div>
            <div class="stat-sub">Total des commandes</div>
        </div>
        <div class="stat-card red">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="#dc3545"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            </div>
            <div class="stat-label">Produits</div>
            <div class="stat-number">{{ \App\Models\Product::count() }}</div>
            <div class="stat-sub">{{ \App\Models\Product::where('stock', '<', 5)->count() }} en stock faible</div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <div class="chart-title">Évolution des ventes</div>
                    <div class="chart-sub">Chiffre d'affaires mensuel</div>
                </div>
                <span class="chart-badge">2026</span>
            </div>
            <canvas id="salesChart" height="280"></canvas>
        </div>
        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <div class="chart-title">Ventes par catégorie</div>
                    <div class="chart-sub">Répartition en %</div>
                </div>
            </div>
            <canvas id="categoryChart" height="280"></canvas>
        </div>
    </div>

    <div class="section">
        <div class="section-header">
            <div class="section-title">
                <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
                Gestion des stocks
            </div>
            <a href="{{ url('/admin/produits/create') }}" class="btn-sm btn-gold">+ Nouveau produit</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Product::with('category')->orderBy('stock')->get() as $product)
                @php
                    $stockPct = min(($product->stock / 40) * 100, 100);
                    $stockClass = $product->stock > 15 ? 'fill-good' : ($product->stock > 5 ? 'fill-mid' : 'fill-low');
                    $badgeClass = $product->stock > 15 ? 'badge-success' : ($product->stock > 5 ? 'badge-warning' : 'badge-danger');
                    $badgeText = $product->stock > 15 ? 'En stock' : ($product->stock > 5 ? 'Stock moyen' : 'Stock faible');
                @endphp
                <tr>
                    <td>
                        <div class="product-cell">
                            <div class="product-thumb">
                                <img src="{{ asset('images/flacon-ks.svg') }}" alt="{{ $product->nom }}">
                            </div>
                            <div class="product-cell-info">
                                <div class="name">{{ $product->nom }}</div>
                                <div class="brand">{{ $product->marque }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $product->category->nom }}</td>
                    <td><strong>{{ number_format($product->prix, 2) }} FCFA</strong></td>
                    <td>
                        <div style="font-weight:bold; color:#1a1a2e;">{{ $product->stock }} unités</div>
                        <div class="stock-mini">
                            <div class="stock-mini-fill {{ $stockClass }}" style="width:{{ $stockPct }}%"></div>
                        </div>
                    </td>
                    <td><span class="badge {{ $badgeClass }}">{{ $badgeText }}</span></td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.produits.edit', $product->id) }}" class="btn-sm btn-gold">Modifier</a>
                            <form method="POST" action="{{ route('admin.produits.destroy', $product->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Suppr.</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-header">
            <div class="section-title">Dernières commandes</div>
            <a href="{{ url('/admin/commandes') }}" class="btn-sm btn-dark">Voir tout</a>
        </div>
        <table>
            <thead>
                <tr><th>#</th><th>Client</th><th>Total</th><th>Statut</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Order::with('user')->latest()->take(5)->get() as $order)
                <tr>
                    <td><strong>#{{ $order->id }}</strong></td>
                    <td>{{ $order->user->name }}</td>
                    <td><strong>{{ number_format($order->total, 2) }} FCFA</strong></td>
                    <td>
                        <span class="badge badge-warning">
                            {{ ucfirst(str_replace('_', ' ', $order->statut)) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td><a href="{{ url('/admin/commandes/' . $order->id) }}" class="btn-sm btn-dark">Voir</a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:#aaa; padding:2rem;">Aucune commande</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <script>
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: [120, 190, 150, 280, 320, 250, 410, 380, 290, 450, 520, 600],
                    borderColor: '#d4af37',
                    backgroundColor: 'rgba(212,175,55,0.1)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#d4af37',
                    pointRadius: 4,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f5f5f5' }, ticks: { color: '#aaa', font: { size: 11 } } },
                    x: { grid: { display: false }, ticks: { color: '#aaa', font: { size: 11 } } }
                }
            }
        });

        const catCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: ['Floraux', 'Boisés', 'Orientaux', 'Frais', 'Gourmands'],
                datasets: [{
                    data: [30, 25, 20, 15, 10],
                    backgroundColor: ['#d4af37', '#1a1a2e', '#0f3460', '#28a745', '#dc3545'],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#888', font: { size: 11 }, padding: 12 } }
                },
                cutout: '65%'
            }
        });
    </script>
@endpush