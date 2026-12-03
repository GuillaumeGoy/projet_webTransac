@extends('layouts.app')

@section('title', 'Equipes')

@section('content')
<h1>Equipes</h1>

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
