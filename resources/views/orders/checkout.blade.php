<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #faf8f5; color: #2c2c2c; }
        nav { background: #1a1a2e; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav .logo { color: #d4af37; font-size: 1.5rem; letter-spacing: 2px; text-decoration: none; }
        nav .nav-links a { color: #fff; text-decoration: none; margin-left: 1.5rem; font-size: 0.9rem; }
        .page-header { background: #1a1a2e; color: white; padding: 2rem; text-align: center; }
        .page-header h1 { color: #d4af37; font-size: 2rem; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .form-section { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .form-section h2 { font-size: 1.2rem; margin-bottom: 1.5rem; color: #1a1a2e; border-bottom: 2px solid #d4af37; padding-bottom: 0.5rem; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.4rem; font-weight: bold; }
        .form-group input { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9rem; font-family: 'Georgia', serif; }
        .form-group input:focus { outline: none; border-color: #d4af37; box-shadow: 0 0 0 2px rgba(212,175,55,0.2); }
        .error { color: #dc3545; font-size: 0.8rem; margin-top: 0.3rem; }
        .order-summary { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); height: fit-content; position: sticky; top: 2rem; }
        .order-summary h2 { font-size: 1.2rem; margin-bottom: 1.5rem; color: #1a1a2e; border-bottom: 2px solid #d4af37; padding-bottom: 0.5rem; }
        .order-item { display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #f0ebe3; font-size: 0.9rem; }
        .order-item span:first-child { color: #555; }
        .order-item span:last-child { font-weight: bold; }
        .order-total { display: flex; justify-content: space-between; padding: 1rem 0 0; font-size: 1.2rem; font-weight: bold; color: #d4af37; margin-top: 0.5rem; }
        .payment-section { background: #faf8f5; border: 1px dashed #d4af37; border-radius: 8px; padding: 1rem; margin: 1.5rem 0; text-align: center; color: #888; font-size: 0.9rem; }
        .payment-section .icon { font-size: 2rem; margin-bottom: 0.5rem; }
        .btn-gold { width: 100%; padding: 1rem; background: #d4af37; color: #1a1a2e; border: none; cursor: pointer; font-size: 1rem; font-weight: bold; border-radius: 4px; font-family: 'Georgia', serif; }
        .btn-gold:hover { background: #b8962e; }
        footer { background: #1a1a2e; color: #888; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media(max-width: 768px) { .container { grid-template-columns: 1fr; } }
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
        <form method="POST" action="{{ url('/logout') }}" style="display:inline">
            @csrf
            <button type="submit" style="background:none;border:none;color:white;cursor:pointer;margin-left:1.5rem;">Déconnexion</button>
        </form>
    </div>
</nav>

<div class="page-header">
    <h1>Finaliser la commande</h1>
    <p style="color:#ccc; margin-top:0.5rem;">Étape finale — Livraison et confirmation</p>
</div>

<div class="container">
    <div class="form-section">
        <h2>📦 Informations de livraison</h2>
        <form method="POST" action="{{ url('/commande') }}">
            @csrf
            <div class="form-group">
                <label>Adresse de livraison *</label>
                <input type="text" name="adresse_livraison" value="{{ old('adresse_livraison') }}" placeholder="Ex: 12 Rue des Roses" required>
                @error('adresse_livraison')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Ville *</label>
                <input type="text" name="ville" value="{{ old('ville') }}" placeholder="Ex: Dakar" required>
                @error('ville')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Code postal *</label>
                <input type="text" name="code_postal" value="{{ old('code_postal') }}" placeholder="Ex: 10000" required>
                @error('code_postal')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Téléphone *</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="Ex: +221 77 000 00 00" required>
                @error('telephone')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="payment-section">
                <div class="icon">💳</div>
                <strong>Paiement sécurisé simulé</strong><br>
                <small>Mode démonstration — aucune carte bancaire requise</small>
            </div>

            <button type="submit" class="btn-gold">✓ Confirmer ma commande</button>
        </form>
    </div>

    <div class="order-summary">
        <h2>🛒 Récapitulatif</h2>
        @foreach($cart as $id => $item)
            <div class="order-item">
                <span>{{ $item['nom'] }} × {{ $item['quantite'] }}</span>
                <span>{{ number_format($item['prix'] * $item['quantite'], 2) }} FCFA</span>
            </div>
        @endforeach
        <div class="order-total">
            <span>Total à payer</span>
            <span>{{ number_format($total, 2) }} FCFA</span>
        </div>
        <div style="margin-top:1rem; padding-top:1rem; border-top:1px solid #f0ebe3; font-size:0.85rem; color:#888;">
            <p>✓ Livraison gratuite</p>
            <p style="margin-top:0.3rem;">✓ Commande traitée sous 24h</p>
        </div>
    </div>
</div>

<footer>
    <p>© 2026 Kala Senteurs — Tous droits réservés</p>
</footer>

</body>
</html>