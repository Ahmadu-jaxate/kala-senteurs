@extends('layouts.admin')

@section('title', 'Nouveau Produit — Kala Senteurs')
@section('active-menu', 'produits')

@section('page-heading', 'Nouveau produit')

@section('topbar-actions')
    <a href="{{ url('/admin/produits') }}" class="btn btn-outline">← Retour</a>
@endsection

@section('content')
    <div class="form-card">
        <form method="POST" action="{{ url('/admin/produits') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Nom du parfum *</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Ex: Rose Mystique" required>
                    @error('nom')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Marque *</label>
                    <input type="text" name="marque" value="{{ old('marque') }}" placeholder="Ex: Kala" required>
                </div>
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="category_id" required>
                        <option value="">Choisir une catégorie</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Contenance</label>
                    <input type="text" name="contenance" value="{{ old('contenance') }}" placeholder="Ex: 50ml">
                </div>
                <div class="form-group">
                    <label>Prix (FCFA) *</label>
                    <input type="number" name="prix" value="{{ old('prix') }}" step="0.01" min="0" placeholder="49.90" required>
                </div>
                <div class="form-group">
                    <label>Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label>Notes de tête</label>
                    <input type="text" name="notes_tete" value="{{ old('notes_tete') }}" placeholder="Ex: Bergamote, Citron">
                </div>
                <div class="form-group">
                    <label>Notes de cœur</label>
                    <input type="text" name="notes_coeur" value="{{ old('notes_coeur') }}" placeholder="Ex: Rose, Jasmin">
                </div>
                <div class="form-group full">
                    <label>Notes de fond</label>
                    <input type="text" name="notes_fond" value="{{ old('notes_fond') }}" placeholder="Ex: Musc, Cèdre">
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" placeholder="Description du parfum...">{{ old('description') }}</textarea>
                </div>
                <div class="form-group full">
                    <div class="checkbox-group">
                        <input type="checkbox" name="actif" id="actif" value="1" checked>
                        <label for="actif" style="font-weight:normal;">Produit actif (visible sur la boutique)</label>
                    </div>
                </div>
            </div>
            <div style="margin-top:1rem;">
                <button type="submit" class="btn-gold">✓ Ajouter le produit</button>
                <a href="{{ url('/admin/produits') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
@endsection