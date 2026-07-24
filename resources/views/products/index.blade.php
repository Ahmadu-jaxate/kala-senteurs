<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #faf8f5; color: #2c2c2c; }
        nav { background: #1a1a2e; padding: 0.8rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav-logo { display: flex; align-items: center; gap: 0.8rem; text-decoration: none; }
        .nav-logo svg { width: 40px; height: 40px; }
        .nav-logo-text { color: #d4af37; font-size: 1.2rem; letter-spacing: 3px; font-weight: bold; }
        nav .nav-links a { color: #fff; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        nav .nav-links a:hover { color: #d4af37; }
        .page-header { background: #1a1a2e; color: white; padding: 2rem; text-align: center; }
        .page-header h1 { color: #d4af37; font-size: 2rem; letter-spacing: 2px; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
        .filters { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }
        .filters input, .filters select { padding: 0.6rem 1rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9rem; font-family: 'Georgia', serif; }
        .filters input { flex: 1; min-width: 200px; }
        .btn-gold { background: #d4af37; color: #1a1a2e; padding: 0.6rem 1.5rem; border: none; cursor: pointer; font-size: 0.9rem; font-weight: bold; border-radius: 4px; text-decoration: none; }
        .btn-outline { background: white; color: #1a1a2e; padding: 0.6rem 1.5rem; border: 1px solid #1a1a2e; cursor: pointer; font-size: 0.9rem; border-radius: 4px; text-decoration: none; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; }
        .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: all 0.3s; }
        .product-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
        .product-img { width: 100%; height: 220px; background: linear-gradient(145deg, #1a1a2e, #0f3460); display: flex; align-items: center; justify-content: center; position: relative; }
        .product-img img { height: 185px; object-fit: contain; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.5)); }
        .marque-tag { position: absolute; top: 10px; left: 10px; background: rgba(212,175,55,0.95); color: #1a1a2e; font-size: 0.65rem; padding: 3px 10px; border-radius: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .contenance-tag { position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.6); color: #d4af37; font-size: 0.7rem; padding: 2px 8px; border-radius: 10px; }
        .info { padding: 1.2rem; }
        .info .cat { font-size: 0.7rem; color: #d4af37; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.3rem; }
        .info h3 { font-size: 1rem; margin-bottom: 0.2rem; color: #1a1a2e; }
        .info .marque-line { color: #888; font-size: 0.8rem; margin-bottom: 0.3rem; }
        .info .notes { font-size: 0.75rem; color: #aaa; font-style: italic; margin-bottom: 0.6rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .info .prix { color: #d4af37; font-size: 1.2rem; font-weight: bold; margin-bottom: 0.5rem; }
        .info .stock { font-size: 0.8rem; color: #28a745; margin-bottom: 0.8rem; }
        .card-actions { display: flex; gap: 0.5rem; }
        .card-actions a { flex: 1; text-align: center; padding: 0.5rem; background: #1a1a2e; color: white; text-decoration: none; border-radius: 4px; font-size: 0.82rem; transition: background 0.2s; }
        .card-actions a:hover { background: #d4af37; color: #1a1a2e; }
        .card-actions form { flex: 1; }
        .card-actions form button { width: 100%; padding: 0.5rem; background: #d4af37; color: #1a1a2e; border: none; cursor: pointer; border-radius: 4px; font-size: 0.82rem; font-weight: bold; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem; margin-bottom: 1rem; border-radius: 4px; }
        footer { background: #1a1a2e; color: #888; text-align: center; padding: 2rem; margin-top: 3rem; }
    </style>
</head>
<body>

<nav>
    <a href="{{ url('/') }}" class="nav-logo">
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <polygon points="30,2 70,2 98,30 98,70 70,98 30,98 2,70 2,30" fill="none" stroke="#d4af37" stroke-width="3"/>
            <text x="18" y="68" font-family="Georgia,serif" font-size="58" font-weight="bold" fill="#d4af37">K</text>
            <text x="42" y="72" font-family="Georgia,serif" font-size="52" font-weight="bold" fill="#d4af37" font-style="italic">S</text>
        </svg>
        <span class="nav-logo-text">KALA SENTEURS</span>
    </a>
    <div class="nav-links">
        <a href="{{ url('/catalogue') }}">Catalogue</a>
        <a href="{{ url('/panier') }}">🛒 Panier ({{ count(session('cart', [])) }})</a>
        @auth
            <a href="{{ url('/mes-commandes') }}">Mes commandes</a>
            <form method="POST" action="{{ url('/logout') }}" style="display:inline">
                @csrf
                <button type="submit" style="background:none;border:none;color:white;cursor:pointer;margin-left:1.5rem;font-size:0.9rem;">Déconnexion</button>
            </form>
        @else
            <a href="{{ url('/login') }}">Connexion</a>
            <a href="{{ url('/register') }}">Inscription</a>
        @endauth
    </div>
</nav>

<div class="page-header">
    <h1>Notre Catalogue</h1>
    <p style="color:#ccc; margin-top:0.5rem;">{{ $products->total() }} parfums disponibles</p>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ url('/catalogue') }}" class="filters">
        <input type="text" name="search" placeholder="Rechercher un parfum..." value="{{ request('search') }}">
        <select name="category">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-gold">Filtrer</button>
        <a href="{{ url('/catalogue') }}" class="btn-outline">Réinitialiser</a>
    </form>

    <div class="products-grid">
        @forelse($products as $product)
        <div class="product-card">
            <div class="product-img">
                <span class="marque-tag">{{ $product->marque }}</span>
                <span class="contenance-tag">{{ $product->contenance }}</span>
                <img src="{{ asset('images/flacon-ks.svg') }}" alt="{{ $product->nom }}">
            </div>
            <div class="info">
                <div class="cat">{{ $product->category->nom }}</div>
                <h3>{{ $product->nom }}</h3>
                <div class="marque-line">{{ $product->marque }} — {{ $product->contenance }}</div>
                <div class="notes">{{ $product->notes_tete }}</div>
                <div class="prix">{{ number_format($product->prix, 2) }} €</div>
                <div class="stock">✓ En stock ({{ $product->stock }})</div>
                <div class="card-actions">
                    <a href="{{ url('/produit/' . $product->slug) }}">Voir</a>
                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                        @csrf
                        <button type="submit">🛒 Ajouter</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <p style="color:#888; grid-column:1/-1; text-align:center; padding:3rem;">Aucun parfum trouvé.</p>
        @endforelse
    </div>
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>

</body>
</html>