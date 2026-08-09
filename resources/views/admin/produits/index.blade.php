@extends('layouts.admin')

@section('title', 'Produits — Admin Kala Senteurs')
@section('active-menu', 'produits')
@section('page-heading', 'Gestion des produits')
@section('topbar-actions')
    <a href="{{ url('/admin/produits/create') }}" class="btn btn-gold">+ Nouveau produit</a>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        <img src="{{ asset('images/flacon-ks.svg') }}" class="product-thumb" alt="{{ $product->nom }}">
                    </td>
                    <td>
                        <strong>{{ $product->nom }}</strong><br>
                        <small style="color:#888">{{ $product->marque }} — {{ $product->contenance }}</small>
                    </td>
                    <td>{{ $product->category->nom }}</td>
                    <td>{{ number_format($product->prix, 2) }} FCFA</td>
                    <td>
                        <span class="badge {{ $product->stock > 5 ? 'badge-success' : 'badge-warning' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $product->actif ? 'badge-success' : 'badge-warning' }}">
                            {{ $product->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.produits.edit', $product->id) }}" class="btn btn-gold btn-sm">Modifier</a>
                            <form method="POST" action="{{ route('admin.produits.destroy', $product->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection