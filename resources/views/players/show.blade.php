@extends('layouts.app')

@section('title', 'Joueur')

@section('content')
<p><a href="{{ route('players.index') }}">Retourner a la liste des joueurs</a></p>

<h1>{{ $player->name }}</h1>
<p>Equipe: {{ $player->team?->name ?? 'Aucune equipe' }}</p>
<p>Ajoute par: {{ $player->user->name }}</p>

<p><a href="{{ route('players.edit', $player) }}">Modifier</a></p>

<form method="post" action="{{ route('players.destroy', $player) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
@endsection
