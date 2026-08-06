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
        .page-header { background: linear-gradient(135deg, #1a1a2e, #0f3460); color: white; padding: 3rem 2rem; text-align: center; }
        .page-header h1 { color: #d4af37; font-size: 2.5rem; letter-spacing: 4px; margin-bottom: 0.5rem; }
        .page-header p { color: rgba(255,255,255,0.6); font-size: 0.9rem; letter-spacing: 2px; }
        .gold-line { width: 50px; height: 2px; background: #d4af37; margin: 1rem auto; }
        .container { max-width: 1300px; margin: 0 auto; padding: 2rem; }

        /* Filtres */
        .filters { background: white; padding: 1.5rem 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; border-left: 4px solid #d4af37; }
        .filters input { flex: 1; min-width: 200px; padding: 0.7rem 1rem; border: 1px solid #e0d9d0; border-radius: 6px; font-size: 0.9rem; font-family: 'Georgia', serif; outline: none; }
        .filters input:focus { border-color: #d4af37; }
        .filters select { padding: 0.7rem 1rem; border: 1px solid #e0d9d0; border-radius: 6px; font-size: 0.9rem; font-family: 'Georgia', serif; outline: none; min-width: 180px; }
        .filters select:focus { border-color: #d4af37; }
        .btn-gold { background: #d4af37; color: #1a1a2e; padding: 0.7rem 1.8rem; border: none; cursor: pointer; font-size: 0.9rem; font-weight: bold; border-radius: 6px; text-decoration: none; letter-spacing: 1px; transition: background 0.2s; }
        .btn-gold:hover { background: #b8962e; }
        .btn-outline { background: white; color: #1a1a2e; padding: 0.7rem 1.5rem; border: 1px solid #ccc; cursor: pointer; font-size: 0.9rem; border-radius: 6px; text-decoration: none; transition: all 0.2s; }
        .btn-outline:hover { border-color: #d4af37; color: #d4af37; }

        /* Résultats */
        .results-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .results-count { color: #888; font-size: 0.85rem; }
        .results-count span { color: #d4af37; font-weight: bold; }

        /* Grille produits */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; }

        /* Carte produit améliorée */
        .product-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.4s; position: relative; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }

        /* Badge nouveau/promo */
        .badge-new { position: absolute; top: 15px; left: 15px; background: #d4af37; color: #1a1a2e; font-size: 0.65rem; padding: 4px 10px; border-radius: 20px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; z-index: 2; }
        .badge-marque { position: absolute; top: 15px; right: 15px; background: rgba(26,26,46,0.85); color: #d4af37; font-size: 0.65rem; padding: 4px 10px; border-radius: 20px; font-weight: bold; letter-spacing: 1px; z-index: 2; }

        /* Image */
        .product-img { width: 100%; height: 260px; background: linear-gradient(145deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        .product-img::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 60px; background: linear-gradient(transparent, rgba(26,26,46,0.4)); }
        .product-img img { height: 210px; object-fit: contain; filter: drop-shadow(0 8px 20px rgba(0,0,0,0.6)); transition: transform 0.4s; }
        .product-card:hover .product-img img { transform: scale(1.08); }
        .contenance-badge { position: absolute; bottom: 12px; right: 12px; background: rgba(212,175,55,0.9); color: #1a1a2e; font-size: 0.7rem; padding: 3px 10px; border-radius: 12px; font-weight: bold; z-index: 2; }

        /* Bouton ajout rapide au survol */
        .quick-add { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(212,175,55,0.95); color: #1a1a2e; text-align: center; padding: 0.8rem; font-weight: bold; font-size: 0.85rem; letter-spacing: 1px; transform: translateY(100%); transition: transform 0.3s; z-index: 3; border: none; cursor: pointer; font-family: 'Georgia', serif; width: 100%; }
        .product-card:hover .quick-add { transform: translateY(0); }

        /* Infos produit */
        .product-info { padding: 1.3rem; }
        .product-category { font-size: 0.65rem; color: #d4af37; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.4rem; }
        .product-name { font-size: 1.1rem; color: #1a1a2e; margin-bottom: 0.3rem; font-weight: bold; }
        .product-brand { color: #999; font-size: 0.82rem; margin-bottom: 0.5rem; }
        .product-notes { font-size: 0.75rem; color: #bbb; font-style: italic; margin-bottom: 0.6rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-stars { color: #d4af37; font-size: 0.85rem; letter-spacing: 2px; margin-bottom: 0.6rem; }
        .product-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 0.8rem; border-top: 1px solid #f0ebe3; }
        .product-price { color: #d4af37; font-size: 1.4rem; font-weight: bold; }
        .product-price-old { color: #ccc; font-size: 0.85rem; text-decoration: line-through; margin-left: 0.3rem; }
        .btn-voir { background: #1a1a2e; color: white; padding: 0.5rem 1.2rem; border-radius: 6px; text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; transition: all 0.2s; }
        .btn-voir:hover { background: #d4af37; color: #1a1a2e; }

        /* Stock indicator */
        .stock-bar { margin-top: 0.6rem; }
        .stock-bar-label { display: flex; justify-content: space-between; font-size: 0.72rem; color: #999; margin-bottom: 0.3rem; }
        .stock-bar-track { height: 4px; background: #f0ebe3; border-radius: 2px; overflow: hidden; }
        .stock-bar-fill { height: 100%; border-radius: 2px; background: linear-gradient(90deg, #d4af37, #f0d060); }

        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem 1.5rem; margin-bottom: 1.5rem; border-radius: 8px; }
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
        <a href="{{ url('/panier') }}">Panier ({{ count(session('cart', [])) }})</a>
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
    <div class="gold-line"></div>
    <p>{{ $products->total() }} parfums disponibles</p>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ url('/catalogue') }}" class="filters">
        <input type="text" name="search" placeholder="Rechercher un parfum, une marque..." value="{{ request('search') }}">
        <select name="category">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-gold">Rechercher</button>
        <a href="{{ url('/catalogue') }}" class="btn-outline">Réinitialiser</a>
    </form>

    <div class="results-bar">
        <div class="results-count"><span>{{ $products->total() }}</span> parfums trouvés</div>
    </div>

    <div class="products-grid">
        @forelse($products as $product)
        <div class="product-card">
            <span class="badge-new">Nouveau</span>
            <span class="badge-marque">{{ $product->marque }}</span>

            <div class="product-img">
                <img src="{{ asset('images/flacon-ks.svg') }}" alt="{{ $product->nom }}">
                <span class="contenance-badge">{{ $product->contenance }}</span>
                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                    @csrf
                    <button type="submit" class="quick-add">Ajouter au panier</button>
                </form>
            </div>

            <div class="product-info">
                <div class="product-category">{{ $product->category->nom }}</div>
                <div class="product-name">{{ $product->nom }}</div>
                <div class="product-brand">{{ $product->marque }}</div>
                <div class="product-notes">{{ $product->notes_tete }}</div>
                <div class="product-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>

                <div class="stock-bar">
                    <div class="stock-bar-label">
                        <span>Stock disponible</span>
                        <span>{{ $product->stock }} unités</span>
                    </div>
                    <div class="stock-bar-track">
                        <div class="stock-bar-fill" style="width: {{ min(($product->stock / 40) * 100, 100) }}%"></div>
                    </div>
                </div>

                <div class="product-footer">
                    <div>
                        <span class="product-price">{{ number_format($product->prix, 2) }} FCFA</span>
                    </div>
                    <a href="{{ url('/produit/' . $product->slug) }}" class="btn-voir">Voir</a>
                </div>
            </div>
        </div>
        @empty
            <p style="color:#888; grid-column:1/-1; text-align:center; padding:3rem;">Aucun parfum trouvé.</p>
        @endforelse
    </div>

    <div style="margin-top:2rem; text-align:center;">
        {{ $products->links() }}
    </div>
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>

</body>
</html>