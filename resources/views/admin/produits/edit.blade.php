@extends('layouts.admin')

@section('title', 'Modifier Produit — Kala Senteurs')
@section('active-menu', 'produits')

@section('page-heading', 'Modifier le produit')

@section('topbar-actions')
    <a href="{{ url('/admin/produits') }}" class="btn btn-outline">← Retour</a>
@endsection

@section('content')
    <div class="form-card">
        <form method="POST" action="{{ url('/admin/produits/' . $produit->id) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label>Nom du parfum *</label>
                    <input type="text" name="nom" value="{{ old('nom', $produit->nom) }}" required>
                </div>
                <div class="form-group">
                    <label>Marque *</label>
                    <input type="text" name="marque" value="{{ old('marque', $produit->marque) }}" required>
                </div>
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="category_id" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $produit->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Contenance</label>
                    <input type="text" name="contenance" value="{{ old('contenance', $produit->contenance) }}">
                </div>
                <div class="form-group">
                    <label>Prix (FCFA) *</label>
                    <input type="number" name="prix" value="{{ old('prix', $produit->prix) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', $produit->stock) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label>Notes de tête</label>
                    <input type="text" name="notes_tete" value="{{ old('notes_tete', $produit->notes_tete) }}">
                </div>
                <div class="form-group">
                    <label>Notes de cœur</label>
                    <input type="text" name="notes_coeur" value="{{ old('notes_coeur', $produit->notes_coeur) }}">
                </div>
                <div class="form-group full">
                    <label>Notes de fond</label>
                    <input type="text" name="notes_fond" value="{{ old('notes_fond', $produit->notes_fond) }}">
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description">{{ old('description', $produit->description) }}</textarea>
                </div>
                <div class="form-group full">
                    <div class="checkbox-group">
                        <input type="checkbox" name="actif" id="actif" value="1" {{ $produit->actif ? 'checked' : '' }}>
                        <label for="actif" style="font-weight:normal;">Produit actif (visible sur la boutique)</label>
                    </div>
                </div>
            </div>
            <div style="margin-top:1rem;">
                <button type="submit" class="btn-gold">✓ Enregistrer les modifications</button>
                <a href="{{ url('/admin/produits') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
@endsection