@extends('layouts.admin')

@section('title', 'Commandes — Admin Kala Senteurs')
@section('active-menu', 'commandes')
@section('page-heading', 'Gestion des commandes')
@section('topbar-actions')
    <span style="color:#888;">{{ $orders->count() }} commande(s)</span>
@endsection

@section('content')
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
@endsection