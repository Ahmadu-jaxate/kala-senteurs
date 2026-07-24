<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f4f4f4; color: #2c2c2c; display: flex; }
        .sidebar { width: 220px; background: #1a1a2e; min-height: 100vh; position: fixed; top: 0; left: 0; padding: 0; }
        .sidebar-logo { padding: 1.5rem 1rem; border-bottom: 1px solid rgba(212,175,55,0.3); display: flex; align-items: center; gap: 0.8rem; text-decoration: none; }
        .sidebar-logo img { width: 40px; height: 40px; object-fit: contain; }
        .sidebar-logo-text { color: #d4af37; font-size: 0.9rem; letter-spacing: 2px; font-weight: bold; line-height: 1.3; }
        .sidebar a { display: block; color: #ccc; text-decoration: none; padding: 0.8rem 1.2rem; font-size: 0.85rem; transition: all 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #16213e; color: #d4af37; border-left: 3px solid #d4af37; padding-left: calc(1.2rem - 3px); }
        .sidebar .menu-title { color: #555; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; padding: 1.2rem 1.2rem 0.3rem; }
        .main { margin-left: 220px; padding: 2rem; width: 100%; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .top-bar h1 { font-size: 1.5rem; color: #1a1a2e; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-left: 4px solid #d4af37; display: flex; justify-content: space-between; align-items: center; }
        .stat-card .info .number { font-size: 2rem; font-weight: bold; color: #1a1a2e; }
        .stat-card .info .label { color: #888; font-size: 0.85rem; margin-top: 0.2rem; }
        .stat-card .icon { font-size: 2rem; opacity: 0.2; }
        .section { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 1.5rem; overflow-x: auto; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #d4af37; }
        .section-header h2 { font-size: 1.1rem; color: #1a1a2e; display: flex; align-items: center; gap: 0.5rem; }
        .section-header h2 img { height: 24px; object-fit: contain; }
        .btn-sm { padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 0.8rem; text-decoration: none; border: none; cursor: pointer; display: inline-block; }
        .btn-gold { background: #d4af37; color: #1a1a2e; font-weight: bold; }
        .btn-dark { background: #1a1a2e; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        table { width: 100%; border-collapse: collapse; min-width: 500px; }
        th { background: #f8f9fa; padding: 0.8rem; text-align: left; font-size: 0.85rem; color: #666; }
        td { padding: 0.8rem; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; vertical-align: middle; }
        .badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-success { background: #d4edda; color: #155724; }
        .actions { display: flex; gap: 0.4rem; flex-wrap: wrap; }
        .product-thumb { width: 40px; height: 40px; object-fit: contain; background: linear-gradient(135deg, #1a1a2e, #0f3460); border-radius: 6px; padding: 4px; }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="{{ url('/admin') }}" class="sidebar-logo">
        <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
        <div class="sidebar-logo-text">KALA<br>ADMIN</div>
    </a>
    <div class="menu-title">Menu</div>
    <a href="{{ url('/admin') }}" class="active">📊 Tableau de bord</a>
    <a href="{{ url('/admin/produits') }}">🌸 Produits</a>
    <a href="{{ url('/admin/commandes') }}">📦 Commandes</a>
    <div class="menu-title">Compte</div>
    <a href="{{ url('/') }}">🏠 Voir la boutique</a>
    <form method="POST" action="{{ url('/logout') }}" style="margin:0">
        @csrf
        <button type="submit" style="background:none;border:none;color:#ccc;padding:0.8rem 1.2rem;cursor:pointer;font-size:0.85rem;width:100%;text-align:left;">🚪 Déconnexion</button>
    </form>
</div>

<div class="main">
    <div class="top-bar">
        <h1>Tableau de bord</h1>
        <span style="color:#888; font-size:0.9rem;">Bienvenue, {{ auth()->user()->name ?? 'Admin' }}</span>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="info">
                <div class="number">{{ \App\Models\Product::count() }}</div>
                <div class="label">Produits</div>
            </div>
            <div class="icon">🌸</div>
        </div>
        <div class="stat-card">
            <div class="info">
                <div class="number">{{ \App\Models\Order::count() }}</div>
                <div class="label">Commandes</div>
            </div>
            <div class="icon">📦</div>
        </div>
        <div class="stat-card">
            <div class="info">
                <div class="number">{{ \App\Models\User::count() }}</div>
                <div class="label">Clients</div>
            </div>
            <div class="icon">👥</div>
        </div>
        <div class="stat-card">
            <div class="info">
                <div class="number">{{ number_format(\App\Models\Order::sum('total'), 0) }} €</div>
                <div class="label">Chiffre d'affaires</div>
            </div>
            <div class="icon">💰</div>
        </div>
    </div>

    <div class="section">
        <div class="section-header">
            <h2>📦 Dernières commandes</h2>
            <a href="{{ url('/admin/commandes') }}" class="btn-sm btn-dark">Voir tout</a>
        </div>
        <table>
            <thead>
                <tr><th>#</th><th>Client</th><th>Total</th><th>Statut</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Order::with('user')->latest()->take(5)->get() as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td><strong>{{ number_format($order->total, 2) }} €</strong></td>
                    <td><span class="badge badge-warning">{{ $order->statut }}</span></td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td><a href="{{ url('/admin/commandes/' . $order->id) }}" class="btn-sm btn-dark">Voir</a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:#888; padding:2rem;">Aucune commande</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-header">
            <h2>
                <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
                Produits
            </h2>
            <a href="{{ url('/admin/produits/create') }}" class="btn-sm btn-gold">+ Ajouter</a>
        </div>
        <table>
            <thead>
                <tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Product::with('category')->latest()->take(7)->get() as $product)
                <tr>
                    <td><img src="{{ asset('images/flacon-ks.svg') }}" class="product-thumb" alt="{{ $product->nom }}"></td>
                    <td><strong>{{ $product->nom }}</strong></td>
                    <td>{{ $product->category->nom }}</td>
                    <td>{{ number_format($product->prix, 2) }} €</td>
                    <td>
                        <span class="badge {{ $product->stock > 5 ? 'badge-success' : 'badge-warning' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.produits.edit', $product->id) }}" class="btn-sm btn-gold">Modifier</a>
                            <form method="POST" action="{{ route('admin.produits.destroy', $product->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>