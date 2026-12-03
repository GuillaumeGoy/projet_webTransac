@extends('layouts.app')

@section('title', 'Joueurs')

@section('content')
<h1>Joueurs</h1>

@forelse ($players as $player)
<p>
    <a href="{{ route('players.show', $player) }}">{{ $player->name }}</a>
    - Equipe: {{ $player->team?->name ?? 'Aucune equipe' }}
    - Ajoute par: {{ $player->user->name }}
</p>
@empty
<p>Aucun joueur trouve</p>
@endforelse

{{ $players->links() }}
@endsection
