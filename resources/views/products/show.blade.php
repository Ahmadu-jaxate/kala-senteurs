<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->nom }} — Kala Senteurs</title>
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
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 2rem; }
        .breadcrumb { font-size: 0.85rem; color: #888; margin-bottom: 1.5rem; }
        .breadcrumb a { color: #888; text-decoration: none; }
        .breadcrumb a:hover { color: #d4af37; }
        .product-detail { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; background: white; border-radius: 12px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .product-image { background: linear-gradient(145deg, #1a1a2e, #0f3460); border-radius: 10px; height: 400px; display: flex; align-items: center; justify-content: center; position: relative; }
        .product-image img { height: 340px; object-fit: contain; filter: drop-shadow(0 8px 20px rgba(0,0,0,0.6)); }
        .product-image .marque-badge { position: absolute; top: 15px; left: 15px; background: rgba(212,175,55,0.95); color: #1a1a2e; font-size: 0.75rem; padding: 4px 12px; border-radius: 15px; font-weight: bold; letter-spacing: 1px; }
        .info .category { font-size: 0.8rem; color: #d4af37; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.5rem; }
        .info h1 { font-size: 2rem; color: #1a1a2e; margin-bottom: 0.3rem; }
        .info .marque { color: #888; font-size: 0.95rem; margin-bottom: 1rem; }
        .info .prix { font-size: 2.5rem; color: #d4af37; font-weight: bold; margin: 1rem 0; }
        .info .stock { color: #28a745; font-size: 0.9rem; margin-bottom: 1rem; }
        .info .description { color: #555; line-height: 1.7; margin-bottom: 1.5rem; font-size: 0.95rem; }
        .notes-section { background: #faf8f5; border-radius: 8px; padding: 1.2rem; margin-bottom: 1.5rem; }
        .notes-section h3 { font-size: 0.85rem; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.8rem; }
        .note-row { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .note-row:last-child { border-bottom: none; }
        .note-label { color: #888; }
        .note-value { color: #2c2c2c; font-style: italic; }
        .btn-gold { display: block; text-align: center; background: #d4af37; color: #1a1a2e; padding: 1rem 2rem; border: none; cursor: pointer; font-size: 1rem; font-weight: bold; border-radius: 4px; width: 100%; font-family: 'Georgia', serif; transition: background 0.2s; }
        .btn-gold:hover { background: #b8962e; }
        .btn-outline { display: block; text-align: center; padding: 0.8rem; border: 1px solid #1a1a2e; color: #1a1a2e; text-decoration: none; border-radius: 4px; margin-top: 0.8rem; font-size: 0.9rem; }
        footer { background: #1a1a2e; color: #888; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media(max-width:768px) { .product-detail { grid-template-columns: 1fr; } }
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
        @endauth
    </div>
</nav>

<div class="container">
    <div class="breadcrumb">
        <a href="{{ url('/') }}">Accueil</a> →
        <a href="{{ url('/catalogue') }}">Catalogue</a> →
        {{ $product->nom }}
    </div>

    <div class="product-detail">
        <div>
            <div class="product-image">
                <span class="marque-badge">{{ $product->marque }}</span>
                <img src="{{ asset('images/flacon-ks.svg') }}" alt="{{ $product->nom }}">
            </div>
        </div>
        <div class="info">
            <div class="category">{{ $product->category->nom }}</div>
            <h1>{{ $product->nom }}</h1>
            <div class="marque">{{ $product->marque }} — {{ $product->contenance }}</div>
            <div class="prix">{{ number_format($product->prix, 2) }} €</div>
            <div class="stock">✓ En stock — {{ $product->stock }} unités disponibles</div>
            <p class="description">{{ $product->description }}</p>

            <div class="notes-section">
                <h3>Composition olfactive</h3>
                @if($product->notes_tete)
                <div class="note-row">
                    <span class="note-label">Notes de tête</span>
                    <span class="note-value">{{ $product->notes_tete }}</span>
                </div>
                @endif
                @if($product->notes_coeur)
                <div class="note-row">
                    <span class="note-label">Notes de cœur</span>
                    <span class="note-value">{{ $product->notes_coeur }}</span>
                </div>
                @endif
                @if($product->notes_fond)
                <div class="note-row">
                    <span class="note-label">Notes de fond</span>
                    <span class="note-value">{{ $product->notes_fond }}</span>
                </div>
                @endif
            </div>

            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                @csrf
                <button type="submit" class="btn-gold">🛒 Ajouter au panier</button>
            </form>
            <a href="{{ url('/catalogue') }}" class="btn-outline">← Continuer les achats</a>
        </div>
    </div>
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>
</body>
</html>