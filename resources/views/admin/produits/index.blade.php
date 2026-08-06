<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits Admin — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f4f4f4; color: #2c2c2c; display: flex; }
        .sidebar { width: 220px; background: #1a1a2e; min-height: 100vh; position: fixed; top: 0; left: 0; padding: 0; }
        .sidebar-logo { padding: 1.5rem 1rem; border-bottom: 1px solid rgba(212,175,55,0.3); display: flex; align-items: center; gap: 0.8rem; text-decoration: none; }
        .sidebar-logo img { width: 40px; height: 40px; object-fit: contain; }
        .sidebar-logo-text { color: #d4af37; font-size: 0.9rem; letter-spacing: 2px; font-weight: bold; line-height: 1.3; }
        .sidebar a { display: flex; align-items: center; gap: 8px; color: #ccc; text-decoration: none; padding: 0.8rem 1.2rem; font-size: 0.85rem; transition: all 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: #16213e; color: #d4af37; border-left: 3px solid #d4af37; padding-left: calc(1.2rem - 3px); }
        .sidebar a img { height: 20px; object-fit: contain; flex-shrink: 0; }
        .sidebar .menu-title { color: #555; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; padding: 1.2rem 1.2rem 0.3rem; }
        .main { margin-left: 220px; padding: 2rem; width: 100%; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .top-bar h1 { font-size: 1.5rem; color: #1a1a2e; display: flex; align-items: center; gap: 0.8rem; }
        .top-bar h1 img { height: 35px; object-fit: contain; }
        .btn { padding: 0.6rem 1.2rem; border-radius: 4px; font-size: 0.9rem; text-decoration: none; border: none; cursor: pointer; display: inline-block; }
        .btn-gold { background: #d4af37; color: #1a1a2e; font-weight: bold; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-sm { padding: 0.3rem 0.7rem; font-size: 0.8rem; }
        .section { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th { background: #f8f9fa; padding: 0.8rem; text-align: left; font-size: 0.85rem; color: #666; }
        td { padding: 0.8rem; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; vertical-align: middle; }
        .badge { padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.75rem; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem; margin-bottom: 1rem; border-radius: 4px; }
        .actions { display: flex; gap: 0.4rem; flex-wrap: wrap; }
        .product-thumb { width: 45px; height: 45px; object-fit: contain; background: linear-gradient(135deg, #1a1a2e, #0f3460); border-radius: 6px; padding: 4px; }
    </style>
</head>
<body>
<div class="sidebar">
    <a href="{{ url('/admin') }}" class="sidebar-logo">
        <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
        <div class="sidebar-logo-text">KALA<br>ADMIN</div>
    </a>
    <div class="menu-title">Menu</div>
    <a href="{{ url('/admin') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart" viewBox="0 0 16 16">
        <path d="M4 11H2v3h2zm5-4H7v7h2zm5-5v12h-2V2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM6 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1z"/>
        </svg>
        Tableau de bord
    </a>
    <a href="{{ url('/admin/produits') }}" class="active">
        <img src="{{ asset('images/flacon-ks.svg') }}" alt=""> Produits
    </a>
    <a href="{{ url('/admin/commandes') }}">
        <span>📦</span> Commandes
    </a>
    <div class="menu-title">Compte</div>
    <a href="{{ url('/') }}">
        <span>🏠</span> Boutique
    </a>
    <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit" style="background:none;border:none;color:#ccc;padding:0.8rem 1.2rem;cursor:pointer;font-size:0.85rem;width:100%;text-align:left;display:flex;align-items:center;gap:8px;">
            <span>🚪</span> Déconnexion
        </button>
    </form>
</div>

<div class="main">
    <div class="top-bar">
        <h1>
            <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
            Gestion des produits
        </h1>
        <a href="{{ url('/admin/produits/create') }}" class="btn btn-gold">+ Nouveau produit</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        <img src="{{ asset('images/flacon-ks.svg') }}" class="product-thumb" alt="{{ $product->nom }}">
                    </td>
                    <td>
                        <strong>{{ $product->nom }}</strong><br>
                        <small style="color:#888">{{ $product->marque }} — {{ $product->contenance }}</small>
                    </td>
                    <td>{{ $product->category->nom }}</td>
                    <td>{{ number_format($product->prix, 2) }} FCFA</td>
                    <td>
                        <span class="badge {{ $product->stock > 5 ? 'badge-success' : 'badge-warning' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $product->actif ? 'badge-success' : 'badge-warning' }}">
                            {{ $product->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.produits.edit', $product->id) }}" class="btn btn-gold btn-sm">Modifier</a>
                            <form method="POST" action="{{ route('admin.produits.destroy', $product->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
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