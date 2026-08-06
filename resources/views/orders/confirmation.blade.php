<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #faf8f5; color: #2c2c2c; }
        nav { background: #1a1a2e; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav .logo { color: #d4af37; font-size: 1.5rem; letter-spacing: 2px; text-decoration: none; }
        nav .nav-links a { color: #fff; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .container { max-width: 700px; margin: 3rem auto; padding: 0 2rem; }
        .confirmation-box { background: white; border-radius: 12px; padding: 3rem; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center; }
        .icon { font-size: 5rem; margin-bottom: 1rem; }
        h1 { color: #1a1a2e; font-size: 2rem; margin-bottom: 0.5rem; }
        .subtitle { color: #888; margin-bottom: 2rem; font-size: 1rem; }
        .order-details { background: #faf8f5; border-radius: 8px; padding: 1.5rem; margin: 2rem 0; text-align: left; }
        .order-details h3 { font-size: 1rem; color: #1a1a2e; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e0d9ce; }
        .detail-row { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        .detail-row:last-child { border-bottom: none; font-weight: bold; color: #d4af37; font-size: 1.1rem; padding-top: 0.8rem; }
        .delivery-info { background: #f0f7f0; border-radius: 8px; padding: 1rem 1.5rem; margin-bottom: 1.5rem; text-align: left; font-size: 0.9rem; color: #555; }
        .delivery-info p { margin-bottom: 0.3rem; }
        .btn-gold { display: inline-block; background: #d4af37; color: #1a1a2e; padding: 0.8rem 2rem; text-decoration: none; border-radius: 4px; font-weight: bold; margin: 0.5rem; font-size: 0.95rem; }
        .btn-outline { display: inline-block; border: 1px solid #1a1a2e; color: #1a1a2e; padding: 0.8rem 2rem; text-decoration: none; border-radius: 4px; margin: 0.5rem; font-size: 0.95rem; }
        footer { background: #1a1a2e; color: #888; text-align: center; padding: 2rem; margin-top: 3rem; }
    </style>
</head>
<body>
<nav>
    <!-- <a href="{{ url('/') }}" class="logo"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
  <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
</svg> KALA SENTEURS</a> -->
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
        <a href="{{ url('/mes-commandes') }}">Mes commandes</a>
    </div>
</nav>

<div class="container">
    <div class="confirmation-box">
        <div class="icon">✅</div>
        <h1>Commande confirmée !</h1>
        <p class="subtitle">Merci pour votre achat, {{ auth()->user()->name }} !<br>Votre commande <strong>#{{ $order->id }}</strong> a été enregistrée avec succès.</p>

        <div class="order-details">
            <h3>Détail de la commande</h3>
            @foreach($order->items as $item)
                <div class="detail-row">
                    <span>{{ $item->product->nom }} × {{ $item->quantite }}</span>
                    <span>{{ number_format($item->prix_unitaire * $item->quantite, 2) }} FCFA</span>
                </div>
            @endforeach
            <div class="detail-row">
                <span>Total payé</span>
                <span>{{ number_format($order->total, 2) }} FCFA</span>
            </div>
        </div>

        <div class="delivery-info">
            <p>📦 <strong>Livraison à :</strong> {{ $order->adresse_livraison }}</p>
            <p>🏙️ <strong>Ville :</strong> {{ $order->ville }} — {{ $order->code_postal }}</p>
            <p>📞 <strong>Téléphone :</strong> {{ $order->telephone }}</p>
            <p style="margin-top:0.5rem; color:#28a745;">✓ Votre commande sera traitée sous 24h</p>
        </div>

        <a href="{{ url('/catalogue') }}" class="btn-gold">Continuer les achats</a>
        <a href="{{ url('/mes-commandes') }}" class="btn-outline">Voir mes commandes</a>
    </div>
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>
</body>
</html>