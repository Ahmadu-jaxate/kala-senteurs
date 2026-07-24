<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kala Senteurs - Parfums de Luxe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #faf8f5; color: #2c2c2c; }
        nav { background: #1a1a2e; padding: 0.8rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav-logo { display: flex; align-items: center; gap: 0.8rem; text-decoration: none; }
        .nav-logo svg { width: 45px; height: 45px; }
        .nav-logo-text { color: #d4af37; font-size: 1.3rem; letter-spacing: 3px; font-weight: bold; }
        nav .nav-links a { color: #fff; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        nav .nav-links a:hover { color: #d4af37; }
        .hero { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); color: white; text-align: center; padding: 5rem 2rem; }
        .hero-logo { margin: 0 auto 2rem; width: 120px; height: 120px; }
        .hero h1 { font-size: 3.5rem; color: #d4af37; margin-bottom: 0.5rem; letter-spacing: 6px; }
        .hero .tagline { font-size: 1rem; opacity: 0.6; letter-spacing: 4px; text-transform: uppercase; margin-bottom: 1rem; }
        .hero p { font-size: 1.1rem; opacity: 0.8; margin-bottom: 2.5rem; max-width: 500px; margin-left: auto; margin-right: auto; }
        .hero-divider { width: 60px; height: 2px; background: #d4af37; margin: 1.5rem auto; }
        .btn-gold { background: #d4af37; color: #1a1a2e; padding: 1rem 2.5rem; border: none; cursor: pointer; font-size: 1rem; text-decoration: none; display: inline-block; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
        .btn-gold:hover { background: #b8962e; }
        .btn-outline-gold { border: 1px solid #d4af37; color: #d4af37; padding: 1rem 2.5rem; font-size: 1rem; text-decoration: none; display: inline-block; letter-spacing: 2px; text-transform: uppercase; margin-left: 1rem; }
        .btn-outline-gold:hover { background: rgba(212,175,55,0.1); }
        .section { padding: 3rem 2rem; max-width: 1200px; margin: 0 auto; }
        .section-title { text-align: center; margin-bottom: 2rem; }
        .section-title h2 { font-size: 2rem; color: #1a1a2e; margin-bottom: 0.5rem; }
        .section-title .subtitle { color: #888; font-size: 0.9rem; letter-spacing: 2px; text-transform: uppercase; }
        .section-title .gold-line { width: 50px; height: 2px; background: #d4af37; margin: 1rem auto; }
        .parfums-types { background: white; border-radius: 12px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 3rem; }
        .parfums-types h3 { font-size: 1.2rem; color: #1a1a2e; margin-bottom: 1.5rem; padding-bottom: 0.8rem; border-bottom: 2px solid #d4af37; display: flex; align-items: center; gap: 0.8rem; }
        .parfums-types h3 img { height: 32px; object-fit: contain; }
        .types-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; }
        .type-card { background: #faf8f5; border-radius: 8px; padding: 1rem 1.2rem; text-decoration: none; color: #2c2c2c; border: 1px solid #e8ddd0; transition: all 0.3s; display: flex; align-items: center; gap: 0.8rem; font-size: 0.9rem; }
        .type-card:hover { background: #1a1a2e; color: #d4af37; border-color: #1a1a2e; transform: translateY(-3px); }
        .categories { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 3rem; }
        .category-badge { padding: 0.6rem 1.8rem; border: 1px solid #d4af37; color: #1a1a2e; text-decoration: none; border-radius: 25px; font-size: 0.85rem; letter-spacing: 1px; transition: all 0.3s; }
        .category-badge:hover { background: #d4af37; color: white; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.5rem; }
        .product-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.08); transition: all 0.3s; }
        .product-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
        .product-img { width: 100%; height: 230px; background: linear-gradient(145deg, #1a1a2e, #0f3460); display: flex; align-items: center; justify-content: center; position: relative; }
        .product-img img { height: 190px; object-fit: contain; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.5)); }
        .marque-tag { position: absolute; top: 10px; left: 10px; background: rgba(212,175,55,0.95); color: #1a1a2e; font-size: 0.65rem; padding: 3px 10px; border-radius: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .contenance-tag { position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.6); color: #d4af37; font-size: 0.7rem; padding: 2px 8px; border-radius: 10px; }
        .product-card .info { padding: 1rem 1.2rem; }
        .product-card .info .cat { font-size: 0.65rem; color: #d4af37; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.3rem; }
        .product-card .info h3 { font-size: 1rem; margin-bottom: 0.2rem; color: #1a1a2e; }
        .product-card .info .marque-line { color: #888; font-size: 0.8rem; margin-bottom: 0.3rem; }
        .product-card .info .notes-preview { font-size: 0.72rem; color: #aaa; font-style: italic; margin-bottom: 0.6rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-card .info .prix { color: #d4af37; font-size: 1.2rem; font-weight: bold; }
        .product-card .info a { display: block; text-align: center; margin-top: 0.8rem; padding: 0.6rem; background: #1a1a2e; color: white; text-decoration: none; font-size: 0.82rem; letter-spacing: 1px; transition: all 0.2s; border-radius: 3px; }
        .product-card .info a:hover { background: #d4af37; color: #1a1a2e; }
        .promo-banner { background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; text-align: center; padding: 3rem 2rem; margin: 2rem 0; border-radius: 12px; border: 1px solid rgba(212,175,55,0.3); }
        .promo-banner h3 { font-size: 1.8rem; color: #d4af37; margin-bottom: 0.5rem; }
        .promo-banner p { opacity: 0.7; margin-bottom: 1.5rem; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem 1.5rem; margin: 1rem 2rem; border-radius: 4px; }

        /* Footer */
        .footer-social { background: #1a1a2e; border-top: 1px solid rgba(212,175,55,0.3); padding: 1.2rem 2rem; }
        .footer-social-inner { max-width: 1200px; margin: 0 auto; display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 1.5rem; }
        .footer-social a { color: #888; text-decoration: none; font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem; transition: color 0.2s; }
        .footer-social a:hover { color: #d4af37; }
        .footer-social .sep { color: rgba(212,175,55,0.4); font-size: 1.2rem; }
        .footer-bottom { background: #12121f; text-align: center; padding: 1rem 2rem; }
        .footer-bottom p { color: #555; font-size: 0.8rem; }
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

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="hero">
    <div class="hero-logo">
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <rect x="2" y="2" width="96" height="96" fill="none" stroke="#d4af37" stroke-width="1.5"/>
            <polygon points="30,2 70,2 98,30 98,70 70,98 30,98 2,70 2,30" fill="none" stroke="#d4af37" stroke-width="2.5"/>
            <text x="12" y="68" font-family="Georgia,serif" font-size="58" font-weight="bold" fill="#d4af37">K</text>
            <text x="40" y="72" font-family="Georgia,serif" font-size="52" font-weight="bold" fill="white" font-style="italic">S</text>
        </svg>
    </div>
    <div class="tagline">Maison de Parfums</div>
    <h1>KALA SENTEURS</h1>
    <div class="hero-divider"></div>
    <p>Découvrez notre collection exclusive de parfums de luxe, créés pour sublimer chaque instant</p>
    <a href="{{ url('/catalogue') }}" class="btn-gold">Découvrir la collection</a>
    <a href="{{ url('/catalogue') }}" class="btn-outline-gold">Nos nouveautés</a>
</div>

<div class="section">

    <div class="parfums-types">
        <h3>
            <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
            Nos Parfums
        </h3>
        <div class="types-grid">
            <a href="{{ url('/catalogue') }}" class="type-card"><span>👩</span><span>Parfum femme</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>👨</span><span>Parfum homme</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>✨</span><span>Parfums unisexes</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>🎁</span><span>Coffrets cadeaux</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>💄</span><span>Cosmétiques parfumés</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>🧒</span><span>Parfums pour enfants</span></a>
        </div>
    </div>

    <div class="section-title">
        <h2>Nos Familles Olfactives</h2>
        <div class="gold-line"></div>
    </div>
    <div class="categories">
        @foreach($categories as $cat)
            <a href="{{ url('/catalogue?category=' . $cat->id) }}" class="category-badge">{{ $cat->nom }}</a>
        @endforeach
    </div>

    <div class="promo-banner">
        <h3>🎁 Livraison gratuite</h3>
        <p>Sur toutes vos commandes — Profitez de nos parfums de luxe livrés chez vous</p>
        <a href="{{ url('/catalogue') }}" class="btn-gold">Commander maintenant</a>
    </div>

    <div class="section-title">
        <h2>Nos Sélections</h2>
        <div class="gold-line"></div>
        <p class="subtitle">Guerlain · Lattafa · Kala — Les meilleures fragrances</p>
    </div>

    <div class="products-grid">
        @foreach($products as $product)
        <div class="product-card">
            <div class="product-img">
                <span class="marque-tag">{{ $product->marque }}</span>
                <span class="contenance-tag">{{ $product->contenance }}</span>
                <img src="{{ asset('images/flacon-ks.svg') }}" alt="{{ $product->nom }}">
            </div>
            <div class="info">
                <div class="cat">{{ $product->category->nom ?? '' }}</div>
                <h3>{{ $product->nom }}</h3>
                <div class="marque-line">{{ $product->marque }} — {{ $product->contenance }}</div>
                <div class="notes-preview">{{ $product->notes_tete }}</div>
                <div class="prix">{{ number_format($product->prix, 2) }} €</div>
                <a href="{{ url('/produit/' . $product->slug) }}">Voir le produit →</a>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- Footer réseaux sociaux -->
<div class="footer-social">
    <div class="footer-social-inner">
        <a href="mailto:ahmadoudiakhatekala@gmail.com">
            ✉️ ahmadoudiakhatekala@gmail.com
        </a>
        <span class="sep">|</span>
        <a href="https://www.instagram.com/ahmadu_jaxate_kala" target="_blank">
            📷 Instagram
        </a>
        <span class="sep">|</span>
        <a href="https://www.facebook.com/Ahmadu.Jaxate.Kala" target="_blank">
            👥 Facebook
        </a>
        <span class="sep">|</span>
        <a href="https://twitter.com/Ahmadu_jaxate" target="_blank">
            🐦 Twitter
        </a>
    </div>
</div>

<div class="footer-bottom">
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</div>

</body>
</html>