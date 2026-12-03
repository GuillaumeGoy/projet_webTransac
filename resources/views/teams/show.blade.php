@extends('layouts.app')

@section('title', 'Equipe')

@section('content')
<p><a href="{{ route('teams.index') }}">Retourner a la liste des equipes</a></p>

<h1>{{ $team->name }}</h1>
<p>Tournoi: {{ $team->tournoi?->tour_name ?? 'Aucun tournoi' }}</p>

<h2>Joueurs</h2>
@forelse ($team->players as $player)
<p><a href="{{ route('players.show', $player) }}">{{ $player->name }}</a></p>
@empty
<p>Aucun joueur dans cette equipe.</p>
@endforelse

<h2>Ajouter un joueur</h2>
<form method="post" action="{{ route('teams.addPlayer', $team) }}">
    @csrf
    <label for="players_id">Joueur</label>
    <select id="players_id" name="players_id">
        @foreach ($players as $player)
        <option value="{{ $player->id }}">{{ $player->name }}</option>
        @endforeach
    </select>
    <button type="submit">Ajouter</button>
</form>

<p><a href="{{ route('teams.edit', $team) }}">Modifier</a></p>

<form method="post" action="{{ route('teams.destroy', $team) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
@endsection
