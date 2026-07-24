<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Produit — Kala Senteurs</title>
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
        .form-card { background: white; border-radius: 8px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); max-width: 700px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.4rem; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9rem; font-family: 'Georgia', serif; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #d4af37; }
        .form-group textarea { height: 100px; resize: vertical; }
        .error { color: #dc3545; font-size: 0.8rem; margin-top: 0.3rem; }
        .checkbox-group { display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; }
        .btn-gold { padding: 0.8rem 2rem; background: #d4af37; color: #1a1a2e; border: none; cursor: pointer; font-size: 1rem; font-weight: bold; border-radius: 4px; }
        .btn-outline { padding: 0.8rem 2rem; background: white; color: #1a1a2e; border: 1px solid #1a1a2e; cursor: pointer; font-size: 1rem; border-radius: 4px; text-decoration: none; display: inline-block; margin-left: 0.5rem; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="logo">🌸 KALA ADMIN</div>
    <div class="menu-title">Menu</div>
    <a href="{{ url('/admin') }}">📊 Tableau de bord</a>
    <a href="{{ url('/admin/produits') }}" class="active">🌸 Produits</a>
    <a href="{{ url('/admin/commandes') }}">📦 Commandes</a>
    <div class="menu-title">Compte</div>
    <a href="{{ url('/') }}">🏠 Boutique</a>
</div>

<div class="main">
    <div class="top-bar">
        <h1>🌸 Nouveau produit</h1>
        <a href="{{ url('/admin/produits') }}" style="color:#888; text-decoration:none;">← Retour</a>
    </div>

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
                    <label>Prix (€) *</label>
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
</div>
</body>
</html>