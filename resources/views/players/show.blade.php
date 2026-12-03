@extends('layouts.app')

@section('title', 'Joueur')

@section('content')
<p><a href="{{ route('players.index') }}">Retourner a la liste des joueurs</a></p>

<h1>{{ $player->name }}</h1>
<p>Equipe: {{ $player->team?->name ?? 'Aucune equipe' }}</p>
<p>Ajoute par: {{ $player->user->name }}</p>

<h2>Ajouter une equipe</h2>
<form method="post" action="{{ route('players.addTeam', $player) }}">
    @csrf
    <label for="teams_id">Equipe</label>
    <select id="teams_id" name="teams_id">
        <option value="">Aucune equipe</option>
        @foreach ($teams as $team)
        <option value="{{ $team->id }}" @selected($player->teams_id == $team->id)>{{ $team->name }}</option>
        @endforeach
    </select>
    <button type="submit">Ajouter</button>
</form>

<p><a href="{{ route('players.edit', $player) }}">Modifier</a></p>

<form method="post" action="{{ route('players.destroy', $player) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
@endsection
