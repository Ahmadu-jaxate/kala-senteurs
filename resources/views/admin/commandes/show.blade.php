@extends('layouts.admin')

@section('title', 'Commande #' . $commande->id . ' — Kala Senteurs')
@section('active-menu', 'commandes')

@section('page-heading', 'Commande #' . $commande->id)

@section('topbar-actions')
    <a href="{{ url('/admin/commandes') }}" class="btn btn-outline">← Retour</a>
@endsection

@section('content')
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
                                <td>{{ number_format($item->prix_unitaire, 2) }} FCFA</td>
                                <td>{{ $item->quantite }}</td>
                                <td><strong>{{ number_format($item->prix_unitaire * $item->quantite, 2) }} FCFA</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="total-row">
                    <span>Total</span>
                    <span>{{ number_format($commande->total, 2) }} FCFA</span>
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
@endsection