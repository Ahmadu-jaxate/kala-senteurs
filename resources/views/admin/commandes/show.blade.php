<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande #{{ $commande->id }} — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f4f4f4; color: #2c2c2c; display: flex; }
        .sidebar { width: 240px; background: #1a1a2e; min-height: 100vh; position: fixed; top: 0; left: 0; padding: 2rem 0; }
        .sidebar .logo { color: #d4af37; font-size: 1.1rem; text-align: center; padding: 0 1rem 2rem; border-bottom: 1px solid #333; }
        .sidebar a { display: block; color: #ccc; text-decoration: none; padding: 0.8rem 1.5rem; font-size: 0.9rem; }
        .sidebar a:hover { background: #16213e; color: #d4af37; }
        .sidebar .menu-title { color: #555; font-size: 0.75rem; text-transform: uppercase; padding: 1.2rem 1.5rem 0.3rem; }
        .main { margin-left: 240px; padding: 2rem; width: 100%; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .top-bar h1 { font-size: 1.5rem; color: #1a1a2e; }
        .grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .card h2 { font-size: 1.1rem; color: #1a1a2e; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #d4af37; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 0.8rem; text-align: left; font-size: 0.85rem; color: #666; }
        td { padding: 0.8rem; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
        .info-row { display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #888; }
        .total-row { display: flex; justify-content: space-between; padding: 1rem 0 0; font-size: 1.2rem; font-weight: bold; color: #d4af37; }
        .badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-success { background: #d4edda; color: #155724; }
        select { padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.85rem; width: 100%; margin-top: 0.5rem; }
        .btn-gold { display: block; padding: 0.8rem; background: #d4af37; color: #1a1a2e; border: none; cursor: pointer; font-size: 0.9rem; font-weight: bold; border-radius: 4px; width: 100%; margin-top: 0.5rem; font-family: 'Georgia', serif; }
        .btn-outline { display: inline-block; padding: 0.6rem 1.2rem; border: 1px solid #1a1a2e; color: #1a1a2e; text-decoration: none; border-radius: 4px; font-size: 0.9rem; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="logo">🌸 KALA ADMIN</div>
    <div class="menu-title">Menu</div>
    <a href="{{ url('/admin') }}">📊 Tableau de bord</a>
    <a href="{{ url('/admin/produits') }}">🌸 Produits</a>
    <a href="{{ url('/admin/commandes') }}" class="active">📦 Commandes</a>
    <div class="menu-title">Compte</div>
    <a href="{{ url('/') }}">🏠 Boutique</a>
</div>

<div class="main">
    <div class="top-bar">
        <h1>📦 Commande #{{ $commande->id }}</h1>
        <a href="{{ url('/admin/commandes') }}" class="btn-outline">← Retour</a>
    </div>

    <div class="grid">
        <div>
            <div class="card">
                <h2>Produits commandés</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commande->items as $item)
                        <tr>
                            <td>{{ $item->product->nom }}</td>
                            <td>{{ number_format($item->prix_unitaire, 2) }} €</td>
                            <td>{{ $item->quantite }}</td>
                            <td><strong>{{ number_format($item->prix_unitaire * $item->quantite, 2) }} €</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="total-row">
                    <span>Total</span>
                    <span>{{ number_format($commande->total, 2) }} €</span>
                </div>
            </div>

            <div class="card">
                <h2>Informations client</h2>
                <div class="info-row">
                    <span class="info-label">Nom</span>
                    <span>{{ $commande->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span>{{ $commande->user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Téléphone</span>
                    <span>{{ $commande->telephone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Adresse</span>
                    <span>{{ $commande->adresse_livraison }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Ville</span>
                    <span>{{ $commande->ville }} — {{ $commande->code_postal }}</span>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <h2>Statut de la commande</h2>
                <div class="info-row">
                    <span class="info-label">Date</span>
                    <span>{{ $commande->created_at->format('d/m/Y à H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Statut actuel</span>
                    <span class="badge badge-warning">{{ ucfirst(str_replace('_', ' ', $commande->statut)) }}</span>
                </div>
                <form method="POST" action="{{ url('/admin/commandes/' . $commande->id) }}" style="margin-top:1rem;">
                    @csrf
                    @method('PUT')
                    <label style="font-size:0.85rem; color:#666;">Changer le statut :</label>
                    <select name="statut">
                        <option value="en_attente" {{ $commande->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="confirmee" {{ $commande->statut == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                        <option value="expediee" {{ $commande->statut == 'expediee' ? 'selected' : '' }}>Expédiée</option>
                        <option value="livree" {{ $commande->statut == 'livree' ? 'selected' : '' }}>Livrée</option>
                        <option value="annulee" {{ $commande->statut == 'annulee' ? 'selected' : '' }}>Annulée</option>
                    </select>
                    <button type="submit" class="btn-gold">✓ Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>