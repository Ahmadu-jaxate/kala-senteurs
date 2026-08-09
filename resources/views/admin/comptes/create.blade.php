@extends('layouts.admin')

@section('title', 'Créer un compte admin — Kala Senteurs')
@section('active-menu', 'comptes')

@section('page-heading', 'Créer un compte administrateur')

@section('topbar-actions')
    <a href="{{ route('admin.comptes.index') }}" class="btn btn-outline">← Retour</a>
@endsection

@section('content')
    <div class="form-card">
        <form method="POST" action="{{ route('admin.comptes.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group full">
                    <label>Nom *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full">
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Mot de passe *</label>
                    <input type="password" name="password" required>
                    @error('password')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Confirmation *</label>
                    <input type="password" name="password_confirmation" required>
                </div>
            </div>
            <div style="margin-top:1rem;">
                <button type="submit" class="btn-gold">✓ Créer le compte</button>
                <a href="{{ route('admin.comptes.index') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
@endsection
