<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes Admin — Kala Senteurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f4f4f4; color: #2c2c2c; display: flex; }
        .sidebar { width: 240px; background: #1a1a2e; min-height: 100vh; position: fixed; top: 0; left: 0; padding: 2rem 0; }
        .sidebar .logo { color: #d4af37; font-size: 1.1rem; text-align: center; padding: 0 1rem 2rem; border-bottom: 1px solid #333; }
        .sidebar a { display: block; color: #ccc; text-decoration: none; padding: 0.8rem 1.5rem; font-size: 0.9rem; }
        .sidebar a:hover, .sidebar a.active { background: #16213e; color: #d4af37; }
        .sidebar .menu-title { color: #555; font-size: 0.75rem; text-transform: uppercase; padding: 1.2rem 1.5rem 0.3rem; }
        .main { margin-left: 240px; padding: 2rem; width: 100%; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .top-bar h1 { font-size: 1.5rem; color: #1a1a2e; }
        .section { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 0.8rem; text-align: left; font-size: 0.85rem; color: #666; }
        td { padding: 0.8rem; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; vertical-align: middle; }
        .badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-success { background: #d4edda; color: #155724; }
        .btn-sm { padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 0.8rem; text-decoration: none; border: none; cursor: pointer; display: inline-block; }
        .btn-dark { background: #1a1a2e; color: white; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.8rem; margin-bottom: 1rem; border-radius: 4px; }
        select { padding: 0.3rem 0.5rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="" style="max-height : 100px; display : flex; justify-content : center; align-items : center; flex-direction : column;">
        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <polygon points="30,2 70,2 98,30 98,70 70,98 30,98 2,70 2,30" fill="none" stroke="#d4af37" stroke-width="3"/>
            <text x="18" y="68" font-family="Georgia,serif" font-size="58" font-weight="bold" fill="#d4af37">K</text>
            <text x="42" y="72" font-family="Georgia,serif" font-size="52" font-weight="bold" fill="#d4af37" font-style="italic">S</text>
        </svg>
          <span>KALA ADMIN</span> 
        
        </div>
    <div class="menu-title">Menu</div>
    <a href="{{ url('/admin') }}">
        <div style="display : flex; ">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart" viewBox="0 0 16 16">
               <path d="M4 11H2v3h2zm5-4H7v7h2zm5-5v12h-2V2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM6 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1z"/>
           </svg>
           <span style="margin-left : 10px">Tableau de bord</span>

        </div>
    </a>
    <a href="{{ url('/admin/produits') }}" style="display : flex; ">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
            <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
        </svg> 
        <span style="margin-left : 10px">Produits</span> 
    </a>
    <a href="{{ url('/admin/commandes') }}" class="active">📦 Commandes</a>
    <div class="menu-title">Compte</div>
    <a href="{{ url('/') }}"style="display:flex">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
        </svg> 
        <span style="margin-left : 10px">Boutique</span>
    </a>
    <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button type="submit" style="background:none;border:none;color:#ccc;padding:0.8rem 1.5rem;cursor:pointer;font-size:0.9rem;width:100%;text-align:left;">🚪 Déconnexion</button>
    </form>
</div>

<div class="main">
    <div class="top-bar">
        <h1>📦 Gestion des commandes</h1>
        <span style="color:#888;">{{ $orders->count() }} commande(s)</span>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Produits</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><strong>#{{ $order->id }}</strong></td>
                    <td>
                        {{ $order->user->name }}<br>
                        <small style="color:#888;">{{ $order->telephone }}</small>
                    </td>
                    <td>
                        @foreach($order->items as $item)
                            <small>{{ $item->product->nom }} ×{{ $item->quantite }}</small><br>
                        @endforeach
                    </td>
                    <td><strong>{{ number_format($order->total, 2) }} FCFA</strong></td>
                    <td>
                        <form method="POST" action="{{ url('/admin/commandes/' . $order->id) }}">
                            @csrf
                            @method('PUT')
                            <select name="statut" onchange="this.form.submit()">
                                <option value="en_attente" {{ $order->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirmee" {{ $order->statut == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                                <option value="expediee" {{ $order->statut == 'expediee' ? 'selected' : '' }}>Expédiée</option>
                                <option value="livree" {{ $order->statut == 'livree' ? 'selected' : '' }}>Livrée</option>
                                <option value="annulee" {{ $order->statut == 'annulee' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </form>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#888; padding:2rem;">Aucune commande</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>