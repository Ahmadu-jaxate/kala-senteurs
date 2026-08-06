<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #faf8f5; color: #2c2c2c; }
        nav { background: #1a1a2e; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav .logo { color: #d4af37; font-size: 1.5rem; letter-spacing: 2px; text-decoration: none; }
        nav .nav-links a { color: #fff; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        nav .nav-links a:hover { color: #d4af37; }
        .page-header { background: #1a1a2e; color: white; padding: 2rem; text-align: center; }
        .page-header h1 { color: #d4af37; font-size: 2rem; letter-spacing: 2px; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }
        .cart-table { width: 100%; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow: hidden; margin-bottom: 2rem; }
        .cart-table table { width: 100%; border-collapse: collapse; }
        .cart-table th { background: #1a1a2e; color: #d4af37; padding: 1rem; text-align: left; font-size: 0.9rem; }
        .cart-table td { padding: 1rem; border-bottom: 1px solid #f0ebe3; vertical-align: middle; }
        .cart-table tr:last-child td { border-bottom: none; }
        .product-name { font-weight: bold; font-size: 1rem; }
        .qty-form { display: flex; align-items: center; gap: 0.5rem; }
        .qty-form input { width: 60px; padding: 0.4rem; border: 1px solid #ddd; border-radius: 4px; text-align: center; }
        .qty-form button { padding: 0.4rem 0.8rem; background: #1a1a2e; color: white; border: none; cursor: pointer; border-radius: 4px; font-size: 0.8rem; }
        .btn-remove { background: none; border: none; color: #dc3545; cursor: pointer; font-size: 1.2rem; }
        .cart-summary { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .summary-row { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f0ebe3; }
        .summary-row:last-child { border-bottom: none; font-size: 1.3rem; font-weight: bold; color: #d4af37; }
        .btn-gold { display: block; text-align: center; background: #d4af37; color: #1a1a2e; padding: 1rem; border: none; cursor: pointer; font-size: 1rem; font-weight: bold; border-radius: 4px; text-decoration: none; margin-top: 1rem; }
        .btn-outline { display: block; text-align: center; padding: 0.8rem; border: 1px solid #1a1a2e; color: #1a1a2e; text-decoration: none; border-radius: 4px; margin-top: 0.8rem; font-size: 0.9rem; }
        .empty-cart { text-align: center; padding: 3rem; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .empty-cart p { color: #888; margin-bottom: 1rem; font-size: 1.1rem; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem; margin-bottom: 1rem; border-radius: 4px; }
        footer { background: #1a1a2e; color: #888; text-align: center; padding: 2rem; margin-top: 3rem; }
    </style>
</head>
<body>

<nav>
    <a href="{{ url('/') }}" class="nav-logo" style="display : flex; ">
        <!-- <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
  <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
</svg> KALA SENTEURS -->
         <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <polygon points="30,2 70,2 98,30 98,70 70,98 30,98 2,70 2,30" fill="none" stroke="#d4af37" stroke-width="3"/>
            <text x="18" y="68" font-family="Georgia,serif" font-size="58" font-weight="bold" fill="#d4af37">K</text>
            <text x="42" y="72" font-family="Georgia,serif" font-size="52" font-weight="bold" fill="#d4af37" font-style="italic">S</text>
        </svg>
        <span class="nav-logo-text" style="flex-wrap: nowrap !important; color : #d4af37; margin-left: 10px;">KALA SENTEURS</span>
    
    </a>
    <div class="nav-links">
        <a href="{{ url('/catalogue') }}">Catalogue</a>
        <a href="{{ url('/panier') }}">🛒 Panier ({{ count(session('cart', [])) }})</a>
        @auth
            <a href="{{ url('/mes-commandes') }}">Mes commandes</a>
            <form method="POST" action="{{ url('/logout') }}" style="display:inline">
                @csrf
                <button type="submit" style="background:none;border:none;color:white;cursor:pointer;margin-left:1.5rem;">Déconnexion</button>
            </form>
        @else
            <a href="{{ url('/login') }}">Connexion</a>
            <a href="{{ url('/register') }}">Inscription</a>
        @endauth
    </div>
</nav>

<div class="page-header">
    <h1>Mon Panier</h1>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(empty($cart))
        <div class="empty-cart">
            <p style="font-size:3rem;">🛒</p>
            <p>Votre panier est vide</p>
            <a href="{{ url('/catalogue') }}" class="btn-gold" style="display:inline-block; width:auto; padding:0.8rem 2rem;">Découvrir nos parfums</a>
        </div>
    @else
        <div class="cart-table">
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    <tr>
                        <td><span class="product-name">{{ $item['nom'] }}</span></td>
                        <td>{{ number_format($item['prix'], 2) }} FCFA</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $id) }}" class="qty-form">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantite" value="{{ $item['quantite'] }}" min="1" max="99">
                                <button type="submit">OK</button>
                            </form>
                        </td>
                        <td><strong>{{ number_format($item['prix'] * $item['quantite'], 2) }} FCFA</strong></td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove', $id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <div class="summary-row">
                <span>Sous-total</span>
                <span>{{ number_format($total, 2) }} FCFA</span>
            </div>
            <div class="summary-row">
                <span>Livraison</span>
                <span>Gratuite</span>
            </div>
            <div class="summary-row">
                <span>Total</span>
                <span>{{ number_format($total, 2) }} FCFA</span>
            </div>
            @auth
                <a href="{{ url('/commande') }}" class="btn-gold">Passer la commande →</a>
            @else
                <a href="{{ url('/login') }}" class="btn-gold">Se connecter pour commander →</a>
            @endauth
            <a href="{{ url('/catalogue') }}" class="btn-outline">Continuer les achats</a>
        </div>
    @endif
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>

</body>
</html>