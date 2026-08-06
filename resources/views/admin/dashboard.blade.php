<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f0f2f5; color: #2c2c2c; display: flex; }
        .sidebar { width: 220px; background: #1a1a2e; min-height: 100vh; position: fixed; top: 0; left: 0; }
        .sidebar-logo { padding: 1.5rem 1rem; border-bottom: 1px solid rgba(212,175,55,0.2); display: flex; align-items: center; gap: 0.8rem; text-decoration: none; }
        .sidebar-logo img { width: 38px; height: 38px; object-fit: contain; }
        .sidebar-logo-text { color: #d4af37; font-size: 0.85rem; letter-spacing: 2px; font-weight: bold; line-height: 1.4; }
        .sidebar a { display: flex; align-items: center; gap: 0.8rem; color: #aaa; text-decoration: none; padding: 0.75rem 1.2rem; font-size: 0.85rem; transition: all 0.2s; border-left: 3px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: rgba(212,175,55,0.08); color: #d4af37; border-left-color: #d4af37; }
        .sidebar .menu-title { color: #444; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; padding: 1.2rem 1.2rem 0.4rem; }
        .main { margin-left: 220px; padding: 2rem; width: 100%; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .topbar h1 { font-size: 1.6rem; color: #1a1a2e; }
        .topbar .welcome { color: #888; font-size: 0.88rem; background: white; padding: 0.5rem 1rem; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }

        /* Stats cards */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,0.06); position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
        .stat-card.gold::before { background: linear-gradient(90deg, #d4af37, #f0d060); }
        .stat-card.blue::before { background: linear-gradient(90deg, #0f3460, #1a6bb5); }
        .stat-card.green::before { background: linear-gradient(90deg, #28a745, #5cb85c); }
        .stat-card.red::before { background: linear-gradient(90deg, #dc3545, #e87080); }
        .stat-label { font-size: 0.78rem; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; }
        .stat-number { font-size: 2.2rem; font-weight: bold; color: #1a1a2e; margin-bottom: 0.3rem; }
        .stat-sub { font-size: 0.78rem; color: #28a745; }
        .stat-icon { position: absolute; top: 1.2rem; right: 1.2rem; width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .stat-icon.gold { background: rgba(212,175,55,0.1); }
        .stat-icon.blue { background: rgba(15,52,96,0.1); }
        .stat-icon.green { background: rgba(40,167,69,0.1); }
        .stat-icon.red { background: rgba(220,53,69,0.1); }
        .stat-icon svg { width: 22px; height: 22px; }

        /* Grille graphiques */
        .charts-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
        .chart-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .chart-title { font-size: 1rem; color: #1a1a2e; font-weight: bold; }
        .chart-sub { font-size: 0.78rem; color: #999; margin-top: 0.2rem; }
        .chart-badge { background: rgba(212,175,55,0.1); color: #d4af37; font-size: 0.75rem; padding: 3px 10px; border-radius: 12px; }

        /* Stock table */
        .section { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,0.06); margin-bottom: 1.5rem; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem; padding-bottom: 0.8rem; border-bottom: 1px solid #f0f0f0; }
        .section-title { font-size: 1rem; font-weight: bold; color: #1a1a2e; display: flex; align-items: center; gap: 0.6rem; }
        .section-title img { height: 22px; object-fit: contain; }
        .btn-sm { padding: 0.35rem 0.9rem; border-radius: 6px; font-size: 0.78rem; text-decoration: none; border: none; cursor: pointer; display: inline-block; font-family: 'Georgia', serif; }
        .btn-gold { background: #d4af37; color: #1a1a2e; font-weight: bold; }
        .btn-dark { background: #1a1a2e; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 0.7rem 0.8rem; text-align: left; font-size: 0.78rem; color: #999; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #f0f0f0; }
        td { padding: 0.8rem; border-bottom: 1px solid #f8f8f8; font-size: 0.88rem; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        .product-cell { display: flex; align-items: center; gap: 0.8rem; }
        .product-thumb { width: 38px; height: 38px; background: linear-gradient(135deg, #1a1a2e, #0f3460); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .product-thumb img { height: 28px; object-fit: contain; }
        .product-cell-info .name { font-weight: bold; color: #1a1a2e; font-size: 0.88rem; }
        .product-cell-info .brand { color: #aaa; font-size: 0.75rem; }
        .badge { padding: 0.25rem 0.7rem; border-radius: 12px; font-size: 0.72rem; font-weight: bold; }
        .badge-success { background: #e8f5e9; color: #28a745; }
        .badge-warning { background: #fff8e1; color: #f59e0b; }
        .badge-danger { background: #fce8e8; color: #dc3545; }
        .badge-info { background: #e3f0ff; color: #1a6bb5; }
        .stock-mini { height: 6px; border-radius: 3px; background: #f0f0f0; overflow: hidden; margin-top: 4px; min-width: 80px; }
        .stock-mini-fill { height: 100%; border-radius: 3px; }
        .fill-good { background: #28a745; }
        .fill-mid { background: #f59e0b; }
        .fill-low { background: #dc3545; }
        .actions { display: flex; gap: 0.4rem; }
        .order-status { display: inline-flex; align-items: center; gap: 0.4rem; }
        .status-dot { width: 7px; height: 7px; border-radius: 50%; }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="{{ url('/admin') }}" class="sidebar-logo">
        <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
        <div class="sidebar-logo-text">KALA<br>ADMIN</div>
    </a>
    <div class="menu-title">Principal</div>
    <a href="{{ url('/admin') }}" class="active">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
        Tableau de bord
    </a>
    <a href="{{ url('/admin/produits') }}">
        <img src="{{ asset('images/flacon-ks.svg') }}" style="height:16px; width:16px; object-fit:contain;"> Produits
    </a>
    <a href="{{ url('/admin/commandes') }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.35C18 2.53 15.86.4 13.35.4c-1.41 0-2.73.62-3.64 1.71L12 4.5l2.29-2.39C14.79 1.6 15.56 1.4 16 1.4c1.38 0 2.5 1.12 2.5 2.5 0 1.38-1.12 2.5-2.5 2.5H3c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h18c.55 0 1-.45 1-1V7c0-.55-.45-1-1-1z"/></svg>
        Commandes
    </a>
    <div class="menu-title">Compte</div>
    <a href="{{ url('/') }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        Voir la boutique
    </a>
    <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit" style="background:none;border:none;color:#aaa;padding:0.75rem 1.2rem;cursor:pointer;font-size:0.85rem;width:100%;text-align:left;display:flex;align-items:center;gap:0.8rem;border-left:3px solid transparent;font-family:'Georgia',serif;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
            Déconnexion
        </button>
    </form>
</div>

<div class="main">
    <div class="topbar">
        <h1>Tableau de bord</h1>
        <div class="welcome">Bonjour, {{ auth()->user()->name ?? 'Admin' }}</div>
    </div>

    <!-- Stats -->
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

    <!-- Graphiques -->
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

    <!-- Gestion stocks améliorée -->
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

    <!-- Dernières commandes -->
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
</div>

<script>
// Graphique ventes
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

// Graphique catégories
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

</body>
</html>