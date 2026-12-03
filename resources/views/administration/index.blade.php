@extends('layouts.app')

@section('title', 'Administration')

@section('content')
<h1>Administration</h1>

@if (session('status'))
<p>{{ session('status') }}</p>
@endif

<h2>Statistiques</h2>
<ul>
    <li>Utilisateurs: {{ $counts['users'] }}</li>
    <li>Tournois: {{ $counts['tournois'] }}</li>
    <li>Equipes: {{ $counts['teams'] }}</li>
    <li>Joueurs: {{ $counts['players'] }}</li>
</ul>

<h2>Utilisateurs</h2>
@forelse ($users as $user)
<article>
    <h3>{{ $user->name }} ({{ $user->email }})</h3>
    <form method="post" action="{{ route('admin.updateRole', $user) }}">
        @csrf
        <label for="role-{{ $user->id }}">Role</label>
        <select id="role-{{ $user->id }}" name="role">
            <option value="{{ \App\Models\User::ROLE_MEMBER }}" @selected($user->role === \App\Models\User::ROLE_MEMBER)>Membre</option>
            <option value="{{ \App\Models\User::ROLE_MOD }}" @selected($user->role === \App\Models\User::ROLE_MOD)>Moderateur</option>
        </select>
        <button type="submit">Modifier le role</button>
    </form>
</article>
@empty
<p>Aucun utilisateur trouve</p>
@endforelse

{{ $users->links() }}
@endsection
