<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Commandes — Kala Senteurs</title>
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
        .order-card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 1.5rem; overflow: hidden; }
        .order-header { background: #1a1a2e; color: white; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .order-header .order-id { color: #d4af37; font-weight: bold; }
        .order-header .order-date { color: #aaa; font-size: 0.85rem; }
        .order-body { padding: 1.5rem; }
        .order-item { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f0ebe3; font-size: 0.9rem; }
        .order-item:last-child { border-bottom: none; }
        .order-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 2px solid #f0ebe3; margin-top: 0.5rem; }
        .order-total { font-size: 1.2rem; font-weight: bold; color: #d4af37; }
        .badge { padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-success { background: #d4edda; color: #155724; }
        .empty { text-align: center; padding: 3rem; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .btn-gold { display: inline-block; background: #d4af37; color: #1a1a2e; padding: 0.7rem 1.5rem; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 1rem; }
        footer { background: #1a1a2e; color: #888; text-align: center; padding: 2rem; margin-top: 3rem; }
    </style>
</head>
<body>
<nav>
    <!-- <a href="{{ url('/') }}" class="logo"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
  <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
</svg> KALA SENTEURS</a> -->
     <a href="{{ url('/') }}" class="nav-logo" style="display : flex; ">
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
        <a href="{{ url('/mes-commandes') }}">Mes commandes</a>
        <form method="POST" action="{{ url('/logout') }}" style="display:inline">
            @csrf
            <button type="submit" style="background:none;border:none;color:white;cursor:pointer;margin-left:1.5rem;">Déconnexion</button>
        </form>
    </div>
</nav>

<div class="page-header">
    <h1>Mes Commandes</h1>
    <p style="color:#ccc; margin-top:0.5rem;">Historique de vos achats</p>
</div>

<div class="container">
    @forelse($orders as $order)
    <div class="order-card">
        <div class="order-header">
            <span class="order-id">Commande #{{ $order->id }}</span>
            <span class="order-date">{{ $order->created_at->format('d/m/Y à H:i') }}</span>
        </div>
        <div class="order-body">
            @foreach($order->items as $item)
            <div class="order-item">
                <span>{{ $item->product->nom }} × {{ $item->quantite }}</span>
                <span>{{ number_format($item->prix_unitaire * $item->quantite, 2) }} FCFA</span>
            </div>
            @endforeach
            <div class="order-footer">
                <div>
                    <span class="badge badge-warning">{{ ucfirst(str_replace('_', ' ', $order->statut)) }}</span>
                    <div style="font-size:0.85rem; color:#888; margin-top:0.5rem;">
                        📦 {{ $order->adresse_livraison }}, {{ $order->ville }}
                    </div>
                </div>
                <div class="order-total">{{ number_format($order->total, 2) }} FCFA</div>
            </div>
        </div>
    </div>
    @empty
    <div class="empty">
        <p style="font-size:3rem; margin-bottom:1rem;">📦</p>
        <p style="color:#888; font-size:1.1rem;">Vous n'avez pas encore de commandes</p>
        <a href="{{ url('/catalogue') }}" class="btn-gold">Découvrir nos parfums</a>
    </div>
    @endforelse
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>
</body>
</html>