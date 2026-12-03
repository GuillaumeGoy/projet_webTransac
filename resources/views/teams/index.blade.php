@extends('layouts.app')

@section('title', 'Equipes')

@section('content')
<h1>Equipes</h1>
<nav class="actions">
    @auth
    <a class="button" href="{{ route('teams.create') }}">Ajouter une equipe</a>
    @endauth
</nav>

@forelse ($teams as $team)
<article>
    <h2><a href="{{ route('teams.show', $team) }}">{{ $team->name }}</a></h2>
    <p>Tournoi: {{ $team->tournoi?->tour_name ?? 'Aucun tournoi' }}</p>
</article>
@empty
<p>Aucune equipe trouvee</p>
@endforelse

{{ $teams->links() }}
@endsection
