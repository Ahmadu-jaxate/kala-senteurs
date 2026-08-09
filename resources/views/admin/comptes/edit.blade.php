@extends('layouts.admin')

@section('title', 'Modifier un compte admin — Kala Senteurs')
@section('active-menu', 'comptes')

@section('page-heading', 'Modifier le compte administrateur')

@section('topbar-actions')
    <a href="{{ route('admin.comptes.index') }}" class="btn btn-outline">← Retour</a>
@endsection

@section('content')
    <div class="form-card">
        <form method="POST" action="{{ route('admin.comptes.update', $user->id) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group full">
                    <label>Nom *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full">
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" placeholder="Laisser vide pour conserver">
                    @error('password')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Confirmation</label>
                    <input type="password" name="password_confirmation" placeholder="Laisser vide pour conserver">
                </div>
                <div class="form-group full">
                    <div class="checkbox-group">
                        <input type="checkbox" name="is_admin" id="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                        <label for="is_admin" style="font-weight:normal;">Compte administrateur actif</label>
                    </div>
                </div>
            </div>
            <div style="margin-top:1rem;">
                <button type="submit" class="btn-gold">✓ Enregistrer</button>
                <a href="{{ route('admin.comptes.index') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
@endsection
