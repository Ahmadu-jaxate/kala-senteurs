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
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 2rem; }
        .breadcrumb { font-size: 0.85rem; color: #888; margin-bottom: 1.5rem; }
        .breadcrumb a { color: #888; text-decoration: none; }
        .breadcrumb a:hover { color: #d4af37; }
        .breadcrumb span { color: #d4af37; margin: 0 0.5rem; }

        /* Layout principal */
        .product-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; background: white; border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 30px rgba(0,0,0,0.08); margin-bottom: 2rem; }

        /* Galerie */
        .gallery { display: flex; flex-direction: column; gap: 1rem; }
        .main-image { background: linear-gradient(145deg, #1a1a2e, #0f3460); border-radius: 12px; height: 400px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        .main-image img { height: 340px; object-fit: contain; filter: drop-shadow(0 8px 25px rgba(0,0,0,0.6)); transition: transform 0.3s; }
        .main-image img:hover { transform: scale(1.05); }
        .main-image .marque-badge { position: absolute; top: 15px; left: 15px; background: rgba(212,175,55,0.95); color: #1a1a2e; font-size: 0.75rem; padding: 4px 12px; border-radius: 15px; font-weight: bold; }
        .thumbnails { display: flex; gap: 0.8rem; }
        .thumb { width: 80px; height: 80px; background: linear-gradient(145deg, #1a1a2e, #16213e); border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid transparent; transition: border-color 0.2s; }
        .thumb:hover, .thumb.active { border-color: #d4af37; }
        .thumb img { height: 60px; object-fit: contain; filter: drop-shadow(0 2px 6px rgba(0,0,0,0.5)); }

        /* Infos produit */
        .product-info .category { font-size: 0.75rem; color: #d4af37; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 0.5rem; }
        .product-info h1 { font-size: 2.2rem; color: #1a1a2e; margin-bottom: 0.3rem; }
        .product-info .brand { color: #999; font-size: 0.95rem; margin-bottom: 1rem; }
        .rating-row { display: flex; align-items: center; gap: 0.8rem; margin-bottom: 1rem; }
        .rating-stars { color: #d4af37; font-size: 1.1rem; letter-spacing: 2px; }
        .rating-count { color: #888; font-size: 0.85rem; }
        .price-row { display: flex; align-items: baseline; gap: 0.8rem; margin: 1.2rem 0; }
        .price-main { font-size: 2.8rem; font-weight: bold; color: #d4af37; }
        .price-per { color: #999; font-size: 0.85rem; }
        .stock-status { display: inline-flex; align-items: center; gap: 0.4rem; color: #28a745; font-size: 0.9rem; margin-bottom: 1.2rem; background: #f0fff4; padding: 0.4rem 1rem; border-radius: 20px; }
        .stock-dot { width: 8px; height: 8px; background: #28a745; border-radius: 50%; }
        .description { color: #555; line-height: 1.8; margin-bottom: 1.5rem; font-size: 0.95rem; }

        /* Notes olfactives */
        .notes-card { background: #faf8f5; border-radius: 10px; padding: 1.3rem; margin-bottom: 1.5rem; border-left: 3px solid #d4af37; }
        .notes-title { font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 1rem; }
        .note-row { display: flex; align-items: center; gap: 1rem; padding: 0.5rem 0; border-bottom: 1px solid #ede8e0; }
        .note-row:last-child { border-bottom: none; }
        .note-label { color: #aaa; font-size: 0.82rem; min-width: 90px; }
        .note-dots { display: flex; gap: 4px; margin-right: 0.5rem; }
        .dot { width: 8px; height: 8px; border-radius: 50%; }
        .dot-tete { background: #f0d060; }
        .dot-coeur { background: #d4af37; }
        .dot-fond { background: #b8962e; }
        .note-value { color: #2c2c2c; font-size: 0.88rem; font-style: italic; }

        /* Boutons */
        .btn-add { width: 100%; padding: 1.1rem; background: #d4af37; color: #1a1a2e; border: none; cursor: pointer; font-size: 1rem; font-weight: bold; border-radius: 8px; font-family: 'Georgia', serif; letter-spacing: 2px; transition: background 0.2s; margin-bottom: 0.8rem; }
        .btn-add:hover { background: #b8962e; }
        .btn-back { display: block; text-align: center; padding: 0.8rem; border: 1px solid #1a1a2e; color: #1a1a2e; text-decoration: none; border-radius: 8px; font-size: 0.9rem; transition: all 0.2s; }
        .btn-back:hover { background: #1a1a2e; color: white; }

        /* Section avis */
        .reviews-section { background: white; border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 2rem; }
        .reviews-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 2px solid #d4af37; }
        .reviews-header h2 { font-size: 1.5rem; color: #1a1a2e; }
        .reviews-summary { display: flex; gap: 3rem; align-items: center; margin-bottom: 2rem; padding: 1.5rem; background: #faf8f5; border-radius: 10px; }
        .big-rating { text-align: center; }
        .big-number { font-size: 4rem; font-weight: bold; color: #d4af37; line-height: 1; }
        .big-stars { color: #d4af37; font-size: 1.3rem; letter-spacing: 2px; }
        .big-count { color: #888; font-size: 0.85rem; margin-top: 0.3rem; }
        .rating-bars { flex: 1; }
        .rating-bar-row { display: flex; align-items: center; gap: 0.8rem; margin-bottom: 0.4rem; font-size: 0.82rem; color: #888; }
        .rating-bar-track { flex: 1; height: 8px; background: #e8e0d8; border-radius: 4px; overflow: hidden; }
        .rating-bar-fill { height: 100%; background: #d4af37; border-radius: 4px; }

        /* Liste avis */
        .reviews-list { display: flex; flex-direction: column; gap: 1.5rem; }
        .review-card { background: #faf8f5; border-radius: 10px; padding: 1.5rem; border-left: 3px solid #d4af37; }
        .review-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.8rem; }
        .reviewer { display: flex; align-items: center; gap: 0.8rem; }
        .reviewer-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #1a1a2e, #0f3460); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #d4af37; font-weight: bold; font-size: 1rem; }
        .reviewer-name { font-weight: bold; color: #1a1a2e; font-size: 0.9rem; }
        .reviewer-date { color: #bbb; font-size: 0.75rem; margin-top: 0.1rem; }
        .review-stars { color: #d4af37; font-size: 0.9rem; }
        .review-text { color: #555; font-size: 0.9rem; line-height: 1.6; }

        /* Formulaire avis */
        .review-form { background: white; border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .review-form h3 { font-size: 1.3rem; color: #1a1a2e; margin-bottom: 1.5rem; padding-bottom: 0.8rem; border-bottom: 2px solid #d4af37; }
        .star-select { display: flex; gap: 0.5rem; margin-bottom: 1rem; }
        .star-select input { display: none; }
        .star-select label { font-size: 2rem; color: #ddd; cursor: pointer; transition: color 0.2s; }
        .star-select label:hover, .star-select label:hover ~ label, .star-select input:checked ~ label { color: #d4af37; }
        .star-select { direction: rtl; }
        .star-select label:hover, .star-select label:hover ~ label { color: #d4af37; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.4rem; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.8rem 1rem; border: 1px solid #e0d9d0; border-radius: 8px; font-size: 0.9rem; font-family: 'Georgia', serif; outline: none; transition: border-color 0.2s; }
        .form-group input:focus, .form-group textarea:focus { border-color: #d4af37; }
        .form-group textarea { height: 120px; resize: vertical; }
        .btn-submit { background: #d4af37; color: #1a1a2e; padding: 0.9rem 2rem; border: none; cursor: pointer; font-size: 0.95rem; font-weight: bold; border-radius: 8px; font-family: 'Georgia', serif; letter-spacing: 1px; transition: background 0.2s; }
        .btn-submit:hover { background: #b8962e; }

        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem 1.5rem; margin-bottom: 1.5rem; border-radius: 8px; }
        footer { background: #1a1a2e; color: #888; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media(max-width:768px) { .product-layout { grid-template-columns: 1fr; } }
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
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="breadcrumb">
        <a href="{{ url('/') }}">Accueil</a>
        <span>›</span>
        <a href="{{ url('/catalogue') }}">Catalogue</a>
        <span>›</span>
        {{ $product->nom }}
    </div>

    <div class="product-layout">
        <!-- Galerie -->
        <div class="gallery">
            <div class="main-image">
                <span class="marque-badge">{{ $product->marque }}</span>
                <img src="{{ asset('images/flacon-ks.svg') }}" alt="{{ $product->nom }}" id="mainImg">
            </div>
            <div class="thumbnails">
                <div class="thumb active" onclick="changeView(this)">
                    <img src="{{ asset('images/flacon-ks.svg') }}" alt="Vue 1">
                </div>
                <div class="thumb" onclick="changeView(this)">
                    <img src="{{ asset('images/flacon-ks.svg') }}" alt="Vue 2" style="transform:rotate(15deg)">
                </div>
                <div class="thumb" onclick="changeView(this)">
                    <img src="{{ asset('images/flacon-ks.svg') }}" alt="Vue 3" style="transform:rotate(-15deg)">
                </div>
            </div>
        </div>

        <!-- Infos -->
        <div class="product-info">
            <div class="category">{{ $product->category->nom }}</div>
            <h1>{{ $product->nom }}</h1>
            <div class="brand">{{ $product->marque }} — {{ $product->contenance }}</div>

            <div class="rating-row">
                <div class="rating-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <span class="rating-count">(3 avis)</span>
            </div>

            <div class="price-row">
                <span class="price-main">{{ number_format($product->prix, 2) }} FCFA</span>
                <span class="price-per">/ {{ $product->contenance }}</span>
            </div>

            <div class="stock-status">
                <div class="stock-dot"></div>
                En stock — {{ $product->stock }} unités disponibles
            </div>

            <p class="description">{{ $product->description }}</p>

            <div class="notes-card">
                <div class="notes-title">Composition olfactive</div>
                @if($product->notes_tete)
                <div class="note-row">
                    <span class="note-label">Notes de tête</span>
                    <div class="note-dots"><div class="dot dot-tete"></div><div class="dot dot-tete"></div><div class="dot dot-tete"></div></div>
                    <span class="note-value">{{ $product->notes_tete }}</span>
                </div>
                @endif
                @if($product->notes_coeur)
                <div class="note-row">
                    <span class="note-label">Notes de cœur</span>
                    <div class="note-dots"><div class="dot dot-coeur"></div><div class="dot dot-coeur"></div><div class="dot dot-coeur"></div></div>
                    <span class="note-value">{{ $product->notes_coeur }}</span>
                </div>
                @endif
                @if($product->notes_fond)
                <div class="note-row">
                    <span class="note-label">Notes de fond</span>
                    <div class="note-dots"><div class="dot dot-fond"></div><div class="dot dot-fond"></div><div class="dot dot-fond"></div></div>
                    <span class="note-value">{{ $product->notes_fond }}</span>
                </div>
                @endif
            </div>

            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                @csrf
                <button type="submit" class="btn-add">Ajouter au panier</button>
            </form>
            <a href="{{ url('/catalogue') }}" class="btn-back">Continuer les achats</a>
        </div>
    </div>

    <!-- Section avis -->
    <div class="reviews-section">
        <div class="reviews-header">
            <h2>Avis clients</h2>
            <div style="color:#888; font-size:0.85rem;">3 avis vérifiés</div>
        </div>

        <div class="reviews-summary">
            <div class="big-rating">
                <div class="big-number">5.0</div>
                <div class="big-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <div class="big-count">3 avis</div>
            </div>
            <div class="rating-bars">
                <div class="rating-bar-row">
                    <span>5</span>
                    <div class="rating-bar-track"><div class="rating-bar-fill" style="width:100%"></div></div>
                    <span>3</span>
                </div>
                <div class="rating-bar-row">
                    <span>4</span>
                    <div class="rating-bar-track"><div class="rating-bar-fill" style="width:0%"></div></div>
                    <span>0</span>
                </div>
                <div class="rating-bar-row">
                    <span>3</span>
                    <div class="rating-bar-track"><div class="rating-bar-fill" style="width:0%"></div></div>
                    <span>0</span>
                </div>
            </div>
        </div>

        <div class="reviews-list">
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer">
                        <div class="reviewer-avatar">M</div>
                        <div>
                            <div class="reviewer-name">Mamadou</div>
                            <div class="reviewer-date">Il y a 2 jours</div>
                        </div>
                    </div>
                    <div class="review-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                </div>
                <p class="review-text">Parfum exceptionnel, la tenue est remarquable. Je le porte depuis plusieurs heures et il sent encore très bon. Livraison rapide et emballage soigné.</p>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer">
                        <div class="reviewer-avatar">F</div>
                        <div>
                            <div class="reviewer-name">Fatou</div>
                            <div class="reviewer-date">Il y a 1 semaine</div>
                        </div>
                    </div>
                    <div class="review-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                </div>
                <p class="review-text">Je recommande vivement ce parfum. Les notes sont exactement comme décrites, très élégant et raffiné. Le flacon est magnifique aussi.</p>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer">
                        <div class="reviewer-avatar">O</div>
                        <div>
                            <div class="reviewer-name">Ousmane</div>
                            <div class="reviewer-date">Il y a 2 semaines</div>
                        </div>
                    </div>
                    <div class="review-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                </div>
                <p class="review-text">Très satisfait de mon achat. Ce parfum est authentique et la qualité est au rendez-vous. Prix très raisonnable pour un parfum de cette qualité.</p>
            </div>
        </div>
    </div>

    <!-- Formulaire avis -->
    <div class="review-form">
        <h3>Laisser un avis</h3>
        <form>
            <div class="form-group">
                <label>Votre note</label>
                <div class="star-select">
                    <input type="radio" id="s5" name="note" value="5"><label for="s5">&#9733;</label>
                    <input type="radio" id="s4" name="note" value="4"><label for="s4">&#9733;</label>
                    <input type="radio" id="s3" name="note" value="3"><label for="s3">&#9733;</label>
                    <input type="radio" id="s2" name="note" value="2"><label for="s2">&#9733;</label>
                    <input type="radio" id="s1" name="note" value="1"><label for="s1">&#9733;</label>
                </div>
            </div>
            <div class="form-group">
                <label>Votre nom</label>
                <input type="text" placeholder="Ex: Amadou">
            </div>
            <div class="form-group">
                <label>Votre avis</label>
                <textarea placeholder="Partagez votre expérience avec ce parfum..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Publier mon avis</button>
        </form>
    </div>
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>

<script>
function changeView(thumb) {
    document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}
</script>

</body>
</html>