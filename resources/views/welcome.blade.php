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

        /* Hero */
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

        /* Sections */
        .section { padding: 3rem 2rem; max-width: 1200px; margin: 0 auto; }
        .section-title { text-align: center; margin-bottom: 2rem; }
        .section-title h2 { font-size: 2rem; color: #1a1a2e; margin-bottom: 0.5rem; }
        .section-title .subtitle { color: #888; font-size: 0.9rem; letter-spacing: 2px; text-transform: uppercase; }
        .section-title .gold-line { width: 50px; height: 2px; background: #d4af37; margin: 1rem auto; }

        /* Types parfums */
        .parfums-types { background: white; border-radius: 12px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 3rem; }
        .parfums-types h3 { font-size: 1.2rem; color: #1a1a2e; margin-bottom: 1.5rem; padding-bottom: 0.8rem; border-bottom: 2px solid #d4af37; display: flex; align-items: center; gap: 0.8rem; }
        .parfums-types h3 img { height: 32px; object-fit: contain; }
        .types-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; }
        .type-card { background: #faf8f5; border-radius: 8px; padding: 1rem 1.2rem; text-decoration: none; color: #2c2c2c; border: 1px solid #e8ddd0; transition: all 0.3s; display: flex; align-items: center; gap: 0.8rem; font-size: 0.9rem; }
        .type-card:hover { background: #1a1a2e; color: #d4af37; border-color: #1a1a2e; transform: translateY(-3px); }

        /* Catégories */
        .categories { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 3rem; }
        .category-badge { padding: 0.6rem 1.8rem; border: 1px solid #d4af37; color: #1a1a2e; text-decoration: none; border-radius: 25px; font-size: 0.85rem; letter-spacing: 1px; transition: all 0.3s; }
        .category-badge:hover { background: #d4af37; color: white; }

        /* Produits */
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
        .product-card .info .notes-preview { font-size: 0.72rem; color: #aaa; font-style: italic; margin-bottom: 0.4rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .stars { color: #d4af37; font-size: 0.85rem; margin-bottom: 0.4rem; letter-spacing: 2px; }
        .product-card .info .prix { color: #d4af37; font-size: 1.2rem; font-weight: bold; }
        .product-card .info a { display: block; text-align: center; margin-top: 0.8rem; padding: 0.6rem; background: #1a1a2e; color: white; text-decoration: none; font-size: 0.82rem; letter-spacing: 1px; transition: all 0.2s; border-radius: 3px; }
        .product-card .info a:hover { background: #d4af37; color: #1a1a2e; }

        /* Promo */
        .promo-banner { background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; text-align: center; padding: 3rem 2rem; margin: 2rem 0; border-radius: 12px; border: 1px solid rgba(212,175,55,0.3); }
        .promo-banner h3 { font-size: 1.8rem; color: #d4af37; margin-bottom: 0.5rem; }
        .promo-banner p { opacity: 0.7; margin-bottom: 1.5rem; }

        /* Pourquoi nous choisir */
        .why-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 3rem; }
        .why-card { background: white; border-radius: 10px; padding: 2rem 1.5rem; text-align: center; box-shadow: 0 2px 15px rgba(0,0,0,0.06); border-top: 3px solid #d4af37; transition: transform 0.3s; }
        .why-card:hover { transform: translateY(-5px); }
        .why-card .why-icon { width: 55px; height: 55px; background: linear-gradient(135deg, #1a1a2e, #0f3460); border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; }
        .why-card .why-icon svg { width: 28px; height: 28px; fill: #d4af37; }
        .why-card h4 { color: #1a1a2e; font-size: 1rem; margin-bottom: 0.5rem; }
        .why-card p { color: #888; font-size: 0.85rem; line-height: 1.5; }

        /* Chiffres avec animation */
        .stats-section { background: linear-gradient(135deg, #1a1a2e, #0f3460); padding: 4rem 2rem; text-align: center; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 2rem; max-width: 900px; margin: 0 auto; }
        .stat-item { color: white; }
        .stat-number { font-size: 2.8rem; font-weight: bold; color: #d4af37; display: block; }
        .stat-label { font-size: 0.9rem; color: rgba(255,255,255,0.7); margin-top: 0.3rem; letter-spacing: 1px; text-transform: uppercase; }
        .stat-line { width: 40px; height: 2px; background: #d4af37; margin: 0.8rem auto; }

        /* Témoignages */
        .testimonials { background: #f8f4ef; padding: 4rem 2rem; }
        .testimonials-inner { max-width: 1100px; margin: 0 auto; }
        .testimonials h2 { text-align: center; font-size: 2rem; color: #1a1a2e; margin-bottom: 0.5rem; }
        .testi-gold-line { width: 50px; height: 2px; background: #d4af37; margin: 1rem auto 2.5rem; }
        .testi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; }
        .testi-card { background: white; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 15px rgba(0,0,0,0.06); border-left: 4px solid #d4af37; position: relative; }
        .testi-card::before { content: '"'; position: absolute; top: 10px; right: 20px; font-size: 5rem; color: rgba(212,175,55,0.15); font-family: Georgia, serif; line-height: 1; }
        .testi-stars { color: #d4af37; font-size: 1rem; letter-spacing: 3px; margin-bottom: 0.8rem; }
        .testi-text { color: #555; font-size: 0.95rem; line-height: 1.6; font-style: italic; margin-bottom: 1.2rem; }
        .testi-author { display: flex; align-items: center; gap: 0.8rem; }
        .testi-avatar { width: 42px; height: 42px; background: linear-gradient(135deg, #1a1a2e, #0f3460); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #d4af37; font-weight: bold; font-size: 1rem; }
        .testi-name { font-weight: bold; color: #1a1a2e; font-size: 0.9rem; }
        .testi-role { color: #888; font-size: 0.78rem; }

        /* Footer */
        .footer-social { background: #1a1a2e; border-top: 1px solid rgba(212,175,55,0.3); padding: 1.2rem 2rem; }
        .footer-social-inner { max-width: 1200px; margin: 0 auto; display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 1.5rem; }
        .footer-social a { color: #888; text-decoration: none; font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem; transition: color 0.2s; }
        .footer-social a:hover { color: #d4af37; }
        .footer-social .sep { color: rgba(212,175,55,0.4); font-size: 1.2rem; }
        .footer-bottom { background: #12121f; text-align: center; padding: 1rem 2rem; }
        .footer-bottom p { color: #555; font-size: 0.8rem; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem 1.5rem; margin: 1rem 2rem; border-radius: 4px; }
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

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<!-- Hero -->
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

    <!-- Types de parfums -->
    <div class="parfums-types">
        <h3>
            <img src="{{ asset('images/flacon-ks.svg') }}" alt="KS">
            Nos Parfums
        </h3>
        <div class="types-grid">
            <a href="{{ url('/catalogue') }}" class="type-card"><span>Parfum femme</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>Parfum homme</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>Parfums unisexes</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>Coffrets cadeaux</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>Cosmétiques parfumés</span></a>
            <a href="{{ url('/catalogue') }}" class="type-card"><span>Parfums pour enfants</span></a>
        </div>
    </div>

    <!-- Familles olfactives -->
    <div class="section-title">
        <h2>Nos Familles Olfactives</h2>
        <div class="gold-line"></div>
    </div>
    <div class="categories">
        @foreach($categories as $cat)
            <a href="{{ url('/catalogue?category=' . $cat->id) }}" class="category-badge">{{ $cat->nom }}</a>
        @endforeach
    </div>

    <!-- Bannière promo -->
    <div class="promo-banner">
        <h3>Livraison gratuite</h3>
        <p>Sur toutes vos commandes — Profitez de nos parfums de luxe livrés chez vous</p>
        <a href="{{ url('/catalogue') }}" class="btn-gold">Commander maintenant</a>
    </div>

    <!-- Sélection produits -->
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
                <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <div class="prix">{{ number_format($product->prix, 2) }} FCFA</div>
                <a href="{{ url('/produit/' . $product->slug) }}">Voir le produit</a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pourquoi nous choisir -->
    <div class="section-title" style="margin-top:3rem;">
        <h2>Pourquoi choisir Kala Senteurs ?</h2>
        <div class="gold-line"></div>
    </div>
    <div class="why-grid">
        <div class="why-card">
            <div class="why-icon">
                <svg viewBox="0 0 24 24"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
            </div>
            <h4>Livraison rapide</h4>
            <p>Vos commandes livrées en 24 à 48 heures partout au Sénégal et à l'international.</p>
        </div>
        <div class="why-card">
            <div class="why-icon">
                <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
            </div>
            <h4>Produits authentiques</h4>
            <p>Tous nos parfums sont certifiés authentiques, sélectionnés auprès de fournisseurs agréés.</p>
        </div>
        <div class="why-card">
            <div class="why-icon">
                <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
            </div>
            <h4>Paiement sécurisé</h4>
            <p>Vos transactions sont protégées par un système de paiement entièrement sécurisé.</p>
        </div>
        <div class="why-card">
            <div class="why-icon">
                <svg viewBox="0 0 24 24"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.35C18 2.53 15.86.4 13.35.4c-1.41 0-2.73.62-3.64 1.71L12 4.5l2.29-2.39C14.79 1.6 15.56 1.4 16 1.4c1.38 0 2.5 1.12 2.5 2.5 0 1.38-1.12 2.5-2.5 2.5H3c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h18c.55 0 1-.45 1-1V7c0-.55-.45-1-1-1zm-9 8.5L7 11h3V7h2v4h3l-4 3.5z"/></svg>
            </div>
            <h4>Cadeaux disponibles</h4>
            <p>Nos coffrets cadeaux élégants sont parfaits pour toutes les occasions spéciales.</p>
        </div>
    </div>

</div>

<!-- Section chiffres avec animation -->
<div class="stats-section">
    <div class="stats-grid">
        <div class="stat-item">
            <span class="stat-number" data-target="500">0</span>
            <div class="stat-line"></div>
            <span class="stat-label">Clients satisfaits</span>
        </div>
        <div class="stat-item">
            <span class="stat-number" data-target="300">0</span>
            <div class="stat-line"></div>
            <span class="stat-label">Produits disponibles</span>
        </div>
        <div class="stat-item">
            <span class="stat-number" data-target="98">0</span>
            <div class="stat-line"></div>
            <span class="stat-label">% de satisfaction</span>
        </div>
        <div class="stat-item">
            <span class="stat-number" data-target="200">0</span>
            <div class="stat-line"></div>
            <span class="stat-label">Commandes livrées</span>
        </div>
    </div>
</div>

<!-- Témoignages -->
<div class="testimonials">
    <div class="testimonials-inner">
        <h2>Ils nous font confiance</h2>
        <div class="testi-gold-line"></div>
        <div class="testi-grid">
            <div class="testi-card">
                <div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p class="testi-text">Les meilleurs parfums que j'ai achetés en ligne. La qualité est exceptionnelle et la livraison a été très rapide. Je recommande vivement Kala Senteurs.</p>
                <div class="testi-author">
                    <div class="testi-avatar">M</div>
                    <div>
                        <div class="testi-name">Mamadou</div>
                        <div class="testi-role">Client fidèle</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p class="testi-text">La livraison a été très rapide et les parfums sont exactement comme décrits. L'emballage est soigné et les flacons sont magnifiques. Très satisfaite.</p>
                <div class="testi-author">
                    <div class="testi-avatar">F</div>
                    <div>
                        <div class="testi-name">Fatou</div>
                        <div class="testi-role">Cliente vérifiée</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p class="testi-text">Très satisfait de mon achat. Les parfums de Kala Senteurs sont authentiques et les prix sont très raisonnables. Je vais certainement recommander.</p>
                <div class="testi-author">
                    <div class="testi-avatar">O</div>
                    <div>
                        <div class="testi-name">Ousmane</div>
                        <div class="testi-role">Client vérifié</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer réseaux sociaux -->
<div class="footer-social">
    <div class="footer-social-inner">
        <a href="mailto:ahmadoudiakhatekala@gmail.com">
            ahmadoudiakhatekala@gmail.com
        </a>
        <span class="sep">|</span>
        <a href="https://www.instagram.com/ahmadu_jaxate_kala" target="_blank">
            Instagram
        </a>
        <span class="sep">|</span>
        <a href="https://www.facebook.com/Ahmadu.Jaxate.Kala" target="_blank">
            Facebook
        </a>
        <span class="sep">|</span>
        <a href="https://twitter.com/Ahmadu_jaxate" target="_blank">
            Twitter
        </a>
    </div>
</div>

<div class="footer-bottom">
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</div>

<!-- Animation compteurs -->
<script>
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                counter.textContent = '+' + Math.floor(current);
                if (counter.getAttribute('data-target') === '98') {
                    counter.textContent = Math.floor(current) + '%';
                }
            }, 16);
        });
    }

    const statsSection = document.querySelector('.stats-section');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.disconnect();
            }
        });
    }, { threshold: 0.3 });

    observer.observe(statsSection);
</script>

</body>
</html>