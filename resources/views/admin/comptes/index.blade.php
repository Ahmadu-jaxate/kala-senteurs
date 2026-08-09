@extends('layouts.admin')

@section('title', 'Comptes Admin — Kala Senteurs')
@section('active-menu', 'comptes')

@section('page-heading', 'Gestion des comptes administrateurs')

@section('topbar-actions')
    <a href="{{ route('admin.comptes.create') }}" class="btn btn-gold">+ Nouveau compte</a>
@endsection

@section('content')
    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge badge-success">Administrateur</span></td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.comptes.edit', $user->id) }}" class="btn btn-dark">Modifier</a>
                                <form method="POST" action="{{ route('admin.comptes.destroy', $user->id) }}" onsubmit="return confirm('Supprimer cet administrateur ?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#888; padding:2rem;">Aucun compte administrateur trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
